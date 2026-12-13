<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'db_ecommerce';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $koneksi = new mysqli($host, $user, $password, $database);
    $koneksi->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('Database belum tersedia. Pastikan MySQL aktif dan impor database.sql.');
}

function rupiah(int|float $angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function e(mixed $nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validasi_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.');
    }
}

function url_gambar(string $gambar): string
{
    $gambar = trim($gambar);
    if ($gambar === '') return 'https://placehold.co/800x600/f1f5f9/64748b?text=Produk';
    if (preg_match('~^https?://~i', $gambar)) return $gambar;
    return 'uploads/' . rawurlencode(basename($gambar));
}

function jumlah_keranjang(): int
{
    return array_sum(array_map('intval', $_SESSION['keranjang'] ?? []));
}
