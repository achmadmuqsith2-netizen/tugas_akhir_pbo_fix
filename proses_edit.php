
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

// Memanggil koneksi database
require_once 'config/database.php';

try {

    $db = new Database();
    $conn = $db->getConnection();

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

    // Mengubah tugas hanya jika dimiliki pengguna yang login
    $sql = "UPDATE tugas SET
            judul = :judul,
            deskripsi = :deskripsi,
            tanggal_deadline = :tanggal,
            prioritas = :prioritas,
            status = :status
            WHERE id = :id
            AND user_id = :user_id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':judul' => $judul,
        ':deskripsi' => $deskripsi,
        ':tanggal' => $tanggal,
        ':prioritas' => $prioritas,
        ':status' => $status,
        ':id' => $id,
        ':user_id' => $_SESSION['user_id']
    ]);

    // Memeriksa apakah tugas ditemukan dan dimiliki pengguna
    if ($stmt->rowCount() === 0) {

        $cek = $conn->prepare(
            "SELECT id FROM tugas
             WHERE id = :id AND user_id = :user_id"
        );

        $cek->execute([
            ':id' => $id,
            ':user_id' => $_SESSION['user_id']
        ]);

        if (!$cek->fetch()) {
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
