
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
    header("Location: tambah.php");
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

require_once 'config/database.php';

try {

    $db = new Database();
    $conn = $db->getConnection();

    // Mengambil ID pengguna yang sedang login
    $user_id = $_SESSION['user_id'];

    // Mengambil data dari form
    $judulInput = $_POST['judul'] ?? '';
    $deskripsiInput = $_POST['deskripsi'] ?? '';
    $deadlineInput = $_POST['tanggal_deadline'] ?? '';
    $prioritasInput = $_POST['prioritas'] ?? '';

    // Memeriksa tipe data input
    if (
        !is_string($judulInput) ||
        !is_string($deskripsiInput) ||
        !is_string($deadlineInput) ||
        !is_string($prioritasInput)
    ) {
        throw new Exception("Format data yang dikirim tidak valid.");
    }

    // Membersihkan input
    $judul = trim($judulInput);
    $deskripsi = trim($deskripsiInput);
    $tanggal_deadline = trim($deadlineInput);
    $prioritas = trim($prioritasInput);

    // Memeriksa kelengkapan data
    if (empty($judul) || empty($prioritas)) {
        throw new Exception("Judul dan prioritas wajib diisi.");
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

    // Memeriksa format tanggal deadline
    if ($tanggal_deadline !== '') {

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_deadline)) {
            throw new Exception("Format tanggal deadline tidak valid.");
        }

        $tanggal = explode('-', $tanggal_deadline);

        if (!checkdate(
            (int)$tanggal[1],
            (int)$tanggal[2],
            (int)$tanggal[0]
        )) {
            throw new Exception("Tanggal deadline tidak valid.");
        }

    } else {
        $tanggal_deadline = null;
    }

    // Menyimpan tugas beserta ID pengguna
    $sql = "INSERT INTO tugas
            (user_id, judul, deskripsi, tanggal_deadline, prioritas)
            VALUES
            (:user_id, :judul, :deskripsi, :deadline, :prioritas)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':user_id' => $user_id,
        ':judul' => $judul,
        ':deskripsi' => $deskripsi,
        ':deadline' => $tanggal_deadline,
        ':prioritas' => $prioritas
    ]);

    // Kembali ke dashboard
    header("Location: index.php");
    exit;

} catch (PDOException $e) {

    die("Terjadi kesalahan saat menyimpan tugas.");

} catch (Exception $e) {

    die(htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));

}

?>
