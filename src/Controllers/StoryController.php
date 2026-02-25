<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Response;
use App\Middleware\AuthMiddleware;

class StoryController
{
    // GET /api/stories — followed + own, grouped by user, active only
    public function index(array $params): void
    {
        AuthMiddleware::handle();
        $myId = Auth::id();

        $followed = Database::fetchAll(
            'SELECT following_id FROM follows WHERE follower_id = :id',
            ['id' => $myId]
        );
        $userIds = array_merge([$myId], array_column($followed, 'following_id'));

        if (empty($userIds)) {
            Response::success([]);
        }

        $in = implode(',', array_fill(0, count($userIds), '?'));

        $pdo  = Database::getInstance();
        $sql  = "SELECT s.id, s.user_id, s.media_url, s.media_type, s.caption,
                        s.created_at, s.expires_at,
                        u.username, u.avatar,
                        (SELECT COUNT(*) FROM story_views sv
                         WHERE sv.story_id = s.id AND sv.user_id = ?) AS i_viewed
                 FROM stories s
                 JOIN users u ON u.id = s.user_id
                 WHERE s.user_id IN ({$in}) AND s.expires_at > NOW()
                 ORDER BY s.created_at DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(array_merge([$myId], $userIds));
        $rows = $stmt->fetchAll();

        // Group by user
        $grouped = [];
        foreach ($rows as $s) {
            $uid = (int)$s['user_id'];
            if (!isset($grouped[$uid])) {
                $grouped[$uid] = [
                    'user'       => ['id' => $uid, 'username' => $s['username'], 'avatar' => $s['avatar']],
                    'has_unseen' => false,
                    'stories'    => [],
                ];
            }
            $viewed = (bool)$s['i_viewed'];
            if (!$viewed) $grouped[$uid]['has_unseen'] = true;
            $grouped[$uid]['stories'][] = [
                'id'         => (int)$s['id'],
                'media_url'  => $s['media_url'],
                'media_type' => $s['media_type'],
                'caption'    => $s['caption'],
                'created_at' => $s['created_at'],
                'expires_at' => $s['expires_at'],
                'i_viewed'   => $viewed,
            ];
        }

        // Own first, then unseen, then seen
        $result = array_values($grouped);
        usort($result, function ($a, $b) use ($myId) {
            if ($a['user']['id'] === $myId) return -1;
            if ($b['user']['id'] === $myId) return  1;
            return (int)$b['has_unseen'] - (int)$a['has_unseen'];
        });

        Response::success($result);
    }

    // GET /api/stories/mine — own stories with view counts
    public function myStories(array $params): void
    {
        AuthMiddleware::handle();
        $myId = Auth::id();

        $rows = Database::fetchAll(
            "SELECT s.id, s.media_url, s.media_type, s.caption,
                    s.created_at, s.expires_at,
                    (SELECT COUNT(*) FROM story_views sv WHERE sv.story_id = s.id) AS views_count
             FROM stories s
             WHERE s.user_id = :id AND s.expires_at > NOW()
             ORDER BY s.created_at DESC",
            ['id' => $myId]
        );

        Response::success(array_map(fn($s) => [
            'id'          => (int)$s['id'],
            'media_url'   => $s['media_url'],
            'media_type'  => $s['media_type'],
            'caption'     => $s['caption'],
            'created_at'  => $s['created_at'],
            'expires_at'  => $s['expires_at'],
            'views_count' => (int)$s['views_count'],
        ], $rows));
    }

    // GET /api/stories/user/{userId} — stories of a specific user
    public function userStories(array $params): void
    {
        $userId = (int)($params['userId'] ?? 0);

        $rows = Database::fetchAll(
            "SELECT s.id, s.media_url, s.media_type, s.caption,
                    s.created_at, s.expires_at, u.username, u.avatar
             FROM stories s
             JOIN users u ON u.id = s.user_id
             WHERE s.user_id = :uid AND s.expires_at > NOW()
             ORDER BY s.created_at ASC",
            ['uid' => $userId]
        );

        Response::success(array_map(fn($s) => [
            'id'         => (int)$s['id'],
            'media_url'  => $s['media_url'],
            'media_type' => $s['media_type'],
            'caption'    => $s['caption'],
            'created_at' => $s['created_at'],
            'expires_at' => $s['expires_at'],
            'author'     => ['id' => $userId, 'username' => $s['username'], 'avatar' => $s['avatar']],
        ], $rows));
    }

    // POST /api/stories — create story
    public function store(array $params): void
    {
        AuthMiddleware::handle();
        $userId  = Auth::id();
        $caption = trim($_POST['caption'] ?? '');

        $file    = $_FILES['media'] ?? null;
        $tmpName = $file ? (is_array($file['tmp_name']) ? ($file['tmp_name'][0] ?? '') : $file['tmp_name']) : '';
        $error   = $file ? (is_array($file['error'])   ? ($file['error'][0]   ?? 1)  : $file['error'])   : 1;
        $size    = $file ? (is_array($file['size'])    ? ($file['size'][0]    ?? 0)   : $file['size'])    : 0;

        if ($error !== UPLOAD_ERR_OK || !$tmpName) {
            Response::error('Medya dosyası gereklidir', 422);
        }
        if ($size > 50 * 1024 * 1024) {
            Response::error('Dosya çok büyük (max 50MB)', 400);
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $tmpName);
        finfo_close($finfo);

        $allowed = [
            'image/jpeg', 'image/png', 'image/gif', 'image/webp',
            'video/mp4', 'video/webm', 'video/quicktime',
        ];
        if (!in_array($mime, $allowed, true)) {
            Response::error('Desteklenmeyen dosya türü', 400);
        }

        $isVideo   = str_starts_with($mime, 'video/');
        $mediaType = $isVideo ? 'video' : 'image';
        $ext       = match ($mime) {
            'image/jpeg'      => 'jpg', 'image/png'  => 'png',
            'image/gif'       => 'gif', 'image/webp' => 'webp',
            'video/mp4'       => 'mp4', 'video/webm' => 'webm',
            'video/quicktime' => 'mov', default       => 'jpg',
        };

        $uploadDir = PUBLIC_PATH . '/uploads/stories/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $filename = 'story_' . $userId . '_' . time() . '.' . $ext;
        if (!move_uploaded_file($tmpName, $uploadDir . $filename)) {
            Response::error('Dosya kaydedilemedi', 500);
        }

        $mediaUrl  = '/uploads/stories/' . $filename;
        $expiresAt = date('Y-m-d H:i:s', time() + 86400);

        $id = Database::insert(
            'INSERT INTO stories (user_id, media_url, media_type, caption, expires_at)
             VALUES (:uid, :url, :type, :cap, :exp)',
            ['uid' => $userId, 'url' => $mediaUrl, 'type' => $mediaType, 'cap' => $caption ?: null, 'exp' => $expiresAt]
        );

        Response::success(['id' => $id, 'media_url' => $mediaUrl], 'Hikaye paylaşıldı', 201);
    }

    // DELETE /api/stories/{id}
    public function destroy(array $params): void
    {
        AuthMiddleware::handle();
        $storyId = (int)($params['id'] ?? 0);
        $userId  = Auth::id();

        $story = Database::fetchOne('SELECT id, user_id, media_url FROM stories WHERE id = :id', ['id' => $storyId]);
        if (!$story) Response::notFound();
        if ((int)$story['user_id'] !== $userId) Response::forbidden();

        $path = PUBLIC_PATH . $story['media_url'];
        if (file_exists($path)) @unlink($path);

        Database::execute('DELETE FROM stories WHERE id = :id', ['id' => $storyId]);
        Response::success(['deleted' => true]);
    }

    // POST /api/stories/{id}/view
    public function view(array $params): void
    {
        $storyId = (int)($params['id'] ?? 0);
        if (!Auth::check() || !$storyId) { Response::success(['ok' => true]); }

        Database::execute(
            'INSERT IGNORE INTO story_views (story_id, user_id) VALUES (:s, :u)',
            ['s' => $storyId, 'u' => Auth::id()]
        );
        Response::success(['ok' => true]);
    }
}
