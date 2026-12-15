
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
    <title>Login - Taskify</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="register-container">
    <div class="register-card">

        <h1>Taskify</h1>
        <h2>Login Mahasiswa</h2>
        <p>Silakan masuk untuk mengelola tugas kuliahmu.</p>

        <?php if ($pesan): ?>
            <div class="pesan-error">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <form action="proses_login.php" method="POST">

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="btn-register">
                Login
            </button>

        </form>

        <p class="login-link">
            Belum punya akun?
            <a href="register.php">Daftar di sini</a>
        </p>

    </div>
</div>

</body>
</html>
