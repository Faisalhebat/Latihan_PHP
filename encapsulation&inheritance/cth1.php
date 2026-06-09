<?php

class Siswa{
    public $nama = "oler";
    protected $nis = 1234567;
    private $nilaiujian = 50;

    public function getNilai(){
        return $this->nilaiujian;
    }
}


class SiswaBaru extends Siswa{
    public function cobaAkses(){
        return $this->getNilai();
    }
}

// $siswaPindahan = new SiswaPindahan ();
// echo $siswaPindahan->nis;
// echo $siswaPindahan->getNis();
$siswa_1 = new Siswa();
echo $siswa_1->nilaiujian;
echo $siswa_1->getNilai();
$siswaBaru = new SiswaBaru();
echo $siswaBaru->cobaAkses();
?>