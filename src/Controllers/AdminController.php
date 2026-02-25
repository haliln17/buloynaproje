<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Middleware\AdminMiddleware;

class AdminController
{
    // GET /api/admin/users?q=..&page=1
    public function users(array $params): void
    {
        AdminMiddleware::handle();

        $req    = new Request();
        $q      = $req->get('q', '');
        $page   = max(1, $req->int('page', 1));
        $limit  = 30;
        $offset = ($page - 1) * $limit;

        $where  = '1=1';
        $binds  = [];
        if ($q) {
            $where  = '(username LIKE ? OR email LIKE ?)';
            $binds  = ["%$q%", "%$q%"];
        }

        $total = Database::fetchOne("SELECT COUNT(*) AS cnt FROM users WHERE $where", $binds);
        $rows  = Database::fetchAll(
            "SELECT id, username, email, role, is_banned, email_verified, last_active, created_at
             FROM users WHERE $where ORDER BY created_at DESC LIMIT $limit OFFSET $offset",
            $binds
        );

        Response::success([
            'data'  => $rows,
            'total' => (int)$total['cnt'],
            'page'  => $page,
        ]);
    }

    // POST /api/admin/users/{id}/ban
    public function banUser(array $params): void
    {
        AdminMiddleware::handle();
        $id = (int)($params['id'] ?? 0);
        Database::execute('UPDATE users SET is_banned = 1 WHERE id = ?', [$id]);
        Response::success(null, 'Kullanıcı askıya alındı');
    }

    // POST /api/admin/users/{id}/unban
    public function unbanUser(array $params): void
    {
        AdminMiddleware::handle();
        $id = (int)($params['id'] ?? 0);
        Database::execute('UPDATE users SET is_banned = 0 WHERE id = ?', [$id]);
        Response::success(null, 'Kullanıcı askıdan kaldırıldı');
    }

    // GET /api/admin/listings?status=active&page=1
    public function listings(array $params): void
    {
        AdminMiddleware::handle();

        $req    = new Request();
        $status = $req->get('status', 'active');
        $page   = max(1, $req->int('page', 1));
        $limit  = 30;
        $offset = ($page - 1) * $limit;

        $allowed = ['active','closed','deleted'];
        if (!in_array($status, $allowed, true)) $status = 'active';

        $total = Database::fetchOne(
            'SELECT COUNT(*) AS cnt FROM listings WHERE status = ?', [$status]
        );
        $rows  = Database::fetchAll(
            'SELECT l.id, l.title, l.game_name, l.platform, l.status, l.created_at,
                    u.username, u.email
             FROM listings l JOIN users u ON u.id = l.user_id
             WHERE l.status = ?
             ORDER BY l.created_at DESC LIMIT ? OFFSET ?',
            [$status, $limit, $offset]
        );

        Response::success(['data' => $rows, 'total' => (int)$total['cnt'], 'page' => $page]);
    }

    // DELETE /api/admin/listings/{id}
    public function deleteListing(array $params): void
    {
        AdminMiddleware::handle();
        $id = (int)($params['id'] ?? 0);
        Database::execute('UPDATE listings SET status = "deleted" WHERE id = ?', [$id]);
        Response::success(null, 'İlan silindi');
    }

    // GET /api/admin/reports?status=open&page=1
    public function reports(array $params): void
    {
        AdminMiddleware::handle();

        $req    = new Request();
        $status = $req->get('status', 'open');
        $page   = max(1, $req->int('page', 1));
        $limit  = 30;
        $offset = ($page - 1) * $limit;

        $total = Database::fetchOne(
            'SELECT COUNT(*) AS cnt FROM reports WHERE status = ?', [$status]
        );
        $rows  = Database::fetchAll(
            'SELECT r.*, u.username AS reporter_username
             FROM reports r JOIN users u ON u.id = r.reporter_id
             WHERE r.status = ?
             ORDER BY r.created_at DESC LIMIT ? OFFSET ?',
            [$status, $limit, $offset]
        );

        Response::success(['data' => $rows, 'total' => (int)$total['cnt'], 'page' => $page]);
    }

    // POST /api/admin/reports/{id}  {status: reviewed|dismissed, admin_note}
    public function resolveReport(array $params): void
    {
        AdminMiddleware::handle();

        $id  = (int)($params['id'] ?? 0);
        $req = new Request();

        $status = $req->str('status');
        if (!in_array($status, ['reviewed','dismissed'], true)) {
            Response::error('Geçersiz durum', 400);
        }

        Database::execute(
            'UPDATE reports SET status = ?, admin_note = ?, reviewed_by = ?, reviewed_at = NOW()
             WHERE id = ?',
            [$status, $req->str('admin_note') ?: null, \App\Core\Auth::id(), $id]
        );

        Response::success(null, 'Rapor güncellendi');
    }
}
