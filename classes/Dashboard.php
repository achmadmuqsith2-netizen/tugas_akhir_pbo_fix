
<?php

require_once __DIR__ . '/PengelolaTugas.php';

class Dashboard
{
    private $repository;

    public function __construct(PengelolaTugas $repository)
    {
        $this->repository = $repository;
    }

    // Mengambil ringkasan tugas pengguna
    public function getRingkasan($user_id)
    {
        $tugas = $this->repository->tampilkanTugas($user_id);

        $ringkasan = [
            'total' => count($tugas),
            'selesai' => 0,
            'belum' => 0,
            'proses' => 0
        ];

        foreach ($tugas as $item) {
            if ($item['status'] === 'Selesai') {
                $ringkasan['selesai']++;
            } elseif ($item['status'] === 'Belum Dikerjakan') {
                $ringkasan['belum']++;
            } elseif ($item['status'] === 'Sedang Dikerjakan') {
                $ringkasan['proses']++;
            }
        }

        return $ringkasan;
    }

    // Menghitung persentase penyelesaian tugas
    public function getPersentase($user_id)
    {
        $data = $this->getRingkasan($user_id);

        if ($data['total'] === 0) {
            return 0;
        }

        return round(($data['selesai'] / $data['total']) * 100);
    }
}
