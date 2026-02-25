<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Middleware\AuthMiddleware;

class SearchController
{
    // GET /api/search?q=
    public function search(array $params): void
    {
        AuthMiddleware::handle();

        $req  = new Request();
        $raw  = trim($req->get('q', ''));

        if (mb_strlen($raw) < 2) {
            Response::success(['users' => [], 'listings' => []]);
            return;
        }

        $like = '%' . $raw . '%';

        $users = Database::fetchAll(
            'SELECT id, username, avatar, city
             FROM users
             WHERE (username LIKE ? OR city LIKE ?) AND is_banned = 0
             ORDER BY username ASC LIMIT 6',
            [$like, $like]
        );

        $listings = Database::fetchAll(
            'SELECT l.id, l.title, l.game_name, l.activity_name, l.activity_type, l.is_now,
                    u.username, u.avatar
             FROM listings l
             JOIN users u ON u.id = l.user_id
             WHERE (l.title LIKE ? OR l.game_name LIKE ? OR l.activity_name LIKE ?)
               AND l.status = "active"
             ORDER BY l.created_at DESC LIMIT 6',
            [$like, $like, $like]
        );

        Response::success(['users' => $users, 'listings' => $listings]);
    }
}
