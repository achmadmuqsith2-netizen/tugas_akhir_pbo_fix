<?php

abstract class Tugas
{
    protected $id;
    protected $user_id;
    protected $judul;
    protected $deskripsi;
    protected $tanggal_deadline;
    protected $prioritas;
    protected $status;

    public function __construct(
        $id,
        $user_id,
        $judul,
        $deskripsi,
        $tanggal_deadline,
        $prioritas,
        $status
    ) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->judul = $judul;
        $this->deskripsi = $deskripsi;
        $this->tanggal_deadline = $tanggal_deadline;
        $this->prioritas = $prioritas;
        $this->status = $status;
    }

    abstract public function getJenisTugas();

    public function getId()
    {
        return $this->id;
    }

    public function getUserId()
    {
        return $this->user_id;
    }

    public function getJudul()
    {
        return $this->judul;
    }

    public function getDeskripsi()
    {
        return $this->deskripsi;
    }

    public function getTanggalDeadline()
    {
        return $this->tanggal_deadline;
    }

    public function getPrioritas()
    {
        return $this->prioritas;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function setJudul($judul)
    {
        $this->judul = $judul;
    }

    public function setDeskripsi($deskripsi)
    {
        $this->deskripsi = $deskripsi;
    }

    public function setTanggalDeadline($tanggal_deadline)
    {
        $this->tanggal_deadline = $tanggal_deadline;
    }

    public function setPrioritas($prioritas)
    {
        $this->prioritas = $prioritas;
    }

    public function setStatus($status)
    {
        $this->status = $status;
    }
}
