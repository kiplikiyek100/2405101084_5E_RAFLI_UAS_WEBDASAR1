<?php
declare(strict_types=1);

function env(string $key, ?string $default = null): ?string
{
    static $values = null;
    if ($values === null) {
        $values = [];
        $file = dirname(__DIR__, 2) . '/.env';
        if (is_file($file)) {
            foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                if (!str_starts_with(trim($line), '#') && str_contains($line, '=')) {
                    [$name, $value] = explode('=', $line, 2);
                    $values[trim($name)] = trim($value, " \t\"'");
                }
            }
        }
    }
    return $_ENV[$key] ?? $values[$key] ?? getenv($key) ?: $default;
}

function db(): PDO
{
    static $connection = null;
    if ($connection instanceof PDO) return $connection;
    try {
        $connection = new PDO(
            sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', env('DB_HOST', '127.0.0.1'), env('DB_PORT', '3306'), env('DB_NAME')),
            env('DB_USER'),
            env('DB_PASSWORD'),
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    } catch (PDOException $e) {
        throw new RuntimeException('Koneksi database MySQL tidak tersedia. Periksa konfigurasi .env.', 0, $e);
    }
    return $connection;
}
