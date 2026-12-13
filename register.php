
<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$pesan = $_GET['pesan'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi Mahasiswa - Taskify</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="register-container">
    <div class="register-card">

        <h1>Taskify</h1>
        <h2>Registrasi Mahasiswa</h2>

        <p>Buat akun untuk mulai mengelola tugas kuliahmu.</p>

        <?php if ($pesan): ?>
            <div class="pesan-error">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <form action="proses_register.php" method="POST">

            <!-- Nama Lengkap -->
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    placeholder="Masukkan nama lengkap"
                    maxlength="100"
                    required
                >
            </div>

            <!-- NIM -->
            <div class="form-group">
                <label for="nim">NIM</label>

                <input
                    type="text"
                    id="nim"
                    name="nim"
                    placeholder="Masukkan NIM"
                    maxlength="20"
                    required
                >
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    maxlength="100"
                    required
                >
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    minlength="8"
                    required
                >
            </div>

            <!-- Konfirmasi Password -->
            <div class="form-group">
                <label for="konfirmasi_password">Konfirmasi Password</label>

                <input
                    type="password"
                    id="konfirmasi_password"
                    name="konfirmasi_password"
                    placeholder="Masukkan ulang password"
                    minlength="8"
                    required
                >
            </div>

            <button type="submit" class="btn-register">
                Daftar Sekarang
            </button>

        </form>

        <p class="login-link">
            Sudah punya akun?
            <a href="login.php">Login di sini</a>
        </p>

    </div>
</div>

</body>
</html>
