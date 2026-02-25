<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class User
{
    public static function findById(int $id): ?array
    {
        return Database::fetchOne(
            'SELECT id, username, email, avatar, bio, city, age, role,
                    is_banned, email_verified, last_active, last_login, created_at
             FROM users WHERE id = ? LIMIT 1',
            [$id]
        );
    }

    public static function findByEmail(string $email): ?array
    {
        return Database::fetchOne(
            'SELECT * FROM users WHERE email = ? LIMIT 1',
            [$email]
        );
    }

    public static function findByUsername(string $username): ?array
    {
        return Database::fetchOne(
            'SELECT id, username, email, avatar, bio, city, age, role,
                    is_banned, last_active, created_at
             FROM users WHERE username = ? LIMIT 1',
            [$username]
        );
    }

    public static function emailExists(string $email): bool
    {
        $row = Database::fetchOne('SELECT id FROM users WHERE email = ? LIMIT 1', [$email]);
        return $row !== null;
    }

    public static function usernameExists(string $username): bool
    {
        $row = Database::fetchOne('SELECT id FROM users WHERE username = ? LIMIT 1', [$username]);
        return $row !== null;
    }

    public static function create(array $data): int
    {
        return Database::insert(
            'INSERT INTO users (username, email, password_hash, city, age, created_at)
             VALUES (:username, :email, :password_hash, :city, :age, NOW())',
            [
                ':username'      => $data['username'],
                ':email'         => $data['email'],
                ':password_hash' => $data['password_hash'],
                ':city'          => $data['city'] ?? null,
                ':age'           => $data['age']  ?? null,
            ]
        );
    }

    public static function update(int $id, array $fields): void
    {
        $allowed = ['avatar', 'bio', 'city', 'age', 'username'];
        $set = [];
        $params = [];

        foreach ($allowed as $col) {
            if (array_key_exists($col, $fields)) {
                $set[] = "`{$col}` = ?";
                $params[] = $fields[$col];
            }
        }

        if (empty($set)) return;

        $params[] = $id;
        Database::execute(
            'UPDATE users SET ' . implode(', ', $set) . ' WHERE id = ?',
            $params
        );
    }

    public static function updateAvatar(int $id, string $path): void
    {
        Database::execute('UPDATE users SET avatar = ? WHERE id = ?', [$path, $id]);
    }

    public static function updateLastActive(int $id): void
    {
        Database::execute('UPDATE users SET last_active = NOW() WHERE id = ?', [$id]);
    }

    public static function getGames(int $userId): array
    {
        return Database::fetchAll(
            'SELECT * FROM user_games WHERE user_id = ?',
            [$userId]
        );
    }

    // Online sayılma eşiği: son 5 dakika
    public static function isOnline(?string $lastActive): bool
    {
        if (!$lastActive) return false;
        return strtotime($lastActive) > (time() - 300);
    }

    public static function publicProfile(array $user): array
    {
        return [
            'id'          => $user['id'],
            'username'    => $user['username'],
            'avatar'      => $user['avatar'],
            'bio'         => $user['bio'],
            'city'        => $user['city'],
            'age'         => $user['age'] ? (int)$user['age'] : null,
            'is_online'   => self::isOnline($user['last_active'] ?? null),
            'last_active' => $user['last_active'],
            'created_at'  => $user['created_at'],
        ];
    }
}
