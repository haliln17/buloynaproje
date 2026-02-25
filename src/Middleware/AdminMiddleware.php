<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Response;

class AdminMiddleware
{
    public static function handle(): void
    {
        AuthMiddleware::handle();

        if (!Auth::isAdmin()) {
            Response::forbidden('Admin erişimi gerekli');
        }
    }
}
