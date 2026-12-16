<?php

require_once __DIR__ . '/Tugas.php';

interface TugasInterface
{
    public function tambahTugas(Tugas $tugas);

    public function tampilkanTugas($user_id);

    public function editTugas($id, $user_id, Tugas $tugas);

    public function hapusTugas($id, $user_id);
}
