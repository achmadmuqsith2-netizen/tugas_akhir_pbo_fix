<?php

require_once __DIR__ . '/Tugas.php';

class TugasIndividu extends Tugas
{
    public function getJenisTugas()
    {
        return "Tugas Individu";
    }
}
