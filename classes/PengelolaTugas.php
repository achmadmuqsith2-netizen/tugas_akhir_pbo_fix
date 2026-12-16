<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Tugas.php';
require_once __DIR__ . '/TugasIndividu.php';
require_once __DIR__ . '/TugasKelompok.php';
require_once __DIR__ . '/TugasInterface.php';

class PengelolaTugas implements TugasInterface
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Mengambil koneksi database
    public function getConnection()
    {
        return $this->conn;
    }

    // Menambahkan tugas
    public function tambahTugas(Tugas $tugas)
    {
        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO tugas
                (user_id, judul, deskripsi, tanggal_deadline, prioritas, status)
                VALUES
                (:user_id, :judul, :deskripsi, :tanggal_deadline, :prioritas, :status)"
            );

            $stmt->execute([
                ':user_id' => $tugas->getUserId(),
                ':judul' => $tugas->getJudul(),
                ':deskripsi' => $tugas->getDeskripsi(),
                ':tanggal_deadline' => $tugas->getTanggalDeadline(),
                ':prioritas' => $tugas->getPrioritas(),
                ':status' => $tugas->getStatus()
            ]);

            return true;
        } catch (PDOException $e) {
            throw new Exception("Gagal menambahkan tugas.");
        }
    }

    // Menampilkan seluruh tugas pengguna
    public function tampilkanTugas($user_id)
    {
        try {
            $stmt = $this->conn->prepare(
                "SELECT * FROM tugas WHERE user_id = :user_id ORDER BY id DESC"
            );

            $stmt->execute([
                ':user_id' => $user_id
            ]);

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Gagal mengambil data tugas.");
        }
    }

    // Mengedit tugas
    public function editTugas($id, $user_id, Tugas $tugas)
    {
        try {
            $stmt = $this->conn->prepare(
                "UPDATE tugas
                 SET judul = :judul,
                     deskripsi = :deskripsi,
                     tanggal_deadline = :tanggal_deadline,
                     prioritas = :prioritas,
                     status = :status
                 WHERE id = :id AND user_id = :user_id"
            );

            $stmt->execute([
                ':judul' => $tugas->getJudul(),
                ':deskripsi' => $tugas->getDeskripsi(),
                ':tanggal_deadline' => $tugas->getTanggalDeadline(),
                ':prioritas' => $tugas->getPrioritas(),
                ':status' => $tugas->getStatus(),
                ':id' => $id,
                ':user_id' => $user_id
            ]);

            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            throw new Exception("Gagal mengedit tugas.");
        }
    }

    // Menghapus tugas
    public function hapusTugas($id, $user_id)
    {
        try {
            $stmt = $this->conn->prepare(
                "DELETE FROM tugas
                 WHERE id = :id AND user_id = :user_id"
            );

            $stmt->execute([
                ':id' => $id,
                ':user_id' => $user_id
            ]);

            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            throw new Exception("Gagal menghapus tugas.");
        }
    }
}
