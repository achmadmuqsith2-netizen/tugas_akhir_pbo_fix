
<?php

// Memulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memeriksa login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?pesan=" . urlencode("Silakan login terlebih dahulu."));
    exit;
}

// Membuat token CSRF jika belum tersedia
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once 'config/database.php';

$db = new Database();
$conn = $db->getConnection();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Tugas - Taskify</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

    <h1>Tambah Tugas</h1>

    <form action="proses_tambah.php" method="POST">

        <!-- Token CSRF -->
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
        >

        <label>Judul Tugas</label>
        <input type="text" name="judul" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi"></textarea>

        <label>Tanggal Deadline</label>
        <input type="date" name="tanggal_deadline">

        <label>Prioritas</label>

        <select name="prioritas" required>
            <option value="Rendah">Rendah</option>
            <option value="Sedang" selected>Sedang</option>
            <option value="Tinggi">Tinggi</option>
        </select>

        <button type="submit">Simpan Tugas</button>

        <a href="index.php">Kembali</a>

    </form>

</div>

</body>
</html>
