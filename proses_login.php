
<?php

// Mengatur keamanan cookie session sebelum session dimulai
if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

require_once 'classes/Autentikasi.php';

// Memeriksa metode pengiriman
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

// Mengambil data login
$emailInput = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Memeriksa tipe data
if (!is_string($emailInput) || !is_string($password)) {
    header("Location: login.php?pesan=" . urlencode("Data login tidak valid."));
    exit;
}

$email = trim($emailInput);

// Memeriksa kelengkapan data
if (empty($email) || empty($password)) {
    header("Location: login.php?pesan=" . urlencode("Email dan password wajib diisi."));
    exit;
}

// Memeriksa format email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: login.php?pesan=" . urlencode("Format email tidak valid."));
    exit;
}

try {

    $auth = new Autentikasi();

    // Melakukan login
    $auth->login($email, $password);

    // Mengarahkan ke dashboard
    header("Location: index.php");
    exit;

} catch (Exception $e) {

    header("Location: login.php?pesan=" . urlencode($e->getMessage()));
    exit;
}

?>
