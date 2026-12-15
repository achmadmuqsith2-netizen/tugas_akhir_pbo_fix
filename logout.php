<?php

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

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !is_string($token) ||
    $token === '' ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    die("Permintaan tidak valid. Token keamanan tidak sesuai.");
}

$cookieParams = session_get_cookie_params();
$sessionName = session_name();

require_once 'classes/Autentikasi.php';

$auth = new Autentikasi();

$auth->logout();

setcookie($sessionName, '', [
    'expires' => time() - 42000,
    'path' => $cookieParams['path'],
    'domain' => $cookieParams['domain'],
    'secure' => $cookieParams['secure'],
    'httponly' => $cookieParams['httponly'],
    'samesite' => $cookieParams['samesite'] ?? 'Lax'
]);

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

header("Location: login.php?pesan=" . urlencode("Anda berhasil logout."));
exit;

?>
