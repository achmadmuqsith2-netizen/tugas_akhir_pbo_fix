
<?php

// Memulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'classes/Autentikasi.php';

// Memeriksa session login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?pesan=" . urlencode("Silakan login terlebih dahulu."));
    exit;
}

// Membuat CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Membuat objek autentikasi
$auth = new Autentikasi();

$pesan = '';
$jenisPesan = '';

// Memproses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        // Memeriksa CSRF Token
        $token = $_POST['csrf_token'] ?? '';

        if (
            empty($_SESSION['csrf_token']) ||
            empty($token) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            throw new Exception("Permintaan tidak valid. Token keamanan tidak sesuai.");
        }

        // Memproses perubahan profil
        if (isset($_POST['aksi']) && $_POST['aksi'] === 'profil') {

            $nama = trim($_POST['nama'] ?? '');
            $email = trim($_POST['email'] ?? '');

            $auth->updateProfil(
                $_SESSION['user_id'],
                $nama,
                $email
            );

            $pesan = "Profil berhasil diperbarui.";
            $jenisPesan = "success";
        }

        // Memproses perubahan password
        elseif (isset($_POST['aksi']) && $_POST['aksi'] === 'password') {

            $passwordLama = $_POST['password_lama'] ?? '';
            $passwordBaru = $_POST['password_baru'] ?? '';
            $konfirmasiPassword = $_POST['konfirmasi_password'] ?? '';

            $auth->gantiPassword(
                $_SESSION['user_id'],
                $passwordLama,
                $passwordBaru,
                $konfirmasiPassword
            );

            $pesan = "Password berhasil diubah.";
            $jenisPesan = "success";
        } else {
            throw new Exception("Aksi tidak valid.");
        }

    } catch (Exception $e) {

        $pesan = $e->getMessage();
        $jenisPesan = "error";
    }
}

// Mengambil data profil mahasiswa
try {
    $mahasiswa = $auth->getProfil($_SESSION['user_id']);
    $data = $mahasiswa->tampilkanInformasi();

} catch (Exception $e) {
    die("Gagal mengambil profil: " . htmlspecialchars($e->getMessage()));
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Mahasiswa - Taskify</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="profile-container">

    <div class="profile-card">

        <h1>Taskify</h1>

        <h2>Profil Mahasiswa</h2>

        <p>Kelola informasi akun mahasiswa kamu.</p>

        <?php if ($pesan): ?>
            <div class="pesan-<?= htmlspecialchars($jenisPesan) ?>">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>


        <!-- FORM EDIT PROFIL -->

        <h3>Informasi Profil</h3>

        <form action="profil.php" method="POST">

            <input type="hidden" name="aksi" value="profil">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
            >

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="<?= htmlspecialchars($data['Nama']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="nim">NIM</label>

                <input
                    type="text"
                    id="nim"
                    name="nim"
                    value="<?= htmlspecialchars($data['NIM']) ?>"
                    readonly
                    tabindex="-1"
                >
            </div>

            <div class="form-group">
                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($data['Email']) ?>"
                    required
                >
            </div>

            <button type="submit" class="btn-register">
                Simpan Perubahan
            </button>

        </form>


        <hr>


        <!-- FORM GANTI PASSWORD -->

        <h3>Ganti Password</h3>

        <form action="profil.php" method="POST">

            <input type="hidden" name="aksi" value="password">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
            >

            <div class="form-group">
                <label for="password_lama">Password Lama</label>

                <input
                    type="password"
                    id="password_lama"
                    name="password_lama"
                    placeholder="Masukkan password lama"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password_baru">Password Baru</label>

                <input
                    type="password"
                    id="password_baru"
                    name="password_baru"
                    placeholder="Minimal 8 karakter"
                    minlength="8"
                    required
                >
            </div>

            <div class="form-group">
                <label for="konfirmasi_password">Konfirmasi Password Baru</label>

                <input
                    type="password"
                    id="konfirmasi_password"
                    name="konfirmasi_password"
                    placeholder="Masukkan ulang password baru"
                    minlength="8"
                    required
                >
            </div>

            <button type="submit" class="btn-register">
                Ubah Password
            </button>

        </form>


        <p class="login-link">
            <a href="index.php">Kembali ke Dashboard</a>
        </p>

    </div>

</div>

</body>
</html>
