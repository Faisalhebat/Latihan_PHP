<?php

class Manusia{
    public $nama;
    public $jenisKelamin;
    public $umur; 

    public function __construct($nama, $jenisKelamin, $umur){
        $this->nama = $nama;
        $this->jenisKelamin = $jenisKelamin;
        $this->umur = $umur;
    }

    public function makan(){
        return "$this->nama Sedang makan ";
    }
}

class Siswa extends Manusia{
        public $namaSekolah;

    
    public function __construct($nama, $jenisKelamin, $umur, $namaSekolah)
    {
        parent::__construct($nama, $jenisKelamin, $umur);
        $this->namaSekolah = $namaSekolah;  
    }

    public function belajar()
    {
        return "$this->nama jenis kelamin $this->jenisKelamin umur $this->umur sedang belajar di $this->namaSekolah";
    }

    public function makan(){
        return parent::makan() . "di kantin sekolah";
    }
}
    
$pakDono = new Manusia ("Moser", "Boti", 11);
echo $pakDono->makan();
echo "<br>";

$tono = new Siswa ("Tono", "Laki-laki", 7, "SD Cerdas Bangsa");
echo $tono->makan();
echo "<br>";

echo $tono->belajar();

?>