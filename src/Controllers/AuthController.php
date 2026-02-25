<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Helpers\Validator;
use App\Helpers\FileUpload;
use App\Models\User;
use App\Middleware\RateLimitMiddleware;
use App\Middleware\AuthMiddleware;

class AuthController
{
    // POST /api/auth/register
    public function register(array $params): void
    {
        $req = new Request();

        $v = Validator::make($req->all())
            ->required('username', 'Kullanıcı adı')
            ->username('username')
            ->required('email', 'E-posta')
            ->email('email')
            ->required('password', 'Şifre')
            ->minLength('password', 8, 'Şifre')
            ->required('password_confirm', 'Şifre tekrar');

        if ($v->fails()) {
            Response::error('Doğrulama hatası', 422, $v->errors());
        }

        $username        = trim($req->post('username', ''));
        $email           = strtolower(trim($req->post('email', '')));
        $password        = $req->post('password', '');
        $passwordConfirm = $req->post('password_confirm', '');
        $city            = trim($req->post('city', '')) ?: null;
        $age             = $req->post('age') !== null && $req->post('age') !== ''
                           ? (int)$req->post('age') : null;

        if ($password !== $passwordConfirm) {
            Response::error('Şifreler eşleşmiyor', 422);
        }

        if ($age !== null && ($age < 13 || $age > 100)) {
            Response::error('Yaş 13 ile 100 arasında olmalıdır', 422);
        }

        if ($city !== null && mb_strlen($city) > 100) {
            Response::error('Şehir adı en fazla 100 karakter olabilir', 422);
        }

        if (User::emailExists($email)) {
            Response::error('Bu e-posta adresi zaten kayıtlı', 409);
        }
        if (User::usernameExists($username)) {
            Response::error('Bu kullanıcı adı zaten alınmış', 409);
        }

        $userId = User::create([
            'username'      => $username,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
            'city'          => $city,
            'age'           => $age,
        ]);

        Auth::login($userId);

        $user = User::findById($userId);
        Response::success(User::publicProfile($user), 'Hesabınız oluşturuldu', 201);
    }

    // POST /api/auth/login
    public function login(array $params): void
    {
        // Rate limit: aynı IP'den 5 dakikada 5 deneme
        RateLimitMiddleware::handle(
            'login',
            (int)($_ENV['RATE_LIMIT_LOGIN'] ?? 5),
            (int)($_ENV['RATE_LIMIT_WINDOW'] ?? 300)
        );

        $req = new Request();

        $v = Validator::make($req->all())
            ->required('email', 'E-posta')
            ->required('password', 'Şifre');

        if ($v->fails()) {
            Response::error('E-posta ve şifre zorunludur', 422, $v->errors());
        }

        $email    = strtolower(trim($req->post('email', '')));
        $password = $req->post('password', '');

        $user = User::findByEmail($email);

        // Timing-safe karşılaştırma
        if (!$user || !password_verify($password, $user['password_hash'])) {
            Response::error('E-posta veya şifre hatalı', 401);
        }

        if ($user['is_banned']) {
            Response::error('Hesabınız askıya alınmıştır', 403);
        }

        Auth::login((int)$user['id']);

        Response::success(User::publicProfile($user), 'Giriş başarılı');
    }

    // POST /api/auth/logout
    public function logout(array $params): void
    {
        Auth::logout();
        Response::success(null, 'Çıkış yapıldı');
    }

    // GET /api/me
    public function me(array $params): void
    {
        AuthMiddleware::handle();

        $user  = User::findById(Auth::id());
        $games = User::getGames(Auth::id());

        User::updateLastActive(Auth::id());

        $uid = Auth::id();
        $followersCount = (int)(\App\Core\Database::fetchOne(
            'SELECT COUNT(*) AS c FROM follows WHERE following_id = :id', ['id' => $uid]
        )['c'] ?? 0);
        $followingCount = (int)(\App\Core\Database::fetchOne(
            'SELECT COUNT(*) AS c FROM follows WHERE follower_id = :id', ['id' => $uid]
        )['c'] ?? 0);
        $postsCount = (int)(\App\Core\Database::fetchOne(
            'SELECT COUNT(*) AS c FROM posts WHERE user_id = :id', ['id' => $uid]
        )['c'] ?? 0);

        Response::success(array_merge(
            User::publicProfile($user),
            [
                'email'           => $user['email'],
                'age'             => $user['age'] ? (int)$user['age'] : null,
                'games'           => $games,
                'followers_count' => $followersCount,
                'following_count' => $followingCount,
                'posts_count'     => $postsCount,
            ]
        ));
    }

    // PUT /api/me
    public function updateProfile(array $params): void
    {
        AuthMiddleware::handle();

        $req = new Request();

        $allowedFields = ['bio', 'city', 'age', 'username'];
        $updates = [];

        foreach ($allowedFields as $field) {
            if ($req->input($field) !== null) {
                $updates[$field] = match ($field) {
                    'age'  => $req->int($field),
                    default => $req->str($field),
                };
            }
        }

        if (isset($updates['username'])) {
            $v = Validator::make(['username' => $updates['username']])->username('username');
            if ($v->fails()) Response::error($v->firstError(), 422);

            if (User::usernameExists($updates['username'])) {
                $existing = User::findByUsername($updates['username']);
                if ($existing && (int)$existing['id'] !== Auth::id()) {
                    Response::error('Bu kullanıcı adı zaten alınmış', 409);
                }
            }
        }

        if (!empty($updates)) {
            User::update(Auth::id(), $updates);
        }

        // Oyun tercihleri güncelle
        $games = $req->post('games');
        if (is_array($games)) {
            $this->updateUserGames(Auth::id(), $games);
        }

        $user = User::findById(Auth::id());
        Response::success(User::publicProfile($user), 'Profil güncellendi');
    }

    // POST /api/me/avatar
    public function uploadAvatar(array $params): void
    {
        AuthMiddleware::handle();

        $file = $_FILES['avatar'] ?? null;
        if (!$file) {
            Response::error('Dosya bulunamadı', 400);
        }

        try {
            $path = FileUpload::uploadAvatar($file, Auth::id());
            User::updateAvatar(Auth::id(), $path);
            Response::success(['avatar' => $path], 'Avatar güncellendi');
        } catch (\RuntimeException $e) {
            Response::error($e->getMessage(), 400);
        }
    }

    private function updateUserGames(int $userId, array $games): void
    {
        // Mevcut oyunları sil, yenileri ekle
        \App\Core\Database::execute('DELETE FROM user_games WHERE user_id = ?', [$userId]);

        foreach (array_slice($games, 0, 10) as $g) {
            if (empty($g['game_name'])) continue;
            \App\Core\Database::insert(
                'INSERT INTO user_games (user_id, game_name, platform, rank)
                 VALUES (?, ?, ?, ?)',
                [
                    $userId,
                    substr((string)($g['game_name'] ?? ''), 0, 100),
                    in_array($g['platform'] ?? '', ['PC','PS','Xbox','Mobile','Switch','Other'])
                        ? $g['platform'] : 'PC',
                    substr((string)($g['rank'] ?? ''), 0, 50) ?: null,
                ]
            );
        }
    }
}
