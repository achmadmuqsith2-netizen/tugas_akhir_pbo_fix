<?php

require_once __DIR__ . '/../config/database.php';

class MataKuliah
{
    private $conn;
    protected $nama;
    protected $kode;
    protected $dosen;

    public function __construct($nama, $kode, $dosen = '')
    {
        $database = new Database();
        $this->conn = $database->getConnection();

        $this->nama = $nama;
        $this->kode = $kode;
        $this->dosen = $dosen;
    }

    // Menyimpan mata kuliah
    public function simpan($user_id)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO mata_kuliah
            (user_id, nama_mata_kuliah, kode_mata_kuliah, dosen)
            VALUES (?, ?, ?, ?)"
        );

        return $stmt->execute([
            $user_id,
            $this->nama,
            $this->kode,
            $this->dosen
        ]);
    }

    // Menampilkan informasi mata kuliah
    public function tampilkan()
    {
        return [
            'nama' => $this->nama,
            'kode' => $this->kode,
            'dosen' => $this->dosen
        ];
    }

    // Menampilkan daftar mata kuliah pengguna
    public function daftar($user_id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM mata_kuliah WHERE user_id = ?"
        );

        $stmt->execute([$user_id]);

        return $stmt->fetchAll();
    }

    // Menghubungkan tugas dengan mata kuliah
    public function hubungkanTugas($tugas_id, $mata_kuliah_id, $user_id)
    {
        $stmt = $this->conn->prepare(
            "UPDATE tugas
             SET mata_kuliah_id = :mata_kuliah_id
             WHERE id = :tugas_id
             AND user_id = :user_id
             AND EXISTS (
                 SELECT id FROM mata_kuliah
                 WHERE id = :mk_id AND user_id = :mk_user_id
             )"
        );

        return $stmt->execute([
            ':mata_kuliah_id' => $mata_kuliah_id,
            ':tugas_id' => $tugas_id,
            ':user_id' => $user_id,
            ':mk_id' => $mata_kuliah_id,
            ':mk_user_id' => $user_id
        ]);
    }

    // Menampilkan jadwal tugas berdasarkan deadline
    public function tampilkanJadwal($user_id)
    {
        $stmt = $this->conn->prepare(
            "SELECT tugas.*, mata_kuliah.nama_mata_kuliah
             FROM tugas
             LEFT JOIN mata_kuliah
             ON tugas.mata_kuliah_id = mata_kuliah.id
             WHERE tugas.user_id = ?
             ORDER BY tugas.tanggal_deadline ASC"
        );

        $stmt->execute([$user_id]);

        return $stmt->fetchAll();
    }
}

// Class turunan untuk menerapkan inheritance dan polymorphism
class MataKuliahWajib extends MataKuliah
{
    public function tampilkan()
    {
        $data = parent::tampilkan();
        $data['jenis'] = 'Mata Kuliah Wajib';

        return $data;
    }
}
