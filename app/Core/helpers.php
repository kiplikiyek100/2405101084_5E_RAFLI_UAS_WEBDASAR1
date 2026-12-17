<?php
declare(strict_types=1);

function e(mixed $value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }

function app_base_path(): string
{
    $configured = env('APP_URL');
    if ($configured) return rtrim((string) parse_url($configured, PHP_URL_PATH), '/');

    // Fallback untuk Laragon/XAMPP saat proyek dibuka dari subfolder, mis. /PROJEK%20UAS/public.
    return rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
}

function base_url(string $path = ''): string
{
    $configured = env('APP_URL');
    if ($configured) return rtrim($configured, '/') . $path;

    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $scheme = $secure ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $scheme . '://' . $host . app_base_path() . $path;
}
function url(string $path = '/'): string { return base_url($path); }

function logger(string $message): void {
    $file = dirname(__DIR__, 2) . '/storage/logs/app.log';
    error_log('[' . date('c') . '] ' . $message . PHP_EOL, 3, $file);
}

/** URL aset dengan versi dari waktu ubah file, supaya cache browser ikut diperbarui. */
function asset(string $path): string
{
    $file = dirname(__DIR__, 2) . '/public' . $path;
    $version = is_file($file) ? (string) filemtime($file) : '1';
    return base_url($path) . '?v=' . $version;
}

/** Nomor WhatsApp admin (format 62xxxxxxxxxx). Atur lewat WHATSAPP_NUMBER di .env. */
function wa_number(): string
{
    return preg_replace('/\D+/', '', (string) env('WHATSAPP_NUMBER', '6289525260404'));
}

function wa_display(): string
{
    $n = wa_number();
    if (str_starts_with($n, '62') && strlen($n) >= 11) {
        $local = substr($n, 2);
        return '+62 ' . substr($local, 0, 3) . ' ' . substr($local, 3, 4) . ' ' . substr($local, 7);
    }
    return '+' . $n;
}

/** Tanggal berbahasa Indonesia, mis. "Jumat, 11 Desember 2026, 19.30 WIB". */
function tanggal_id(string $datetime, bool $time = false, bool $weekday = false, bool $shortMonth = false): string
{
    static $days = [1 => 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    static $months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $ts = strtotime($datetime);
    if ($ts === false) return '';
    $month = $months[(int) date('n', $ts)];
    if ($shortMonth) $month = mb_substr($month, 0, 3);
    $text = date('j', $ts) . ' ' . $month . ' ' . date('Y', $ts);
    if ($weekday) $text = $days[(int) date('N', $ts)] . ', ' . $text;
    if ($time) $text .= ', ' . date('H.i', $ts) . ' WIB';
    return $text;
}

function bulan_singkat(string $datetime): string
{
    static $short = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $ts = strtotime($datetime);
    return $ts === false ? '' : $short[(int) date('n', $ts)];
}

function rupiah(float|int|string|null $amount): string
{
    return 'Rp' . "\u{00A0}" . number_format((float) $amount, 0, ',', '.');
}

/** Apakah path menu ini sedang dibuka? Dipakai untuk aria-current pada navigasi. */
function is_current(string $path): bool
{
    $current = '/' . trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    $base = app_base_path();
    if ($base !== '' && str_starts_with($current, $base)) $current = substr($current, strlen($base)) ?: '/';
    if ($path === '/') return $current === '/';
    return $current === $path || str_starts_with($current, $path . '/');
}

/** Label dan gaya status pesanan untuk pembeli. */
function order_status(array $order): array
{
    return match ($order['status']) {
        'paid' => ['Lunas', 'ok'],
        'awaiting_verification' => ['Menunggu verifikasi', 'wait'],
        'awaiting_payment' => ($order['payment_status'] ?? '') === 'rejected' ? ['Bukti ditolak', 'bad'] : ['Belum dibayar', 'wait'],
        'cancelled' => ['Dibatalkan', 'mute'],
        'expired' => ['Kedaluwarsa', 'mute'],
        default => [(string) $order['status'], 'mute'],
    };
}

/** Label status untuk tampilan admin. */
function status_label(?string $status): string
{
    static $labels = [
        'awaiting_payment' => 'Belum dibayar', 'awaiting_verification' => 'Menunggu verifikasi', 'paid' => 'Lunas',
        'cancelled' => 'Dibatalkan', 'expired' => 'Kedaluwarsa',
        'submitted' => 'Masuk', 'accepted' => 'Diterima', 'rejected' => 'Ditolak',
        'in_review' => 'Ditinjau', 'quoted' => 'Sudah ditawar',
        'draft' => 'Draf', 'published' => 'Tayang', 'archived' => 'Diarsipkan',
    ];
    return $labels[$status] ?? (string) $status;
}

/** Indikator langkah pemesanan: urutan nyata, jadi memakai daftar bernomor. */
function checkout_steps(int $current): string
{
    $steps = ['Data pemesan', 'Metode bayar', 'Bayar dan unggah bukti'];
    $html = '<ol class="steps" aria-label="Langkah pemesanan">';
    foreach ($steps as $i => $label) {
        $n = $i + 1;
        $state = $n < $current ? 'is-done' : ($n === $current ? 'is-current' : '');
        $aria = $n === $current ? ' aria-current="step"' : '';
        $html .= '<li class="' . $state . '"' . $aria . '><span>' . $n . '</span>' . e($label) . '</li>';
    }
    return $html . '</ol>';
}
