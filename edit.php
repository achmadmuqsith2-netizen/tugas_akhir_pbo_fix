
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

// Membuat token CSRF jika belum tersedia
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Memanggil koneksi database
require_once 'config/database.php';

$db = new Database();
$conn = $db->getConnection();

// Mengambil ID tugas
$id = $_GET['id'] ?? null;

// Memeriksa apakah ID valid
if (!$id || !ctype_digit((string) $id)) {
    die("ID tugas tidak valid.");
}

try {

    // Mengambil tugas berdasarkan ID dan pemiliknya
    $stmt = $conn->prepare(
        "SELECT * FROM tugas
         WHERE id = :id AND user_id = :user_id"
    );

    $stmt->execute([
        ':id' => $id,
        ':user_id' => $_SESSION['user_id']
    ]);

    $tugas = $stmt->fetch();

    // Memeriksa apakah tugas ditemukan dan dimiliki pengguna
    if (!$tugas) {
        die("Tugas tidak ditemukan atau Anda tidak memiliki akses.");
    }

} catch (PDOException $e) {
    die("Terjadi kesalahan saat mengambil data tugas.");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas - Taskify</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
    <h1>Edit Tugas</h1>

    <form action="proses_edit.php" method="POST">

        <input type="hidden" name="id"
               value="<?= htmlspecialchars($tugas['id']) ?>">

        <!-- Token CSRF -->
        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <label>Judul Tugas</label>
        <input type="text" name="judul"
               value="<?= htmlspecialchars($tugas['judul']) ?>" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi"><?= htmlspecialchars($tugas['deskripsi'] ?? '') ?></textarea>

        <label>Tanggal Deadline</label>
        <input type="date" name="tanggal_deadline"
               value="<?= htmlspecialchars($tugas['tanggal_deadline'] ?? '') ?>">

        <label>Prioritas</label>
        <select name="prioritas">
            <option value="Rendah" <?= $tugas['prioritas'] == 'Rendah' ? 'selected' : '' ?>>Rendah</option>
            <option value="Sedang" <?= $tugas['prioritas'] == 'Sedang' ? 'selected' : '' ?>>Sedang</option>
            <option value="Tinggi" <?= $tugas['prioritas'] == 'Tinggi' ? 'selected' : '' ?>>Tinggi</option>
        </select>

        <label>Status</label>
        <select name="status">
            <option value="Belum Dikerjakan" <?= $tugas['status'] == 'Belum Dikerjakan' ? 'selected' : '' ?>>Belum Dikerjakan</option>
            <option value="Sedang Dikerjakan" <?= $tugas['status'] == 'Sedang Dikerjakan' ? 'selected' : '' ?>>Sedang Dikerjakan</option>
            <option value="Selesai" <?= $tugas['status'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
        </select>

        <button type="submit">Simpan Perubahan</button>
        <a href="index.php">Kembali</a>

    </form>
</div>

</body>
</html>
