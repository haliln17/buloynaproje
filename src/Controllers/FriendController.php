<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Middleware\AuthMiddleware;
use App\Models\User;

class FriendController
{
    // GET /api/friends
    public function index(array $params): void
    {
        AuthMiddleware::handle();
        $myId = Auth::id();

        $rows = Database::fetchAll(
            'SELECT u.id, u.username, u.avatar, u.last_active, u.city, f.created_at AS friends_since
             FROM friends f
             JOIN users u ON u.id = IF(f.user_id = ?, f.friend_user_id, f.user_id)
             WHERE f.user_id = ? OR f.friend_user_id = ?
             ORDER BY u.username ASC',
            [$myId, $myId, $myId]
        );

        $result = array_map(fn($u) => [
            'id'           => (int)$u['id'],
            'username'     => $u['username'],
            'avatar'       => $u['avatar'],
            'city'         => $u['city'],
            'is_online'    => User::isOnline($u['last_active']),
            'last_active'  => $u['last_active'],
            'friends_since'=> $u['friends_since'],
        ], $rows);

        Response::success($result);
    }

    // GET /api/friends/requests
    public function requests(array $params): void
    {
        AuthMiddleware::handle();
        $myId = Auth::id();

        $incoming = Database::fetchAll(
            'SELECT fr.id, fr.from_user_id, fr.created_at,
                    u.username, u.avatar, u.city
             FROM friend_requests fr
             JOIN users u ON u.id = fr.from_user_id
             WHERE fr.to_user_id = ? AND fr.status = "pending"
             ORDER BY fr.created_at DESC',
            [$myId]
        );

        $outgoing = Database::fetchAll(
            'SELECT fr.id, fr.to_user_id, fr.status, fr.created_at,
                    u.username, u.avatar
             FROM friend_requests fr
             JOIN users u ON u.id = fr.to_user_id
             WHERE fr.from_user_id = ? AND fr.status = "pending"
             ORDER BY fr.created_at DESC',
            [$myId]
        );

        Response::success(['incoming' => $incoming, 'outgoing' => $outgoing]);
    }

    // POST /api/friends/request  {to_user_id}
    public function sendRequest(array $params): void
    {
        AuthMiddleware::handle();

        $req      = new Request();
        $toUserId = $req->int('to_user_id');
        $myId     = Auth::id();

        if (!$toUserId || $toUserId === $myId) {
            Response::error('Geçersiz kullanıcı', 400);
        }

        // Engel kontrolü
        if ($this->isBlocked($myId, $toUserId)) {
            Response::error('Bu kullanıcıyla etkileşime geçemezsiniz', 403);
        }

        // Zaten arkadaş mı?
        if ($this->areFriends($myId, $toUserId)) {
            Response::error('Zaten arkadaşsınız', 409);
        }

        // Bekleyen istek var mı?
        $existing = Database::fetchOne(
            'SELECT * FROM friend_requests
             WHERE ((from_user_id = ? AND to_user_id = ?) OR (from_user_id = ? AND to_user_id = ?))
               AND status = "pending"',
            [$myId, $toUserId, $toUserId, $myId]
        );

        if ($existing) {
            // Karşı taraf bana istek atmışsa otomatik kabul et
            if ((int)$existing['from_user_id'] === $toUserId) {
                $this->doAccept((int)$existing['id'], $myId);
                Response::success(null, 'Arkadaşlık isteği kabul edildi');
            }
            Response::error('Zaten bir istek gönderilmiş', 409);
        }

        // Önceden bu yönde istek atmış mıyım? (accepted/rejected/canceled)
        // UNIQUE KEY çakışmasını önlemek için UPDATE ile yeniden aktifleştir
        $prevRequest = Database::fetchOne(
            'SELECT id FROM friend_requests WHERE from_user_id = ? AND to_user_id = ?',
            [$myId, $toUserId]
        );

        if ($prevRequest) {
            Database::execute(
                'UPDATE friend_requests SET status = "pending", updated_at = NOW() WHERE id = ?',
                [(int)$prevRequest['id']]
            );
            Response::success(['request_id' => (int)$prevRequest['id']], 'Arkadaşlık isteği gönderildi', 201);
        }

        $id = Database::insert(
            'INSERT INTO friend_requests (from_user_id, to_user_id, status, created_at)
             VALUES (?, ?, "pending", NOW())',
            [$myId, $toUserId]
        );

        Response::success(['request_id' => $id], 'Arkadaşlık isteği gönderildi', 201);
    }

    // POST /api/friends/request/{id}/accept
    public function acceptRequest(array $params): void
    {
        AuthMiddleware::handle();

        $reqId = (int)($params['id'] ?? 0);
        $myId  = Auth::id();

        $req = Database::fetchOne(
            'SELECT * FROM friend_requests WHERE id = ? AND to_user_id = ? AND status = "pending"',
            [$reqId, $myId]
        );

        if (!$req) Response::notFound('Arkadaşlık isteği bulunamadı');

        $this->doAccept($reqId, $myId);
        Response::success(null, 'Arkadaşlık isteği kabul edildi');
    }

    // POST /api/friends/request/{id}/reject
    public function rejectRequest(array $params): void
    {
        AuthMiddleware::handle();

        $reqId = (int)($params['id'] ?? 0);
        $myId  = Auth::id();

        $affected = Database::execute(
            'UPDATE friend_requests SET status = "rejected", updated_at = NOW()
             WHERE id = ? AND to_user_id = ? AND status = "pending"',
            [$reqId, $myId]
        );

        if (!$affected) Response::notFound('İstek bulunamadı');
        Response::success(null, 'İstek reddedildi');
    }

    // DELETE /api/friends/{friendUserId}
    public function removeFriend(array $params): void
    {
        AuthMiddleware::handle();

        $friendId = (int)($params['friendUserId'] ?? 0);
        $myId     = Auth::id();

        $u1 = min($myId, $friendId);
        $u2 = max($myId, $friendId);

        Database::execute(
            'DELETE FROM friends WHERE user_id = ? AND friend_user_id = ?',
            [$u1, $u2]
        );

        Response::success(null, 'Arkadaşlıktan çıkarıldı');
    }

    // POST /api/blocks  {blocked_id}
    public function block(array $params): void
    {
        AuthMiddleware::handle();

        $req       = new Request();
        $blockedId = $req->int('blocked_id');
        $myId      = Auth::id();

        if (!$blockedId || $blockedId === $myId) {
            Response::error('Geçersiz kullanıcı', 400);
        }

        // Arkadaşsa önce sil
        $u1 = min($myId, $blockedId);
        $u2 = max($myId, $blockedId);
        Database::execute('DELETE FROM friends WHERE user_id = ? AND friend_user_id = ?', [$u1, $u2]);

        // Bekleyen istekleri iptal et
        Database::execute(
            'UPDATE friend_requests SET status = "canceled"
             WHERE ((from_user_id = ? AND to_user_id = ?) OR (from_user_id = ? AND to_user_id = ?))
               AND status = "pending"',
            [$myId, $blockedId, $blockedId, $myId]
        );

        // Engelle (zaten varsa ignore)
        Database::execute(
            'INSERT IGNORE INTO blocks (blocker_id, blocked_id, created_at) VALUES (?, ?, NOW())',
            [$myId, $blockedId]
        );

        Response::success(null, 'Kullanıcı engellendi');
    }

    // DELETE /api/blocks/{userId}
    public function unblock(array $params): void
    {
        AuthMiddleware::handle();

        $blockedId = (int)($params['userId'] ?? 0);
        $myId      = Auth::id();

        Database::execute(
            'DELETE FROM blocks WHERE blocker_id = ? AND blocked_id = ?',
            [$myId, $blockedId]
        );

        Response::success(null, 'Engel kaldırıldı');
    }

    // GET /api/blocks
    public function blocklist(array $params): void
    {
        AuthMiddleware::handle();
        $myId = Auth::id();

        $rows = Database::fetchAll(
            'SELECT b.blocked_id, u.username, u.avatar, b.created_at
             FROM blocks b JOIN users u ON u.id = b.blocked_id
             WHERE b.blocker_id = ?',
            [$myId]
        );

        Response::success($rows);
    }

    // ── Yardımcılar ──────────────────────────────────────────────

    private function doAccept(int $reqId, int $myId): void
    {
        $req = Database::fetchOne('SELECT * FROM friend_requests WHERE id = ?', [$reqId]);
        if (!$req) return;

        Database::execute(
            'UPDATE friend_requests SET status = "accepted", updated_at = NOW() WHERE id = ?',
            [$reqId]
        );

        $u1 = min((int)$req['from_user_id'], $myId);
        $u2 = max((int)$req['from_user_id'], $myId);

        Database::execute(
            'INSERT IGNORE INTO friends (user_id, friend_user_id, created_at) VALUES (?, ?, NOW())',
            [$u1, $u2]
        );
    }

    private function areFriends(int $a, int $b): bool
    {
        $u1 = min($a, $b);
        $u2 = max($a, $b);
        $row = Database::fetchOne(
            'SELECT id FROM friends WHERE user_id = ? AND friend_user_id = ?',
            [$u1, $u2]
        );
        return $row !== null;
    }

    private function isBlocked(int $a, int $b): bool
    {
        $row = Database::fetchOne(
            'SELECT id FROM blocks
             WHERE (blocker_id = ? AND blocked_id = ?) OR (blocker_id = ? AND blocked_id = ?)
             LIMIT 1',
            [$a, $b, $b, $a]
        );
        return $row !== null;
    }
}
