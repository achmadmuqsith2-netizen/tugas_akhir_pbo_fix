<?php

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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$emailInput = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (!is_string($emailInput) || !is_string($password)) {
    header("Location: login.php?pesan=" . urlencode("Data login tidak valid."));
    exit;
}

$email = trim($emailInput);

if (empty($email) || empty($password)) {
    header("Location: login.php?pesan=" . urlencode("Email dan password wajib diisi."));
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: login.php?pesan=" . urlencode("Format email tidak valid."));
    exit;
}

try {

    $auth = new Autentikasi();

    $auth->login($email, $password);

    header("Location: index.php");
    exit;

} catch (Exception $e) {

    header("Location: login.php?pesan=" . urlencode($e->getMessage()));
    exit;
}

?>
