<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;

class GoogleAuthController
{
    // ── Config ────────────────────────────────────────────────
    private static function clientId(): string
    {
        return $_ENV['GOOGLE_CLIENT_ID'] ?? '';
    }

    private static function clientSecret(): string
    {
        return $_ENV['GOOGLE_CLIENT_SECRET'] ?? '';
    }

    private static function redirectUri(): string
    {
        return rtrim($_ENV['APP_URL'] ?? '', '/') . '/auth/google/callback';
    }

    // ── 1. Kullanıcıyı Google'a yönlendir ────────────────────
    public function redirect(array $p): void
    {
        if (!self::clientId()) {
            Response::redirect('/giris?error=google_not_configured');
        }

        if (Auth::check()) {
            Response::redirect('/kesfet');
        }

        // CSRF state
        $state = bin2hex(random_bytes(16));
        $_SESSION['google_oauth_state'] = $state;

        $url = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
            'client_id'     => self::clientId(),
            'redirect_uri'  => self::redirectUri(),
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
            'access_type'   => 'online',
            'prompt'        => 'select_account',
        ]);

        header('Location: ' . $url);
        exit;
    }

    // ── 2. Google callback ────────────────────────────────────
    public function callback(array $p): void
    {
        $req = new Request();

        // Hata kontrolü (kullanıcı iptal etti vb.)
        if ($req->get('error')) {
            Response::redirect('/giris?error=google_cancelled');
        }

        // State doğrulama (CSRF)
        $state = $req->get('state', '');
        if (!$state || $state !== ($_SESSION['google_oauth_state'] ?? '')) {
            unset($_SESSION['google_oauth_state']);
            Response::redirect('/giris?error=invalid_state');
        }
        unset($_SESSION['google_oauth_state']);

        $code = $req->get('code', '');
        if (!$code) {
            Response::redirect('/giris?error=no_code');
        }

        // Code → Access Token
        $tokenData = self::exchangeCode($code);
        if (!$tokenData || empty($tokenData['access_token'])) {
            Response::redirect('/giris?error=token_error');
        }

        // Access Token → Kullanıcı bilgisi
        $googleUser = self::getUserInfo($tokenData['access_token']);
        if (!$googleUser || empty($googleUser['email'])) {
            Response::redirect('/giris?error=userinfo_error');
        }

        // DB'de bul veya oluştur
        $userId = self::findOrCreate($googleUser);

        Auth::login($userId);
        Response::redirect('/kesfet');
    }

    // ── Yardımcı: Code → Token ────────────────────────────────
    private static function exchangeCode(string $code): ?array
    {
        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query([
                'client_id'     => self::clientId(),
                'client_secret' => self::clientSecret(),
                'code'          => $code,
                'redirect_uri'  => self::redirectUri(),
                'grant_type'    => 'authorization_code',
            ]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        return $response ? json_decode($response, true) : null;
    }

    // ── Yardımcı: Token → Kullanıcı bilgisi ──────────────────
    private static function getUserInfo(string $accessToken): ?array
    {
        $ch = curl_init('https://www.googleapis.com/oauth2/v3/userinfo');
        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $accessToken],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        return $response ? json_decode($response, true) : null;
    }

    // ── Yardımcı: Kullanıcı bul veya oluştur ─────────────────
    private static function findOrCreate(array $g): int
    {
        $googleId = $g['sub']         ?? '';
        $email    = $g['email']       ?? '';
        $name     = $g['name']        ?? ($g['given_name'] ?? 'user');
        $avatar   = $g['picture']     ?? null;

        // 1. google_id ile bul
        $user = Database::fetchOne(
            'SELECT id FROM users WHERE google_id = ? LIMIT 1',
            [$googleId]
        );
        if ($user) return (int)$user['id'];

        // 2. Email ile bul → google_id ekle
        $user = Database::fetchOne(
            'SELECT id FROM users WHERE email = ? LIMIT 1',
            [$email]
        );
        if ($user) {
            Database::execute(
                'UPDATE users SET google_id = ? WHERE id = ?',
                [$googleId, $user['id']]
            );
            return (int)$user['id'];
        }

        // 3. Yeni kullanıcı oluştur
        $username = self::generateUsername($name);
        $id = Database::insert(
            'INSERT INTO users (username, email, google_id, password_hash, created_at)
             VALUES (?, ?, ?, ?, NOW())',
            [
                $username,
                $email,
                $googleId,
                password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT),
            ]
        );

        // Google avatar URL'ini kaydet
        if ($avatar) {
            Database::execute('UPDATE users SET avatar = ? WHERE id = ?', [$avatar, $id]);
        }

        return $id;
    }

    // ── Yardımcı: benzersiz kullanıcı adı üret ───────────────
    private static function generateUsername(string $name): string
    {
        $base = strtolower(preg_replace('/\s+/', '_', trim($name)));
        $base = preg_replace('/[^a-z0-9_]/', '', $base);
        $base = substr($base ?: 'user', 0, 25);

        $username = $base;
        $i = 1;
        while (Database::fetchOne(
            'SELECT id FROM users WHERE username = ? LIMIT 1',
            [$username]
        )) {
            $username = $base . $i;
            $i++;
        }

        return $username;
    }
}
