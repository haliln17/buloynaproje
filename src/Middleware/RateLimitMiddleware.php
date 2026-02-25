<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Response;

class RateLimitMiddleware
{
    /**
     * Basit dosya/APCu tabanlı rate limiter.
     * Production'da Redis önerilir.
     */
    public static function handle(string $key, int $maxAttempts, int $decaySeconds): void
    {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $cacheKey = 'rate_' . md5($key . $ip);

        if (function_exists('apcu_fetch')) {
            $attempts = apcu_fetch($cacheKey) ?: 0;
            if ($attempts >= $maxAttempts) {
                Response::error('Çok fazla deneme. Lütfen bir süre bekleyin.', 429);
            }
            apcu_store($cacheKey, $attempts + 1, $decaySeconds);
        } else {
            // Fallback: session tabanlı (tek kullanıcı için, production'da kullanma)
            $sessionKey = 'rl_' . $cacheKey;
            if (!isset($_SESSION[$sessionKey])) {
                $_SESSION[$sessionKey] = ['count' => 0, 'reset_at' => time() + $decaySeconds];
            }
            if (time() > $_SESSION[$sessionKey]['reset_at']) {
                $_SESSION[$sessionKey] = ['count' => 0, 'reset_at' => time() + $decaySeconds];
            }
            $_SESSION[$sessionKey]['count']++;
            if ($_SESSION[$sessionKey]['count'] > $maxAttempts) {
                Response::error('Çok fazla deneme. Lütfen bir süre bekleyin.', 429);
            }
        }
    }
}
