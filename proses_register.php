
<?php

require_once 'classes/Autentikasi.php';

// Memeriksa metode pengiriman
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.php");
    exit;
}

// Mengambil data dari form
$nama = trim($_POST['nama'] ?? '');
$nim = trim($_POST['nim'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$konfirmasiPassword = $_POST['konfirmasi_password'] ?? '';

try {

    // Memeriksa kelengkapan data
    if (
        empty($nama) ||
        empty($nim) ||
        empty($email) ||
        empty($password) ||
        empty($konfirmasiPassword)
    ) {
        throw new Exception("Semua kolom wajib diisi.");
    }

    // Memeriksa format email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Format email tidak valid.");
    }

    // Memeriksa panjang password
    if (strlen($password) < 8) {
        throw new Exception("Password minimal 8 karakter.");
    }

    // Memeriksa kesamaan password
    if ($password !== $konfirmasiPassword) {
        throw new Exception("Konfirmasi password tidak cocok.");
    }

    // Membuat objek autentikasi
    $auth = new Autentikasi();

    // Memproses registrasi
    $auth->registrasi(
        $nama,
        $nim,
        $email,
        $password
    );

    // Jika registrasi berhasil
    header(
        "Location: login.php?pesan=" .
        urlencode("Registrasi berhasil. Silakan login.")
    );
    exit;

} catch (Exception $e) {

    // Jika registrasi gagal
    header(
        "Location: register.php?pesan=" .
        urlencode($e->getMessage())
    );
    exit;
}
