<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Helpers\Haversine;

class Listing
{
    public static function create(array $data): int
    {
        return Database::insert(
            'INSERT INTO listings
             (user_id, activity_type, activity_name, title, game_name, platform, mode, rank, description,
              is_now, event_time, duration_min, contact_pref, contact_info,
              lat, lng, location_text, location_approx, status, created_at)
             VALUES
             (:user_id, :activity_type, :activity_name, :title, :game_name, :platform, :mode, :rank, :description,
              :is_now, :event_time, :duration_min, :contact_pref, :contact_info,
              :lat, :lng, :location_text, :location_approx, "active", NOW())',
            $data
        );
    }

    public static function findById(int $id): ?array
    {
        return Database::fetchOne(
            'SELECT l.*,
                    u.username, u.avatar, u.last_active,
                    u.city AS user_city
             FROM listings l
             JOIN users u ON u.id = l.user_id
             WHERE l.id = ? AND l.status != "deleted"
             LIMIT 1',
            [$id]
        );
    }

    /**
     * Haversine ile yakın ilanları çek.
     *
     * Örnek SQL:
     *   SELECT *, (6371 * ACOS(...)) AS distance_km
     *   FROM listings
     *   WHERE status = 'active'
     *   HAVING distance_km <= :radius
     *   ORDER BY distance_km ASC
     */
    public static function findNearby(array $filters): array
    {
        $lat    = isset($filters['lat']) && $filters['lat'] !== null ? (float)$filters['lat'] : null;
        $lng    = isset($filters['lng']) && $filters['lng'] !== null ? (float)$filters['lng'] : null;
        $radius = (float)($filters['radius'] ?? 25);
        $limit  = min((int)($filters['limit'] ?? 50), 100);
        $offset = (int)($filters['offset'] ?? 0);
        $hasLocation = ($lat !== null && $lng !== null);

        // Embed validated floats directly to avoid PDO named-param reuse issue (HY093)
        $distExpr = $hasLocation
            ? Haversine::sqlExpression((string)$lat, (string)$lng)
            : 'NULL';

        $where  = ['l.status = "active"'];
        $params = $hasLocation ? [':radius' => $radius] : [];

        if (!empty($filters['game'])) {
            $where[] = 'l.game_name = :game';
            $params[':game'] = $filters['game'];
        }
        if (!empty($filters['platform'])) {
            $where[] = 'l.platform = :platform';
            $params[':platform'] = $filters['platform'];
        }
        if (!empty($filters['mode'])) {
            $where[] = 'l.mode = :mode';
            $params[':mode'] = $filters['mode'];
        }
        if (isset($filters['is_now']) && $filters['is_now'] !== '') {
            $where[] = 'l.is_now = :is_now';
            $params[':is_now'] = (int)$filters['is_now'];
        }
        if (!empty($filters['date'])) {
            $where[] = 'DATE(l.event_time) = :date';
            $params[':date'] = $filters['date'];
        }
        if (!empty($filters['activity_type'])) {
            $where[] = 'l.activity_type = :activity_type';
            $params[':activity_type'] = $filters['activity_type'];
        }

        $whereStr = implode(' AND ', $where);
        // Sanal ilanlar konum bağımsız gösterilir; sosyal ilanlar radius ile filtrelenir
        $having   = $hasLocation
            ? "HAVING (l.activity_type = 'virtual' OR distance_km IS NULL OR distance_km <= :radius)"
            : '';
        $orderBy  = $hasLocation
            ? "ORDER BY CASE WHEN l.activity_type='virtual' THEN 1 ELSE 0 END ASC, distance_km ASC, l.created_at DESC"
            : 'ORDER BY l.created_at DESC';

        $sql = "
            SELECT l.*,
                   u.username, u.avatar, u.last_active,
                   {$distExpr} AS distance_km
            FROM listings l
            JOIN users u ON u.id = l.user_id
            WHERE {$whereStr}
            {$having}
            {$orderBy}
            LIMIT {$limit} OFFSET {$offset}
        ";

        $rows = Database::fetchAll($sql, $params);

        return array_map([self::class, 'formatRow'], $rows);
    }

    public static function findByUser(int $userId, string $status = 'active'): array
    {
        $rows = Database::fetchAll(
            'SELECT * FROM listings
             WHERE user_id = ? AND status = ?
             ORDER BY created_at DESC',
            [$userId, $status]
        );
        return array_map([self::class, 'formatRow'], $rows);
    }

    public static function update(int $id, int $userId, array $data): bool
    {
        $allowed = ['title','game_name','platform','mode','rank','description',
                    'is_now','event_time','duration_min','contact_pref','contact_info',
                    'lat','lng','location_text','status'];
        $set = [];
        $params = [];

        foreach ($allowed as $col) {
            if (array_key_exists($col, $data)) {
                $set[] = "`{$col}` = ?";
                $params[] = $data[$col];
            }
        }

        if (empty($set)) return false;

        $params[] = $id;
        $params[] = $userId;

        $affected = Database::execute(
            'UPDATE listings SET ' . implode(', ', $set) . ' WHERE id = ? AND user_id = ?',
            $params
        );

        return $affected > 0;
    }

    public static function softDelete(int $id, int $userId): bool
    {
        $affected = Database::execute(
            'UPDATE listings SET status = "deleted" WHERE id = ? AND user_id = ?',
            [$id, $userId]
        );
        return $affected > 0;
    }

    public static function incrementView(int $id): void
    {
        Database::execute('UPDATE listings SET view_count = view_count + 1 WHERE id = ?', [$id]);
    }

    public static function formatRow(array $row): array
    {
        return [
            'id'             => (int)$row['id'],
            'user_id'        => (int)$row['user_id'],
            'activity_type'  => $row['activity_type'] ?? 'virtual',
            'activity_name'  => $row['activity_name'] ?? null,
            'title'          => $row['title'],
            'game_name'      => $row['game_name'],
            'platform'       => $row['platform'],
            'mode'           => $row['mode'],
            'rank'           => $row['rank'],
            'description'    => $row['description'],
            'is_now'         => (bool)$row['is_now'],
            'event_time'     => $row['event_time'],
            'duration_min'   => $row['duration_min'] ? (int)$row['duration_min'] : null,
            'contact_pref'   => $row['contact_pref'],
            'lat'            => $row['lat'] ? (float)$row['lat'] : null,
            'lng'            => $row['lng'] ? (float)$row['lng'] : null,
            'location_text'  => $row['location_text'],
            'status'         => $row['status'],
            'view_count'     => (int)($row['view_count'] ?? 0),
            'created_at'     => $row['created_at'],
            'distance_km'    => isset($row['distance_km']) ? round((float)$row['distance_km'], 1) : null,
            'author'         => [
                'id'        => (int)$row['user_id'],
                'username'  => $row['username']  ?? null,
                'avatar'    => $row['avatar']    ?? null,
                'is_online' => \App\Models\User::isOnline($row['last_active'] ?? null),
            ],
        ];
    }
}
