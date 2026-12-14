<?php

// Memulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Mencegah halaman tersimpan di cache browser
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Memeriksa apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?pesan=" . urlencode("Silakan login terlebih dahulu."));
    exit;
}

// Membuat token CSRF jika belum tersedia
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Mengambil ID pengguna yang sedang login
$userId = $_SESSION['user_id'];

// Menghubungkan database
require_once 'config/database.php';

$db = new Database();
$conn = $db->getConnection();

// Mengambil tugas milik pengguna yang sedang login
$stmt = $conn->prepare(
    "SELECT * FROM tugas
     WHERE user_id = :user_id
     ORDER BY id DESC"
);

$stmt->execute([
    ':user_id' => $userId
]);

$tugas = $stmt->fetchAll();

// Menghitung jumlah tugas
$total = count($tugas);

// Menghitung tugas selesai
$stmtSelesai = $conn->prepare(
    "SELECT COUNT(*) FROM tugas
     WHERE user_id = :user_id
     AND status = 'Selesai'"
);

$stmtSelesai->execute([
    ':user_id' => $userId
]);

$selesai = $stmtSelesai->fetchColumn();

// Menghitung tugas belum dikerjakan
$stmtBelum = $conn->prepare(
    "SELECT COUNT(*) FROM tugas
     WHERE user_id = :user_id
     AND status = 'Belum Dikerjakan'"
);

$stmtBelum->execute([
    ':user_id' => $userId
]);

$belum = $stmtBelum->fetchColumn();

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Taskify - Dashboard</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="container">

    <header>

        <h1>Taskify</h1>

        <p>Ayo Kelola Tugasmu Dengan Lebih Mudah.</p>

        <div class="user-info">

            <span>
                Selamat datang,
                <strong>
                    <?= htmlspecialchars($_SESSION['nama'] ?? 'Mahasiswa') ?>
                </strong>
            </span>

            <div>

                <a href="profil.php" class="btn">
                    Profil Saya
                </a>

                <!-- Form Logout dengan CSRF Token -->
                <form action="logout.php" method="POST" style="display:inline;">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
                    >

                    <button type="submit" class="btn-logout">
                        Logout
                    </button>

                </form>

            </div>

        </div>

    </header>

    <!-- Ringkasan Dashboard -->
    <section class="dashboard">

        <div class="card">
            <h3>Total Tugas</h3>
            <h2><?= $total ?></h2>
        </div>

        <div class="card">
            <h3>Belum Dikerjakan</h3>
            <h2><?= $belum ?></h2>
        </div>

        <div class="card">
            <h3>Tugas Selesai</h3>
            <h2><?= $selesai ?></h2>
        </div>

    </section>

    <!-- Daftar Tugas -->
    <div class="task-header">

        <h2>Daftar Tugas</h2>

        <a href="tambah.php" class="btn">
            + Tambah Tugas
        </a>

    </div>

    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Deadline</th>
                <th>Prioritas</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php if (count($tugas) > 0): ?>

            <?php $no = 1; ?>

            <?php foreach ($tugas as $row): ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td>
                        <?= htmlspecialchars($row['judul']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['deskripsi'] ?? '') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['tanggal_deadline'] ?? '-') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['prioritas']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['status']) ?>
                    </td>

                    <td>

                        <a href="edit.php?id=<?= (int)$row['id'] ?>">
                            Edit
                        </a>

                        |

                        <form action="hapus.php"
                              method="POST"
                              style="display:inline;">

                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int)$row['id'] ?>"
                            >

                            <!-- Token CSRF -->
                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
                            >

                            <button
                                type="submit"
                                onclick="return confirm('Yakin ingin menghapus tugas ini?')"
                            >
                                Hapus
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="7">Belum ada tugas.</td>
            </tr>

        <?php endif; ?>

        </tbody>

    </table>

</div>

</body>
</html>