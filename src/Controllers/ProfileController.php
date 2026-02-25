<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Response;
use App\Models\User;
use App\Models\Listing;
use App\Middleware\AuthMiddleware;

class ProfileController
{
    // GET /api/stats
    public function stats(array $params): void
    {
        $users    = Database::fetchOne('SELECT COUNT(*) AS cnt FROM users WHERE is_banned = 0');
        $listings = Database::fetchOne("SELECT COUNT(*) AS cnt FROM listings WHERE status = 'active'");
        $cities   = Database::fetchOne(
            "SELECT COUNT(DISTINCT city) AS cnt FROM users WHERE city IS NOT NULL AND city != ''"
        );

        Response::success([
            'users'    => (int)($users['cnt']    ?? 0),
            'listings' => (int)($listings['cnt'] ?? 0),
            'cities'   => (int)($cities['cnt']   ?? 0),
        ]);
    }

    // GET /api/users/{username}
    public function show(array $params): void
    {
        AuthMiddleware::handle();

        $username = $params['username'] ?? '';
        $user     = User::findByUsername($username);

        if (!$user) Response::notFound('Kullanıcı bulunamadı');

        $games    = User::getGames((int)$user['id']);
        $listings = Listing::findByUser((int)$user['id']);

        // İlişki bilgisi (giriş yapılmışsa)
        $relationship = ['is_friend' => false, 'request_status' => null, 'is_self' => false];
        if (Auth::check()) {
            $myId = Auth::id();
            if ($myId === (int)$user['id']) {
                $relationship['is_self'] = true;
            } else {
                $u1 = min($myId, (int)$user['id']);
                $u2 = max($myId, (int)$user['id']);
                $f  = \App\Core\Database::fetchOne(
                    'SELECT id FROM friends WHERE user_id = ? AND friend_user_id = ?',
                    [$u1, $u2]
                );
                $r = \App\Core\Database::fetchOne(
                    'SELECT id, from_user_id, status FROM friend_requests
                     WHERE (from_user_id = ? AND to_user_id = ?)
                        OR (from_user_id = ? AND to_user_id = ?)
                     ORDER BY created_at DESC LIMIT 1',
                    [$myId, (int)$user['id'], (int)$user['id'], $myId]
                );
                $relationship['is_friend']         = $f !== null;
                $relationship['request_status']    = $r['status'] ?? null;
                $relationship['request_id']        = $r ? (int)$r['id'] : null;
                $relationship['request_direction'] = null;
                if ($r && $r['status'] === 'pending') {
                    $relationship['request_direction'] = ((int)$r['from_user_id'] === $myId) ? 'outgoing' : 'incoming';
                }
            }
        }

        // Takipçi / takip sayıları
        $followersCount = (int)(Database::fetchOne(
            'SELECT COUNT(*) AS c FROM follows WHERE following_id = :id', ['id' => (int)$user['id']]
        )['c'] ?? 0);
        $followingCount = (int)(Database::fetchOne(
            'SELECT COUNT(*) AS c FROM follows WHERE follower_id = :id', ['id' => (int)$user['id']]
        )['c'] ?? 0);

        $isFollowing = false;
        if (Auth::check() && !$relationship['is_self']) {
            $myId = Auth::id();
            $isFollowing = (bool)Database::fetchOne(
                'SELECT 1 FROM follows WHERE follower_id = :me AND following_id = :them',
                ['me' => $myId, 'them' => (int)$user['id']]
            );
        }

        $postsCount = (int)(Database::fetchOne(
            'SELECT COUNT(*) AS c FROM posts WHERE user_id = :id', ['id' => (int)$user['id']]
        )['c'] ?? 0);

        Response::success(array_merge(
            User::publicProfile($user),
            [
                'games'           => $games,
                'listings'        => array_map([Listing::class, 'formatRow'], $listings),
                'relationship'    => $relationship,
                'followers_count' => $followersCount,
                'following_count' => $followingCount,
                'is_following'    => $isFollowing,
                'posts_count'     => $postsCount,
            ]
        ));
    }

    // POST /api/users/{username}/follow
    public function follow(array $params): void
    {
        AuthMiddleware::handle();

        $username = $params['username'] ?? '';
        $target   = Database::fetchOne('SELECT id FROM users WHERE username = :u', ['u' => $username]);
        if (!$target) { Response::notFound('Kullanıcı bulunamadı'); }

        $myId       = Auth::id();
        $targetId   = (int)$target['id'];
        if ($myId === $targetId) { Response::error('Kendinizi takip edemezsiniz', 422); }

        Database::execute(
            'INSERT IGNORE INTO follows (follower_id, following_id) VALUES (:me, :them)',
            ['me' => $myId, 'them' => $targetId]
        );

        $count = (int)(Database::fetchOne(
            'SELECT COUNT(*) AS c FROM follows WHERE following_id = :id', ['id' => $targetId]
        )['c'] ?? 0);

        Response::success(['following' => true, 'followers_count' => $count]);
    }

    // DELETE /api/users/{username}/follow
    public function unfollow(array $params): void
    {
        AuthMiddleware::handle();

        $username = $params['username'] ?? '';
        $target   = Database::fetchOne('SELECT id FROM users WHERE username = :u', ['u' => $username]);
        if (!$target) { Response::notFound('Kullanıcı bulunamadı'); }

        $myId     = Auth::id();
        $targetId = (int)$target['id'];

        Database::execute(
            'DELETE FROM follows WHERE follower_id = :me AND following_id = :them',
            ['me' => $myId, 'them' => $targetId]
        );

        $count = (int)(Database::fetchOne(
            'SELECT COUNT(*) AS c FROM follows WHERE following_id = :id', ['id' => $targetId]
        )['c'] ?? 0);

        Response::success(['following' => false, 'followers_count' => $count]);
    }
}
