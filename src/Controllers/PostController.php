<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Middleware\AuthMiddleware;

class PostController
{
    // GET /api/posts?limit=20&before_id=xxx&user_id=xxx
    public function index(array $params): void
    {
        $req      = new Request();
        $limit    = min($req->int('limit', 20), 50);
        $beforeId = $req->int('before_id', 0);
        $userId   = $req->int('user_id', 0);
        $feed     = $req->str('feed', '');
        $myId     = Auth::check() ? Auth::id() : 0;

        $conditions = ['1=1'];
        if ($beforeId > 0) $conditions[] = 'p.id < :before_id';
        if ($userId > 0) {
            $conditions[] = 'p.user_id = :user_id';
        } elseif ($feed === 'following' && $myId) {
            $conditions[] = '(p.user_id = :feed_my_id OR p.user_id IN (SELECT following_id FROM follows WHERE follower_id = :feed_follower_id))';
        }
        $where = implode(' AND ', $conditions);

        $pdo  = Database::getInstance();
        $sql  = "SELECT p.id, p.user_id, p.body, p.media_json, p.created_at,
                        u.username, u.avatar, u.last_active,
                        (SELECT COUNT(*) FROM post_likes pl WHERE pl.post_id = p.id) AS likes_count,
                        (SELECT COUNT(*) FROM post_comments pc WHERE pc.post_id = p.id) AS comments_count,
                        (SELECT COUNT(*) FROM post_saves ps WHERE ps.post_id = p.id) AS saves_count
                        " . ($myId ? ",
                        (SELECT COUNT(*) FROM post_likes WHERE post_id = p.id AND user_id = :my_id_like) AS i_liked,
                        (SELECT COUNT(*) FROM post_saves WHERE post_id = p.id AND user_id = :my_id_save) AS i_saved
                        " : ", 0 AS i_liked, 0 AS i_saved") . "
                 FROM posts p
                 JOIN users u ON u.id = p.user_id
                 WHERE {$where}
                 ORDER BY p.id DESC
                 LIMIT :limit";

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        if ($beforeId > 0)  $stmt->bindValue(':before_id', $beforeId, \PDO::PARAM_INT);
        if ($userId > 0) {
            $stmt->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        } elseif ($feed === 'following' && $myId) {
            $stmt->bindValue(':feed_my_id',       $myId, \PDO::PARAM_INT);
            $stmt->bindValue(':feed_follower_id', $myId, \PDO::PARAM_INT);
        }
        if ($myId) {
            $stmt->bindValue(':my_id_like', $myId, \PDO::PARAM_INT);
            $stmt->bindValue(':my_id_save', $myId, \PDO::PARAM_INT);
        }
        $stmt->execute();
        $rows = $stmt->fetchAll();

        $posts = array_map(fn(array $r): array => [
            'id'             => (int)$r['id'],
            'body'           => $r['body'],
            'media'          => $r['media_json'] ? json_decode($r['media_json'], true) : [],
            'created_at'     => $r['created_at'],
            'likes_count'    => (int)$r['likes_count'],
            'comments_count' => (int)$r['comments_count'],
            'saves_count'    => (int)$r['saves_count'],
            'i_liked'        => (bool)$r['i_liked'],
            'i_saved'        => (bool)$r['i_saved'],
            'author'         => [
                'id'        => (int)$r['user_id'],
                'username'  => $r['username'],
                'avatar'    => $r['avatar'],
                'is_online' => $r['last_active'] && strtotime($r['last_active']) > (time() - 300),
            ],
        ], $rows);

        Response::success($posts);
    }

    // POST /api/posts  (multipart/form-data: body, media[])
    public function store(array $params): void
    {
        AuthMiddleware::handle();

        $userId = Auth::id();
        $body   = trim($_POST['body'] ?? '');

        $hasMedia = !empty($_FILES['media']['name']) &&
                    (is_array($_FILES['media']['name']) ? !empty($_FILES['media']['name'][0]) : true);

        if ($body === '' && !$hasMedia) {
            Response::error('En az bir metin veya resim gereklidir', 422);
        }

        if (mb_strlen($body) > 2000) {
            Response::error('Metin en fazla 2000 karakter olabilir', 422);
        }

        $mediaItems = [];
        $uploadDir  = PUBLIC_PATH . '/uploads/posts/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $allowedMime = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize     = 8 * 1024 * 1024;

        if (!empty($_FILES['media']['name'][0])) {
            $files = $_FILES['media'];
            $count = min(is_array($files['name']) ? count($files['name']) : 1, 4);

            for ($i = 0; $i < $count; $i++) {
                $tmpName = is_array($files['tmp_name']) ? $files['tmp_name'][$i] : $files['tmp_name'];
                $error   = is_array($files['error'])   ? $files['error'][$i]    : $files['error'];
                $size    = is_array($files['size'])    ? $files['size'][$i]     : $files['size'];

                if ($error !== UPLOAD_ERR_OK || !$tmpName || $size > $maxSize) continue;

                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime  = finfo_file($finfo, $tmpName);
                finfo_close($finfo);
                if (!in_array($mime, $allowedMime, true)) continue;

                $ext      = match ($mime) {
                    'image/jpeg' => 'jpg', 'image/png' => 'png',
                    'image/gif'  => 'gif', default      => 'webp',
                };
                $filename = 'post_' . $userId . '_' . time() . '_' . $i . '.' . $ext;
                if (move_uploaded_file($tmpName, $uploadDir . $filename)) {
                    $mediaItems[] = ['type' => 'image', 'url' => '/uploads/posts/' . $filename];
                }
            }
        }

        $id = Database::insert(
            'INSERT INTO posts (user_id, body, media_json) VALUES (:uid, :body, :media)',
            ['uid' => $userId, 'body' => $body ?: null, 'media' => $mediaItems ? json_encode($mediaItems) : null]
        );

        Response::success(['id' => $id], 'Oluşturuldu', 201);
    }

    // DELETE /api/posts/{id}
    public function destroy(array $params): void
    {
        AuthMiddleware::handle();

        $postId = (int)($params['id'] ?? 0);
        $userId = Auth::id();

        $post = Database::fetchOne('SELECT id, user_id, media_json FROM posts WHERE id = :id', ['id' => $postId]);
        if (!$post) Response::notFound();
        if ((int)$post['user_id'] !== $userId) Response::forbidden();

        if ($post['media_json']) {
            foreach (json_decode($post['media_json'], true) ?? [] as $item) {
                $path = PUBLIC_PATH . $item['url'];
                if (file_exists($path)) @unlink($path);
            }
        }

        Database::execute('DELETE FROM posts WHERE id = :id', ['id' => $postId]);
        Response::success(['deleted' => true]);
    }

    // POST /api/posts/{id}/like
    public function like(array $params): void
    {
        AuthMiddleware::handle();
        $postId = (int)($params['id'] ?? 0);
        $myId   = Auth::id();

        if (!Database::fetchOne('SELECT id FROM posts WHERE id = :id', ['id' => $postId])) {
            Response::notFound();
        }

        Database::execute(
            'INSERT IGNORE INTO post_likes (user_id, post_id) VALUES (:u, :p)',
            ['u' => $myId, 'p' => $postId]
        );

        $count = (int)(Database::fetchOne(
            'SELECT COUNT(*) AS c FROM post_likes WHERE post_id = :p', ['p' => $postId]
        )['c'] ?? 0);

        Response::success(['liked' => true, 'likes_count' => $count]);
    }

    // DELETE /api/posts/{id}/like
    public function unlike(array $params): void
    {
        AuthMiddleware::handle();
        $postId = (int)($params['id'] ?? 0);
        $myId   = Auth::id();

        Database::execute(
            'DELETE FROM post_likes WHERE user_id = :u AND post_id = :p',
            ['u' => $myId, 'p' => $postId]
        );

        $count = (int)(Database::fetchOne(
            'SELECT COUNT(*) AS c FROM post_likes WHERE post_id = :p', ['p' => $postId]
        )['c'] ?? 0);

        Response::success(['liked' => false, 'likes_count' => $count]);
    }

    // GET /api/posts/{id}/comments
    public function comments(array $params): void
    {
        $postId = (int)($params['id'] ?? 0);

        if (!Database::fetchOne('SELECT id FROM posts WHERE id = :id', ['id' => $postId])) {
            Response::notFound();
        }

        $rows = Database::fetchAll(
            'SELECT c.id, c.body, c.created_at, c.user_id,
                    u.username, u.avatar
             FROM post_comments c
             JOIN users u ON u.id = c.user_id
             WHERE c.post_id = :p
             ORDER BY c.created_at ASC
             LIMIT 200',
            ['p' => $postId]
        );

        $myId = Auth::check() ? Auth::id() : 0;

        $comments = array_map(fn(array $r): array => [
            'id'         => (int)$r['id'],
            'body'       => $r['body'],
            'created_at' => $r['created_at'],
            'is_mine'    => $myId === (int)$r['user_id'],
            'author'     => [
                'id'       => (int)$r['user_id'],
                'username' => $r['username'],
                'avatar'   => $r['avatar'],
            ],
        ], $rows);

        Response::success($comments);
    }

    // POST /api/posts/{id}/comments
    public function addComment(array $params): void
    {
        AuthMiddleware::handle();
        $postId = (int)($params['id'] ?? 0);
        $myId   = Auth::id();

        if (!Database::fetchOne('SELECT id FROM posts WHERE id = :id', ['id' => $postId])) {
            Response::notFound();
        }

        $req  = new Request();
        $body = trim($req->str('body'));
        if ($body === '') Response::error('Yorum boş olamaz', 422);
        if (mb_strlen($body) > 1000) Response::error('Yorum en fazla 1000 karakter olabilir', 422);

        $id = Database::insert(
            'INSERT INTO post_comments (post_id, user_id, body) VALUES (:p, :u, :b)',
            ['p' => $postId, 'u' => $myId, 'b' => $body]
        );

        $me = Database::fetchOne('SELECT username, avatar FROM users WHERE id = :id', ['id' => $myId]);

        Response::success([
            'id'         => $id,
            'body'       => $body,
            'created_at' => date('Y-m-d H:i:s'),
            'is_mine'    => true,
            'author'     => [
                'id'       => $myId,
                'username' => $me['username'],
                'avatar'   => $me['avatar'],
            ],
        ], 'Yorum eklendi', 201);
    }

    // DELETE /api/posts/{id}/comments/{commentId}
    public function deleteComment(array $params): void
    {
        AuthMiddleware::handle();
        $commentId = (int)($params['commentId'] ?? 0);
        $myId      = Auth::id();

        $comment = Database::fetchOne('SELECT id, user_id FROM post_comments WHERE id = :id', ['id' => $commentId]);
        if (!$comment) Response::notFound();
        if ((int)$comment['user_id'] !== $myId) Response::forbidden();

        Database::execute('DELETE FROM post_comments WHERE id = :id', ['id' => $commentId]);
        Response::success(['deleted' => true]);
    }

    // POST /api/posts/{id}/save
    public function save(array $params): void
    {
        AuthMiddleware::handle();
        $postId = (int)($params['id'] ?? 0);
        $myId   = Auth::id();

        if (!Database::fetchOne('SELECT id FROM posts WHERE id = :id', ['id' => $postId])) {
            Response::notFound();
        }

        Database::execute(
            'INSERT IGNORE INTO post_saves (user_id, post_id) VALUES (:u, :p)',
            ['u' => $myId, 'p' => $postId]
        );

        Response::success(['saved' => true]);
    }

    // DELETE /api/posts/{id}/save
    public function unsave(array $params): void
    {
        AuthMiddleware::handle();
        $postId = (int)($params['id'] ?? 0);
        $myId   = Auth::id();

        Database::execute(
            'DELETE FROM post_saves WHERE user_id = :u AND post_id = :p',
            ['u' => $myId, 'p' => $postId]
        );

        Response::success(['saved' => false]);
    }
}
