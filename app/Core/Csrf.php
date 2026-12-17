<?php
declare(strict_types=1);

final class Csrf {
    public static function token(): string {
        return $_SESSION['_csrf'] ??= bin2hex(random_bytes(32));
    }
    public static function input(): string { return '<input type="hidden" name="_token" value="' . e(self::token()) . '">'; }
    public static function verify(): void {
        $token = $_POST['_token'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['_csrf'] ?? '', $token)) {
            http_response_code(419); exit('Permintaan tidak valid. Silakan muat ulang halaman dan coba kembali.');
        }
    }
}
