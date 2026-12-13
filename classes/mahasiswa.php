
<?php

require_once __DIR__ . '/Pengguna.php';

class Mahasiswa extends Pengguna
{
    private $nim;

    public function __construct($id, $nama, $email, $password, $nim)
    {
        parent::__construct($id, $nama, $email, $password);

        $this->nim = $nim;
    }

    public function tampilkanInformasi()
    {
        return [
            'ID' => $this->id,
            'Nama' => $this->nama,
            'NIM' => $this->nim,
            'Email' => $this->email
        ];
    }

    public function getNim()
    {
        return $this->nim;
    }

    public function setNim($nim)
    {
        $this->nim = $nim;
    }
}
