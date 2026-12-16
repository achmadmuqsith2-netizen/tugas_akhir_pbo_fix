<?php

require_once __DIR__ . '/../config/database.php';

// Interface untuk repository
interface TugasRepositoryInterface
{
    public function ambilTugas($user_id);
}

// Class untuk mengelola pengambilan data
class TugasRepository implements TugasRepositoryInterface
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function ambilTugas($user_id)
    {
        try {
            $stmt = $this->conn->prepare(
                "SELECT * FROM tugas WHERE user_id = :user_id"
            );

            $stmt->execute([':user_id' => $user_id]);

            return $stmt->fetchAll();

        } catch (PDOException $e) {
            throw new Exception("Gagal mengambil data laporan.");
        }
    }
}

// Class untuk membuat laporan tugas
class LaporanTugas
{
    private $repository;

    public function __construct(TugasRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function buatLaporan($user_id)
    {
        $tugas = $this->repository->ambilTugas($user_id);

        $laporan = [
            'total' => count($tugas),
            'selesai' => 0,
            'belum' => 0,
            'proses' => 0
        ];

        foreach ($tugas as $item) {
            if ($item['status'] === 'Selesai') {
                $laporan['selesai']++;
            } elseif ($item['status'] === 'Belum Dikerjakan') {
                $laporan['belum']++;
            } elseif ($item['status'] === 'Sedang Dikerjakan') {
                $laporan['proses']++;
            }
        }

        return $laporan;
    }
}

?>