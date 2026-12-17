<?php
declare(strict_types=1);
final class Auth {
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function check(): bool { return self::user() !== null; }
    public static function login(array $user): void {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int)$user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']];
    }
    public static function logout(): void { $_SESSION = []; session_destroy(); }
    public static function requireLogin(): void {
        $sessionUser = self::user();
        if (!$sessionUser || !isset($sessionUser['id'])) {
            Flash::set('error', 'Silakan masuk terlebih dahulu.');
            Response::redirect('/login');
        }

        // Sesi dapat tetap tersimpan saat database di-reset atau akun dihapus.
        // Pastikan ID pada sesi masih merujuk ke baris users sebelum data lain
        // (misalnya orders.user_id) dibuat dengan ID tersebut.
        $statement = db()->prepare('SELECT id, name, email, role FROM users WHERE id = :id LIMIT 1');
        $statement->execute(['id' => (int) $sessionUser['id']]);
        $user = $statement->fetch();

        if (!$user) {
            unset($_SESSION['user']);
            Flash::set('error', 'Sesi akun Anda sudah tidak valid. Silakan masuk kembali.');
            Response::redirect('/login');
        }

        // Sinkronkan juga perubahan nama atau peran yang dilakukan admin.
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
    }
    public static function requireAdmin(): void { self::requireLogin(); if ((self::user()['role'] ?? '') !== 'admin') { http_response_code(403); exit('Akses admin diperlukan.'); } }
}
