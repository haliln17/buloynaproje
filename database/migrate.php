<?php
/**
 * Migration çalıştırıcı: php database/migrate.php
 */
declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));

// .env yükle
$envFile = ROOT_PATH . '/.env';
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
        [$k, $v] = explode('=', $line, 2);
        $_ENV[trim($k)] = trim($v);
    }
}

$host   = $_ENV['DB_HOST']   ?? 'localhost';
$port   = $_ENV['DB_PORT']   ?? '3306';
$dbname = $_ENV['DB_NAME']   ?? 'buloyna';
$user   = $_ENV['DB_USER']   ?? 'root';
$pass   = $_ENV['DB_PASS']   ?? '';

try {
    // Önce DB oluştur (yoksa)
    $pdo = new PDO(
        "mysql:host={$host};port={$port};charset=utf8mb4",
        $user, $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$dbname}`");

    echo "Veritabanı: {$dbname}\n";

    // Migration dosyalarını sırayla çalıştır
    $migDir = __DIR__ . '/migrations';
    $files  = glob($migDir . '/*.sql');
    sort($files);

    foreach ($files as $file) {
        $name = basename($file);
        $sql  = file_get_contents($file);

        // Yorum satırlarını temizle, sonra ; ile böl
        // Önce -- satır yorumlarını kaldır
        $sqlClean = preg_replace('/--[^\n]*/', '', $sql);
        // /* */ yorumlarını kaldır
        $sqlClean = preg_replace('/\/\*.*?\*\//s', '', $sqlClean);

        $statements = array_filter(
            array_map('trim', explode(';', $sqlClean)),
            fn($s) => !empty($s)
        );

        foreach ($statements as $stmt) {
            $pdo->exec($stmt);
        }

        echo "✓ {$name}\n";
    }

    echo "\nMigration tamamlandı!\n";
} catch (PDOException $e) {
    echo "HATA: " . $e->getMessage() . "\n";
    exit(1);
}
