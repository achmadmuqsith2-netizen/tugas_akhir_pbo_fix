<?php

require_once __DIR__ . '/../config/database.php';

class PencarianTugas
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function cariTugas($user_id, $kata_kunci = '')
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM tugas
             WHERE user_id = :user_id
             AND judul LIKE :kata_kunci
             ORDER BY id DESC"
        );

        $stmt->execute([
            ':user_id' => $user_id,
            ':kata_kunci' => '%' . $kata_kunci . '%'
        ]);

        return $stmt->fetchAll();
    }

    public function filterTugas($user_id, $status = '', $prioritas = '')
    {
        $sql = "SELECT * FROM tugas WHERE user_id = :user_id";

        $parameter = [
            ':user_id' => $user_id
        ];

        if ($status !== '') {
            $sql .= " AND status = :status";
            $parameter[':status'] = $status;
        }

        if ($prioritas !== '') {
            $sql .= " AND prioritas = :prioritas";
            $parameter[':prioritas'] = $prioritas;
        }

        $sql .= " ORDER BY id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($parameter);

        return $stmt->fetchAll();
    }
}