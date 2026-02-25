<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Middleware\AuthMiddleware;

class VoiceCallController
{
    // POST /api/calls  { conversation_id, peer_id }
    public function initiate(array $params): void
    {
        AuthMiddleware::handle();

        $req    = new Request();
        $convId = $req->int('conversation_id');
        $peerId = $req->str('peer_id');
        $myId   = Auth::id();

        if (!$convId || !$peerId) {
            Response::error('conversation_id ve peer_id gerekli', 400);
        }

        $conv = Database::fetchOne(
            'SELECT * FROM conversations WHERE id = ? AND (user1_id = ? OR user2_id = ?)',
            [$convId, $myId, $myId]
        );
        if (!$conv) Response::notFound('Konuşma bulunamadı');

        $calleeId = (int)$conv['user1_id'] === $myId
            ? (int)$conv['user2_id']
            : (int)$conv['user1_id'];

        // Aktif arama var mı?
        $active = Database::fetchOne(
            'SELECT id FROM voice_calls
             WHERE conversation_id = ? AND status IN ("calling","accepted")',
            [$convId]
        );
        if ($active) Response::error('Aktif bir arama zaten var', 409);

        // 30 saniyeden uzun süren çağrıları missed yap
        Database::execute(
            'UPDATE voice_calls SET status = "missed", updated_at = NOW()
             WHERE callee_id = ? AND status = "calling"
               AND created_at < DATE_SUB(NOW(), INTERVAL 30 SECOND)',
            [$calleeId]
        );

        $id = Database::insert(
            'INSERT INTO voice_calls (conversation_id, caller_id, callee_id, caller_peer_id, status, created_at)
             VALUES (?, ?, ?, ?, "calling", NOW())',
            [$convId, $myId, $calleeId, $peerId]
        );

        Response::success(['call_id' => $id], 'Arama başlatıldı', 201);
    }

    // GET /api/calls/incoming
    public function incoming(array $params): void
    {
        AuthMiddleware::handle();
        $myId = Auth::id();

        // Kendime yönelik 30 saniyeden yeni "calling" kayıt
        $call = Database::fetchOne(
            'SELECT vc.id, vc.conversation_id, vc.caller_id, vc.status, vc.caller_peer_id,
                    u.username, u.avatar
             FROM voice_calls vc
             JOIN users u ON u.id = vc.caller_id
             WHERE vc.callee_id = ? AND vc.status = "calling"
               AND vc.created_at > DATE_SUB(NOW(), INTERVAL 30 SECOND)
             ORDER BY vc.created_at DESC LIMIT 1',
            [$myId]
        );

        Response::success($call);
    }

    // GET /api/calls/{id}/status
    public function status(array $params): void
    {
        AuthMiddleware::handle();
        $callId = (int)($params['id'] ?? 0);
        $myId   = Auth::id();

        $call = Database::fetchOne(
            'SELECT status, callee_peer_id FROM voice_calls
             WHERE id = ? AND (caller_id = ? OR callee_id = ?)',
            [$callId, $myId, $myId]
        );

        if (!$call) Response::notFound('Arama bulunamadı');
        Response::success($call);
    }

    // POST /api/calls/{id}/accept  { peer_id }
    public function accept(array $params): void
    {
        AuthMiddleware::handle();
        $callId = (int)($params['id'] ?? 0);
        $req    = new Request();
        $peerId = $req->str('peer_id');
        $myId   = Auth::id();

        $call = Database::fetchOne(
            'SELECT * FROM voice_calls WHERE id = ? AND callee_id = ? AND status = "calling"',
            [$callId, $myId]
        );
        if (!$call) Response::notFound('Arama bulunamadı');

        Database::execute(
            'UPDATE voice_calls SET status = "accepted", callee_peer_id = ?, started_at = NOW(), updated_at = NOW()
             WHERE id = ?',
            [$peerId, $callId]
        );

        Response::success(['caller_peer_id' => $call['caller_peer_id']]);
    }

    // POST /api/calls/{id}/reject
    public function reject(array $params): void
    {
        AuthMiddleware::handle();
        $callId = (int)($params['id'] ?? 0);
        $myId   = Auth::id();

        Database::execute(
            'UPDATE voice_calls SET status = "rejected", updated_at = NOW()
             WHERE id = ? AND callee_id = ? AND status = "calling"',
            [$callId, $myId]
        );

        Response::success(null, 'Reddedildi');
    }

    // POST /api/calls/{id}/end
    public function end(array $params): void
    {
        AuthMiddleware::handle();
        $callId = (int)($params['id'] ?? 0);
        $myId   = Auth::id();

        Database::execute(
            'UPDATE voice_calls SET status = "ended", ended_at = NOW(), updated_at = NOW()
             WHERE id = ? AND (caller_id = ? OR callee_id = ?)
               AND status IN ("calling","accepted")',
            [$callId, $myId, $myId]
        );

        Response::success(null, 'Arama sonlandırıldı');
    }
}
