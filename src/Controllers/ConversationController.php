<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Middleware\AuthMiddleware;

class ConversationController
{
    // POST /api/conversations  {listing_id, to_user_id}
    // Varsa mevcut conversation döndür, yoksa oluştur.
    public function store(array $params): void
    {
        AuthMiddleware::handle();

        $req        = new Request();
        $listingId  = $req->int('listing_id');
        $toUserId   = $req->int('to_user_id');
        $myId       = Auth::id();

        if (!$toUserId || $toUserId === $myId) {
            Response::error('Geçerli bir kullanıcı belirtin', 400);
        }

        // Engel kontrolü
        if ($this->isBlocked($myId, $toUserId)) {
            Response::error('Bu kullanıcıyla iletişim kuramazsınız', 403);
        }

        // user1 < user2 normalize
        $u1 = min($myId, $toUserId);
        $u2 = max($myId, $toUserId);

        // Mevcut conversation var mı?
        if ($listingId) {
            $conv = Database::fetchOne(
                'SELECT * FROM conversations
                 WHERE listing_id = ? AND user1_id = ? AND user2_id = ?',
                [$listingId, $u1, $u2]
            );
        } else {
            $conv = Database::fetchOne(
                'SELECT * FROM conversations
                 WHERE listing_id IS NULL AND user1_id = ? AND user2_id = ?',
                [$u1, $u2]
            );
        }

        if ($conv) {
            Response::success($this->formatConversation($conv, $myId));
            return;
        }

        // Yeni conversation oluştur
        $id = Database::insert(
            'INSERT INTO conversations (listing_id, user1_id, user2_id, created_at)
             VALUES (?, ?, ?, NOW())',
            [$listingId ?: null, $u1, $u2]
        );

        $conv = Database::fetchOne('SELECT * FROM conversations WHERE id = ?', [$id]);
        Response::success($this->formatConversation($conv, $myId), 'Konuşma oluşturuldu', 201);
    }

    // GET /api/conversations
    public function index(array $params): void
    {
        AuthMiddleware::handle();
        $myId = Auth::id();

        $rows = Database::fetchAll(
            'SELECT c.*,
                    l.title AS listing_title,
                    l.game_name AS listing_game,
                    m.body AS last_message_body,
                    m.sender_id AS last_sender_id,
                    m.created_at AS last_message_time,
                    u1.username AS user1_username, u1.avatar AS user1_avatar, u1.last_active AS user1_last_active,
                    u2.username AS user2_username, u2.avatar AS user2_avatar, u2.last_active AS user2_last_active,
                    (SELECT COUNT(*) FROM messages mx
                     WHERE mx.conversation_id = c.id AND mx.is_read = 0
                       AND mx.sender_id != ?) AS unread_count
             FROM conversations c
             LEFT JOIN listings l ON l.id = c.listing_id
             LEFT JOIN messages m ON m.id = (
                 SELECT id FROM messages
                 WHERE conversation_id = c.id
                 ORDER BY created_at DESC LIMIT 1
             )
             JOIN users u1 ON u1.id = c.user1_id
             JOIN users u2 ON u2.id = c.user2_id
             WHERE c.user1_id = ? OR c.user2_id = ?
             ORDER BY COALESCE(c.last_message_at, c.created_at) DESC',
            [$myId, $myId, $myId]
        );

        $result = array_map(fn($row) => $this->formatConversation($row, $myId), $rows);
        Response::success($result);
    }

    // GET /api/conversations/{id}/messages?after=timestamp&limit=50
    public function messages(array $params): void
    {
        AuthMiddleware::handle();

        $convId = (int)($params['id'] ?? 0);
        $myId   = Auth::id();
        $req    = new Request();

        $conv = $this->getConvForUser($convId, $myId);
        if (!$conv) Response::notFound('Konuşma bulunamadı');

        $after = $req->get('after'); // timestamp veya datetime
        $limit = min($req->int('limit', 50), 100);

        $sql    = 'SELECT m.*, u.username, u.avatar
                   FROM messages m
                   JOIN users u ON u.id = m.sender_id
                   WHERE m.conversation_id = ?';
        $sqlParams = [$convId];

        if ($after) {
            $sql .= ' AND m.created_at > ?';
            $sqlParams[] = $after;
        }

        $sql .= " ORDER BY m.created_at ASC LIMIT {$limit}";

        $msgs = Database::fetchAll($sql, $sqlParams);

        Response::success(array_map(fn($m) => [
            'id'          => (int)$m['id'],
            'sender_id'   => (int)$m['sender_id'],
            'username'    => $m['username'],
            'avatar'      => $m['avatar'],
            'body'        => $m['body'],
            'is_read'     => (bool)$m['is_read'],
            'created_at'  => $m['created_at'],
            'is_mine'     => (int)$m['sender_id'] === $myId,
        ], $msgs));
    }

    // POST /api/conversations/{id}/messages  {body}
    public function sendMessage(array $params): void
    {
        AuthMiddleware::handle();

        $convId = (int)($params['id'] ?? 0);
        $myId   = Auth::id();
        $req    = new Request();

        $conv = $this->getConvForUser($convId, $myId);
        if (!$conv) Response::notFound('Konuşma bulunamadı');

        $body = trim($req->post('body', ''));
        if (empty($body)) Response::error('Mesaj boş olamaz', 400);
        if (mb_strlen($body) > 2000) Response::error('Mesaj çok uzun (max 2000 karakter)', 400);

        $msgId = Database::insert(
            'INSERT INTO messages (conversation_id, sender_id, body, created_at)
             VALUES (?, ?, ?, NOW())',
            [$convId, $myId, $body]
        );

        Database::execute(
            'UPDATE conversations SET last_message_at = NOW() WHERE id = ?',
            [$convId]
        );

        $msg = Database::fetchOne(
            'SELECT m.*, u.username, u.avatar FROM messages m
             JOIN users u ON u.id = m.sender_id WHERE m.id = ?',
            [$msgId]
        );

        Response::success([
            'id'         => (int)$msg['id'],
            'sender_id'  => (int)$msg['sender_id'],
            'username'   => $msg['username'],
            'avatar'     => $msg['avatar'],
            'body'       => $msg['body'],
            'is_read'    => false,
            'created_at' => $msg['created_at'],
            'is_mine'    => true,
        ], 'Mesaj gönderildi', 201);
    }

    // POST /api/conversations/{id}/messages/read
    public function markRead(array $params): void
    {
        AuthMiddleware::handle();

        $convId = (int)($params['id'] ?? 0);
        $myId   = Auth::id();

        $conv = $this->getConvForUser($convId, $myId);
        if (!$conv) Response::notFound();

        Database::execute(
            'UPDATE messages SET is_read = 1
             WHERE conversation_id = ? AND sender_id != ? AND is_read = 0',
            [$convId, $myId]
        );

        Response::success(null, 'Okundu olarak işaretlendi');
    }

    // ── Yardımcılar ──────────────────────────────────────────────

    private function getConvForUser(int $convId, int $userId): ?array
    {
        return Database::fetchOne(
            'SELECT * FROM conversations
             WHERE id = ? AND (user1_id = ? OR user2_id = ?)',
            [$convId, $userId, $userId]
        );
    }

    private function isBlocked(int $a, int $b): bool
    {
        $row = Database::fetchOne(
            'SELECT id FROM blocks
             WHERE (blocker_id = ? AND blocked_id = ?)
                OR (blocker_id = ? AND blocked_id = ?)
             LIMIT 1',
            [$a, $b, $b, $a]
        );
        return $row !== null;
    }

    private function formatConversation(array $conv, int $myId): array
    {
        // Karşı taraf kim?
        $otherId = (int)$conv['user1_id'] === $myId
            ? (int)$conv['user2_id']
            : (int)$conv['user1_id'];

        // Username/avatar/last_active alanları JOIN'den gelmişse kullan
        if ((int)$conv['user1_id'] === $myId) {
            $otherUsername   = $conv['user2_username']    ?? null;
            $otherAvatar     = $conv['user2_avatar']      ?? null;
            $otherLastActive = $conv['user2_last_active'] ?? null;
        } else {
            $otherUsername   = $conv['user1_username']    ?? null;
            $otherAvatar     = $conv['user1_avatar']      ?? null;
            $otherLastActive = $conv['user1_last_active'] ?? null;
        }

        // store() gibi JOIN olmayan sorgularda fallback
        if ($otherLastActive === null && $otherId) {
            $u = Database::fetchOne('SELECT last_active FROM users WHERE id = ?', [$otherId]);
            $otherLastActive = $u['last_active'] ?? null;
        }

        return [
            'id'                => (int)$conv['id'],
            'listing_id'        => $conv['listing_id'] ? (int)$conv['listing_id'] : null,
            'listing_title'     => $conv['listing_title']  ?? null,
            'listing_game'      => $conv['listing_game']   ?? null,
            'other_user'        => [
                'id'        => $otherId,
                'username'  => $otherUsername,
                'avatar'    => $otherAvatar,
                'is_online' => \App\Models\User::isOnline($otherLastActive),
            ],
            'last_message'      => $conv['last_message_body'] ?? null,
            'last_message_time' => $conv['last_message_time'] ?? null,
            'unread_count'      => (int)($conv['unread_count'] ?? 0),
            'created_at'        => $conv['created_at'],
        ];
    }
}
