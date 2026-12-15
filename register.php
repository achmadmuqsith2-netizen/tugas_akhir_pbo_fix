<?php

require_once 'classes/Autentikasi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.php");
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$nim = trim($_POST['nim'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$konfirmasiPassword = $_POST['konfirmasi_password'] ?? '';

try {

    if (
        empty($nama) ||
        empty($nim) ||
        empty($email) ||
        empty($password) ||
        empty($konfirmasiPassword)
    ) {
        throw new Exception("Semua kolom wajib diisi.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Format email tidak valid.");
    }

    if (strlen($password) < 8) {
        throw new Exception("Password minimal 8 karakter.");
    }

    if ($password !== $konfirmasiPassword) {
        throw new Exception("Konfirmasi password tidak cocok.");
    }

    $auth = new Autentikasi();

    $auth->registrasi(
        $nama,
        $nim,
        $email,
        $password
    );

    header(
        "Location: login.php?pesan=" .
        urlencode("Registrasi berhasil. Silakan login.")
    );
    exit;

} catch (Exception $e) {

    header(
        "Location: register.php?pesan=" .
        urlencode($e->getMessage())
    );
    exit;
}
