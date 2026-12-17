<?php
declare(strict_types=1);
final class AuthController {
    public function loginForm(): void { View::render('auth/login', [], 'Masuk'); }
    public function login(): void {
        Csrf::verify(); $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL); $password = $_POST['password'] ?? '';
        $statement = $email ? db()->prepare('SELECT id, name, email, role, password_hash FROM users WHERE email = :email LIMIT 1') : null;
        if ($statement) $statement->execute(['email' => $email]);
        $user = $statement ? $statement->fetch() : null;
        if (!$user || !password_verify((string)$password, $user['password_hash'])) { Flash::set('error', 'Email atau kata sandi tidak tepat.'); Response::redirect('/login'); }
        Auth::login($user); Flash::set('success', 'Selamat datang, ' . $user['name'] . '!'); Response::redirect('/');
    }
    public function registerForm(): void { View::render('auth/register', [], 'Daftar'); }
    public function register(): void {
        Csrf::verify(); $name = trim($_POST['name'] ?? ''); $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL); $phone = trim($_POST['phone'] ?? ''); $password = $_POST['password'] ?? '';
        if (!$email || mb_strlen($name) < 3 || !preg_match('/^[0-9+\- ]{8,25}$/', $phone) || strlen($password) < 8) { Flash::set('error', 'Lengkapi data dengan benar. Kata sandi minimal 8 karakter.'); Response::redirect('/register'); }
        try {
            db()->prepare('INSERT INTO users (name,email,phone,password_hash) VALUES (:name,:email,:phone,:password_hash)')->execute([
                'name' => $name, 'email' => $email, 'phone' => $phone, 'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);
        } catch (PDOException) { Flash::set('error', 'Email sudah digunakan atau data tidak dapat disimpan.'); Response::redirect('/register'); }
        Flash::set('success', 'Pendaftaran berhasil. Silakan masuk.'); Response::redirect('/login');
    }
    public function logout(): void { Csrf::verify(); Auth::logout(); session_start(); Flash::set('success', 'Anda telah keluar.'); Response::redirect('/'); }
}
