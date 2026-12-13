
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

// Mengambil ID tugas
$id = $_POST['id'] ?? '';

// Memeriksa tipe dan validitas ID
if (
    !is_string($id) ||
    !ctype_digit($id) ||
    (int)$id < 1
) {
    die("ID tugas tidak valid.");
}

require_once 'config/database.php';

try {

    // Membuat koneksi database
    $db = new Database();
    $conn = $db->getConnection();

    // Menghapus tugas hanya milik pengguna yang login
    $stmt = $conn->prepare(
        "DELETE FROM tugas
         WHERE id = :id AND user_id = :user_id"
    );

    $stmt->execute([
        ':id' => $id,
        ':user_id' => $_SESSION['user_id']
    ]);

    // Memeriksa hasil penghapusan
    if ($stmt->rowCount() === 0) {
        die("Tugas tidak ditemukan atau Anda tidak memiliki akses.");
    }

    // Kembali ke dashboard
    header("Location: index.php");
    exit;

} catch (PDOException $e) {

    die("Terjadi kesalahan saat menghapus tugas.");

}

?>
