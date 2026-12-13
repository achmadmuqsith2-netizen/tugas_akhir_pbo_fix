
<?php

abstract class Pengguna
{
    protected $id;
    protected $nama;
    protected $email;
    protected $password;

    public function __construct($id, $nama, $email, $password)
    {
        $this->id = $id;
        $this->nama = $nama;
        $this->email = $email;
        $this->password = $password;
    }

    abstract public function tampilkanInformasi();

    public function getId()
    {
        return $this->id;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setNama($nama)
    {
        $this->nama = $nama;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }
}
