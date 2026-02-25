<?php
declare(strict_types=1);

namespace App\Helpers;

class FileUpload
{
    private const ALLOWED_MIME = [
        'image/jpeg', 'image/png', 'image/gif', 'image/webp',
    ];
    private const ALLOWED_EXT = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    /**
     * Avatar yükle. Başarıda kaydedilen dosya adını, hata durumunda exception fırlatır.
     */
    public static function uploadAvatar(array $file, int $userId): string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('Dosya yükleme hatası: ' . $file['error']);
        }

        $maxSize = (int)($_ENV['UPLOAD_MAX_SIZE'] ?? 5242880); // 5 MB
        if ($file['size'] > $maxSize) {
            throw new \RuntimeException('Dosya boyutu çok büyük (max 5 MB)');
        }

        // MIME tipi doğrula (finfo ile, $_FILES['type'] güvenilmez)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, self::ALLOWED_MIME, true)) {
            throw new \RuntimeException('Desteklenmeyen dosya türü. Sadece JPG/PNG/GIF/WebP');
        }

        $ext      = self::mimeToExt($mime);
        $filename = 'avatar_' . $userId . '_' . time() . '.' . $ext;
        $uploadDir = PUBLIC_PATH . '/uploads/avatars/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $dest = $uploadDir . $filename;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            throw new \RuntimeException('Dosya kaydedilemedi');
        }

        return '/uploads/avatars/' . $filename;
    }

    private static function mimeToExt(string $mime): string
    {
        return match ($mime) {
            'image/jpeg'  => 'jpg',
            'image/png'   => 'png',
            'image/gif'   => 'gif',
            'image/webp'  => 'webp',
            default       => 'jpg',
        };
    }
}
