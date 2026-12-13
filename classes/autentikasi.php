
<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Mahasiswa.php';

class Autentikasi
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Registrasi mahasiswa
    public function registrasi($nama, $nim, $email, $password)
    {
        try {
            // Validasi data
            if (
                empty($nama) ||
                empty($nim) ||
                empty($email) ||
                empty($password)
            ) {
                throw new Exception("Semua data wajib diisi.");
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Format email tidak valid.");
            }

            if (strlen($password) < 8) {
                throw new Exception("Password minimal 8 karakter.");
            }

            // Memeriksa email
            $cekEmail = $this->conn->prepare(
                "SELECT id FROM users WHERE email = :email"
            );

            $cekEmail->execute([
                ':email' => $email
            ]);

            if ($cekEmail->fetch()) {
                throw new Exception("Email sudah terdaftar.");
            }

            // Memeriksa NIM
            $cekNim = $this->conn->prepare(
                "SELECT id FROM users WHERE nim = :nim"
            );

            $cekNim->execute([
                ':nim' => $nim
            ]);

            if ($cekNim->fetch()) {
                throw new Exception("NIM sudah terdaftar.");
            }

            // Mengenkripsi password
            $hashPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Menyimpan data mahasiswa
            $stmt = $this->conn->prepare(
                "INSERT INTO users (nama, nim, email, password)
                 VALUES (:nama, :nim, :email, :password)"
            );

            $stmt->execute([
                ':nama' => $nama,
                ':nim' => $nim,
                ':email' => $email,
                ':password' => $hashPassword
            ]);

            return true;

        } catch (PDOException $e) {
            throw new Exception("Registrasi gagal. Periksa kembali data Anda.");
        }
    }

    // Login mahasiswa
    public function login($email, $password)
    {
        try {
            $stmt = $this->conn->prepare(
                "SELECT * FROM users WHERE email = :email"
            );

            $stmt->execute([
                ':email' => $email
            ]);

            $data = $stmt->fetch();

            if (
                !$data ||
                !password_verify($password, $data['password'])
            ) {
                throw new Exception("Email atau password salah.");
            }

            session_regenerate_id(true);

            $_SESSION['user_id'] = $data['id'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['nim'] = $data['nim'];
            $_SESSION['email'] = $data['email'];

            return true;

        } catch (PDOException $e) {
            throw new Exception("Terjadi kesalahan saat login.");
        }
    }

    // Logout mahasiswa
    public function logout()
    {
        $_SESSION = [];

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    // Mengambil profil mahasiswa
    public function getProfil($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, nim, email
             FROM users
             WHERE id = :id"
        );

        $stmt->execute([
            ':id' => $id
        ]);

        $data = $stmt->fetch();

        if (!$data) {
            throw new Exception("Data mahasiswa tidak ditemukan.");
        }

        return new Mahasiswa(
            $data['id'],
            $data['nama'],
            $data['email'],
            '',
            $data['nim']
        );
    }

    // Mengubah profil mahasiswa
    public function updateProfil($id, $nama, $email)
    {
        try {
            if (empty($nama) || empty($email)) {
                throw new Exception("Nama dan email wajib diisi.");
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Format email tidak valid.");
            }

            // Memeriksa apakah email digunakan pengguna lain
            $cekEmail = $this->conn->prepare(
                "SELECT id FROM users
                 WHERE email = :email AND id != :id"
            );

            $cekEmail->execute([
                ':email' => $email,
                ':id' => $id
            ]);

            if ($cekEmail->fetch()) {
                throw new Exception("Email sudah digunakan pengguna lain.");
            }

            $stmt = $this->conn->prepare(
                "UPDATE users
                 SET nama = :nama, email = :email
                 WHERE id = :id"
            );

            $stmt->execute([
                ':nama' => $nama,
                ':email' => $email,
                ':id' => $id
            ]);

            $_SESSION['nama'] = $nama;
            $_SESSION['email'] = $email;

            return true;

        } catch (PDOException $e) {
            throw new Exception("Gagal memperbarui profil.");
        }
    }

    // Mengubah password mahasiswa
    public function gantiPassword($id, $passwordLama, $passwordBaru, $konfirmasiPassword)
    {
        try {

            // Memeriksa kelengkapan data
            if (
                empty($passwordLama) ||
                empty($passwordBaru) ||
                empty($konfirmasiPassword)
            ) {
                throw new Exception("Semua kolom password wajib diisi.");
            }

            // Memeriksa panjang password baru
            if (strlen($passwordBaru) < 8) {
                throw new Exception("Password baru minimal 8 karakter.");
            }

            // Memeriksa konfirmasi password
            if ($passwordBaru !== $konfirmasiPassword) {
                throw new Exception("Konfirmasi password tidak cocok.");
            }

            // Mengambil password dari database
            $stmt = $this->conn->prepare(
                "SELECT password FROM users WHERE id = :id"
            );

            $stmt->execute([
                ':id' => $id
            ]);

            $data = $stmt->fetch();

            if (!$data) {
                throw new Exception("Data mahasiswa tidak ditemukan.");
            }

            // Memeriksa password lama
            if (!password_verify($passwordLama, $data['password'])) {
                throw new Exception("Password lama tidak sesuai.");
            }

            // Mengenkripsi password baru
            $hashPassword = password_hash(
                $passwordBaru,
                PASSWORD_DEFAULT
            );

            // Memperbarui password di database
            $update = $this->conn->prepare(
                "UPDATE users
                 SET password = :password
                 WHERE id = :id"
            );

            $update->execute([
                ':password' => $hashPassword,
                ':id' => $id
            ]);

            return true;

        } catch (PDOException $e) {
            throw new Exception("Gagal mengubah password.");
        }
    }
}
