<?php
declare(strict_types=1);

namespace App\Core;

class Response
{
    public static function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function success(mixed $data = null, string $message = 'OK', int $status = 200): void
    {
        $payload = ['success' => true, 'message' => $message];
        if ($data !== null) $payload['data'] = $data;
        self::json($payload, $status);
    }

    public static function error(string $message, int $status = 400, mixed $errors = null): void
    {
        $payload = ['success' => false, 'error' => $message];
        if ($errors !== null) $payload['errors'] = $errors;
        self::json($payload, $status);
    }

    public static function unauthorized(string $message = 'Giriş yapmalısınız'): void
    {
        self::error($message, 401);
    }

    public static function forbidden(string $message = 'Bu işleme yetkiniz yok'): void
    {
        self::error($message, 403);
    }

    public static function notFound(string $message = 'Bulunamadı'): void
    {
        self::error($message, 404);
    }

    public static function redirect(string $url, int $status = 302): void
    {
        http_response_code($status);
        header("Location: $url");
        exit;
    }

    public static function view(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $file = VIEWS_PATH . '/' . $template . '.php';
        if (!file_exists($file)) {
            http_response_code(500);
            die("View bulunamadı: $template");
        }
        require $file;
    }
}
