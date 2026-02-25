<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Response;

class AuthMiddleware
{
    public static function handle(): void
    {
        if (!Auth::check()) {
            $uri = $_SERVER['REQUEST_URI'] ?? '/';
            if (str_starts_with($uri, '/api/')) {
                Response::unauthorized();
            } else {
                Response::redirect('/giris');
            }
        }

        if (Auth::isBanned()) {
            Auth::logout();
            Response::error('Hesabınız askıya alınmıştır. Destek için iletişime geçin.', 403);
        }
    }

    public static function optionalAuth(): void
    {
        // Giriş yapmamış olsa da devam et; controller Auth::check() ile karar verir
    }
}
