<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Middleware\AuthMiddleware;

class MatchController
{
    private const QUEUE_TTL = 60; // saniye — bu süreden uzun bekleme temizlenir

    // POST /api/match/join  — kuyruğa gir veya zaten aktif oda varsa döndür
    public function join(array $params): void
    {
        AuthMiddleware::handle();
        $myId = Auth::id();
        $pdo  = Database::getInstance();

        $pdo->beginTransaction();
        try {
            // Eskimiş kuyruk kayıtlarını temizle
            $pdo->exec("DELETE FROM match_queue WHERE joined_at < DATE_SUB(NOW(), INTERVAL " . self::QUEUE_TTL . " SECOND)");

            // Zaten aktif odada mı?
            $room = $this->activeRoom($myId);
            if ($room) {
                $pdo->commit();
                Response::success($this->buildRoomData($room, $myId));
                return;
            }

            // Kuyrukta başka biri var mı?
            $stmt = $pdo->prepare(
                "SELECT user_id FROM match_queue WHERE user_id != :uid ORDER BY joined_at ASC LIMIT 1 FOR UPDATE"
            );
            $stmt->execute(['uid' => $myId]);
            $other = $stmt->fetch();

            if ($other) {
                $otherId = (int)$other['user_id'];

                // Oda oluştur  (sırada bekleyen = user1/offerer, bulan = user2/answerer)
                $ins = $pdo->prepare("INSERT INTO match_rooms (user1_id, user2_id) VALUES (:u1, :u2)");
                $ins->execute(['u1' => $otherId, 'u2' => $myId]);
                $roomId = (int)$pdo->lastInsertId();

                // İkisini de kuyruktan çıkar
                $pdo->prepare("DELETE FROM match_queue WHERE user_id = :u1 OR user_id = :u2")
                    ->execute(['u1' => $otherId, 'u2' => $myId]);

                $pdo->commit();

                $partner = Database::fetchOne(
                    'SELECT id, username, avatar FROM users WHERE id = :id',
                    ['id' => $otherId]
                );
                Response::success([
                    'status'  => 'matched',
                    'room_id' => $roomId,
                    'role'    => 'answerer',
                    'partner' => [
                        'id'       => $otherId,
                        'username' => $partner['username'] ?? '',
                        'avatar'   => $partner['avatar']   ?? null,
                    ],
                ]);
            } else {
                // Kuyruğa ekle (zaten varsa zamanı güncelle)
                $pdo->prepare(
                    "INSERT INTO match_queue (user_id, joined_at) VALUES (:uid, NOW())
                     ON DUPLICATE KEY UPDATE joined_at = NOW()"
                )->execute(['uid' => $myId]);

                $pdo->commit();
                $countRow = Database::fetchOne('SELECT COUNT(*) AS cnt FROM match_queue', []);
                Response::success(['status' => 'waiting', 'queue_count' => (int)($countRow['cnt'] ?? 1)]);
            }
        } catch (\Throwable $e) {
            $pdo->rollBack();
            Response::error('Bir hata oluştu', 500);
        }
    }

    // GET /api/match/status  — anlık durumu sorgula
    public function status(array $params): void
    {
        AuthMiddleware::handle();
        $myId = Auth::id();

        $room = $this->activeRoom($myId);
        if ($room) {
            Response::success($this->buildRoomData($room, $myId));
            return;
        }

        $inQueue = Database::fetchOne(
            'SELECT 1 FROM match_queue WHERE user_id = :uid',
            ['uid' => $myId]
        );

        $countRow = Database::fetchOne('SELECT COUNT(*) AS cnt FROM match_queue', []);
        $queueCount = (int)($countRow['cnt'] ?? 0);

        Response::success(['status' => $inQueue ? 'waiting' : 'idle', 'queue_count' => $queueCount]);
    }

    // POST /api/match/leave  — kuyruktan çık veya odayı kapat
    public function leave(array $params): void
    {
        AuthMiddleware::handle();
        $myId = Auth::id();

        $room = $this->activeRoom($myId);
        if ($room) {
            Database::execute(
                "UPDATE match_rooms SET status = 'ended', ended_at = NOW() WHERE id = :id",
                ['id' => $room['id']]
            );
        }

        Database::execute('DELETE FROM match_queue WHERE user_id = :uid', ['uid' => $myId]);
        Response::success(['left' => true]);
    }

    // POST /api/match/signal  — WebRTC sinyali gönder (offer / answer / ice)
    public function signal(array $params): void
    {
        AuthMiddleware::handle();
        $myId = Auth::id();

        $room = $this->activeRoom($myId);
        if (!$room) Response::error('Aktif oda yok', 404);

        $req     = new Request();
        $type    = $req->str('type');
        $payload = $req->input('payload');

        if (!in_array($type, ['offer', 'answer', 'ice'], true) || $payload === null) {
            Response::error('Geçersiz sinyal', 422);
        }

        $toId = (int)$room['user1_id'] === $myId
            ? (int)$room['user2_id']
            : (int)$room['user1_id'];

        Database::insert(
            "INSERT INTO match_signals
             (room_id, from_user_id, to_user_id, signal_type, payload)
             VALUES (:r, :f, :t, :type, :payload)",
            [
                'r'       => (int)$room['id'],
                'f'       => $myId,
                't'       => $toId,
                'type'    => $type,
                'payload' => is_string($payload) ? $payload : json_encode($payload),
            ]
        );

        Response::success(['sent' => true]);
    }

    // GET /api/match/signals  — kendime gelen tüketilmemiş sinyalleri al
    public function signals(array $params): void
    {
        AuthMiddleware::handle();
        $myId = Auth::id();

        $room = $this->activeRoom($myId);
        if (!$room) {
            Response::success([]);
            return;
        }

        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare(
            "SELECT id, signal_type AS type, payload
             FROM match_signals
             WHERE to_user_id = :uid AND room_id = :rid AND consumed = 0
             ORDER BY created_at ASC
             LIMIT 30"
        );
        $stmt->execute(['uid' => $myId, 'rid' => (int)$room['id']]);
        $rows = $stmt->fetchAll();

        if ($rows) {
            $ids = implode(',', array_map(fn($r) => (int)$r['id'], $rows));
            $pdo->exec("UPDATE match_signals SET consumed = 1 WHERE id IN ({$ids})");
        }

        $signals = array_map(fn($r) => [
            'type'    => $r['type'],
            'payload' => json_decode($r['payload'], true),
        ], $rows);

        Response::success($signals);
    }

    // ── Private helpers ────────────────────────────────────────────────────

    private function activeRoom(int $userId): ?array
    {
        return Database::fetchOne(
            "SELECT * FROM match_rooms
             WHERE (user1_id = :uid OR user2_id = :uid2) AND status = 'active'",
            ['uid' => $userId, 'uid2' => $userId]
        ) ?: null;
    }

    private function buildRoomData(array $room, int $myId): array
    {
        $isUser1 = (int)$room['user1_id'] === $myId;
        $otherId = $isUser1 ? (int)$room['user2_id'] : (int)$room['user1_id'];
        $partner = Database::fetchOne(
            'SELECT id, username, avatar FROM users WHERE id = :id',
            ['id' => $otherId]
        );
        return [
            'status'  => 'matched',
            'room_id' => (int)$room['id'],
            'role'    => $isUser1 ? 'offerer' : 'answerer',
            'partner' => [
                'id'       => $otherId,
                'username' => $partner['username'] ?? '',
                'avatar'   => $partner['avatar']   ?? null,
            ],
        ];
    }
}
