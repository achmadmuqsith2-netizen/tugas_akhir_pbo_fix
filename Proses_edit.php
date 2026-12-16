<?php

// Memulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memeriksa apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?pesan=" . urlencode("Silakan login terlebih dahulu."));
    exit;
}

// Memeriksa metode pengiriman
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Memeriksa token CSRF
$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !is_string($token) ||
    $token === '' ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    die("Permintaan tidak valid. Token keamanan tidak sesuai.");
}

// Memanggil class yang dibutuhkan
require_once __DIR__ . '/classes/PengelolaTugas.php';

try {

    // Mengambil data dari form
    $idInput = $_POST['id'] ?? '';
    $judulInput = $_POST['judul'] ?? '';
    $deskripsiInput = $_POST['deskripsi'] ?? '';
    $tanggalInput = $_POST['tanggal_deadline'] ?? '';
    $prioritasInput = $_POST['prioritas'] ?? '';
    $statusInput = $_POST['status'] ?? '';

    // Memeriksa tipe data input
    if (
        !is_string($idInput) ||
        !is_string($judulInput) ||
        !is_string($deskripsiInput) ||
        !is_string($tanggalInput) ||
        !is_string($prioritasInput) ||
        !is_string($statusInput)
    ) {
        throw new Exception("Format data yang dikirim tidak valid.");
    }

    // Membersihkan input
    $id = $idInput;
    $judul = trim($judulInput);
    $deskripsi = trim($deskripsiInput);
    $tanggal = trim($tanggalInput);
    $prioritas = trim($prioritasInput);
    $status = trim($statusInput);

    // Memeriksa ID tugas
    if (!ctype_digit($id) || (int)$id < 1) {
        throw new Exception("ID tugas tidak valid.");
    }

    // Memeriksa kelengkapan judul
    if ($judul === '') {
        throw new Exception("Judul tugas wajib diisi.");
    }

    // Memeriksa panjang judul
    if (mb_strlen($judul, 'UTF-8') > 150) {
        throw new Exception("Judul maksimal 150 karakter.");
    }

    // Memeriksa panjang deskripsi
    if (mb_strlen($deskripsi, 'UTF-8') > 1000) {
        throw new Exception("Deskripsi maksimal 1000 karakter.");
    }

    // Memeriksa pilihan prioritas
    if (!in_array($prioritas, ['Rendah', 'Sedang', 'Tinggi'], true)) {
        throw new Exception("Prioritas tidak valid.");
    }

    // Memeriksa pilihan status
    if (!in_array(
        $status,
        ['Belum Dikerjakan', 'Sedang Dikerjakan', 'Selesai'],
        true
    )) {
        throw new Exception("Status tidak valid.");
    }

    // Memeriksa format tanggal deadline
    if ($tanggal !== '') {

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            throw new Exception("Format tanggal deadline tidak valid.");
        }

        $bagianTanggal = explode('-', $tanggal);

        if (!checkdate(
            (int)$bagianTanggal[1],
            (int)$bagianTanggal[2],
            (int)$bagianTanggal[0]
        )) {
            throw new Exception("Tanggal deadline tidak valid.");
        }

    } else {
        $tanggal = null;
    }

    // Mengambil ID pengguna yang sedang login
    $user_id = $_SESSION['user_id'];

    // Membuat objek tugas
    $tugas = new TugasIndividu(
        $id,
        $user_id,
        $judul,
        $deskripsi,
        $tanggal,
        $prioritas,
        $status
    );

    // Mengedit tugas melalui PengelolaTugas
    $pengelola = new PengelolaTugas();

    $berhasil = $pengelola->editTugas(
        $id,
        $user_id,
        $tugas
    );

    // Memeriksa hasil perubahan
    if (!$berhasil) {

        $daftarTugas = $pengelola->tampilkanTugas($user_id);
        $ditemukan = false;

        foreach ($daftarTugas as $data) {
            if ((string)$data['id'] === (string)$id) {
                $ditemukan = true;
                break;
            }
        }

        if (!$ditemukan) {
            throw new Exception("Tugas tidak ditemukan atau Anda tidak memiliki akses.");
        }
    }

    // Kembali ke dashboard
    header("Location: index.php");
    exit;

} catch (PDOException $e) {

    die("Terjadi kesalahan saat memperbarui tugas.");

} catch (Exception $e) {

    die(htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));

}

?>