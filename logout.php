
<?php

// Mengatur keamanan cookie session
if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

// Memeriksa apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Memeriksa metode pengiriman
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Memeriksa CSRF Token
$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !is_string($token) ||
    $token === '' ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    die("Permintaan tidak valid. Token keamanan tidak sesuai.");
}

// Menyimpan informasi cookie session sebelum session dihapus
$cookieParams = session_get_cookie_params();
$sessionName = session_name();

// Memanggil class autentikasi
require_once 'classes/Autentikasi.php';

// Membuat objek autentikasi
$auth = new Autentikasi();

// Menghapus session login
$auth->logout();

// Menghapus cookie session dari browser
setcookie($sessionName, '', [
    'expires' => time() - 42000,
    'path' => $cookieParams['path'],
    'domain' => $cookieParams['domain'],
    'secure' => $cookieParams['secure'],
    'httponly' => $cookieParams['httponly'],
    'samesite' => $cookieParams['samesite'] ?? 'Lax'
]);

// Mencegah halaman tersimpan di cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Mengarahkan pengguna ke halaman login
header("Location: login.php?pesan=" . urlencode("Anda berhasil logout."));
exit;

?>
