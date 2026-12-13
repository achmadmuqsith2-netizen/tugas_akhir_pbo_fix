
<?php

class Database
{
    private $host = "localhost";
    private $dbname = "db_taskify";
    private $username = "root";
    private $password = "";

    private $connection;

    public function __construct()
    {
        try {
            $this->connection = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $this->connection->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

        } catch (PDOException $e) {
            throw new RuntimeException(
                "Koneksi database gagal."
            );
        }
    }

    public function getConnection()
    {
        return $this->connection;
    }
}
