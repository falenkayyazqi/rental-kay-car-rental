<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/', 'secure' => $secure,
        'httponly' => true, 'samesite' => 'Lax'
    ]);
    session_start();
}

date_default_timezone_set('Asia/Jakarta');

$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';
$dbName = getenv('DB_NAME') ?: 'rental_mobil_kay';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa konfigurasi di config/config.php dan pastikan database sudah di-import.');
}

function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . $path); exit; }
function is_logged_in(): bool { return isset($_SESSION['user_id'], $_SESSION['role']); }
function require_login(): void { if (!is_logged_in()) redirect('/rental_kay/auth/login.php'); }
function require_role(string $role): void {
    require_login();
    if ($_SESSION['role'] !== $role) {
        http_response_code(403);
        exit('403 - Anda tidak memiliki akses ke halaman ini.');
    }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419); exit('Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.');
    }
}
function flash(string $type, string $message): void { $_SESSION['flash'] = ['type'=>$type, 'message'=>$message]; }
function get_flash(): ?array { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }
function rupiah(int|float $amount): string { return 'Rp ' . number_format((float)$amount, 0, ',', '.'); }
function car_image_url(?string $image): string {
    if (!$image) return '/rental_kay/assets/img/Home.jpg';

    
    
    if (str_starts_with($image, 'uploads/cars/')) {
        $relative = $image;
    } elseif (str_starts_with($image, 'assets/')) {
        $relative = $image;
    } else {
        $relative = 'assets/img/cars/' . basename($image);
    }

    $absolute = dirname(__DIR__) . '/' . $relative;
    if (!is_file($absolute)) return '/rental_kay/assets/img/Home.jpg';
    return '/rental_kay/' . str_replace('\\', '/', $relative);
}
