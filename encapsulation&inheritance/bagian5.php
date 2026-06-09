<?php

class Manusia{
    public $nama;

    public function __construct($nama)
    {
        $this->nama = $nama;
    }

    public function tampilkanPeran(){
        return "$this->nama adalah seorang ";
    }
}

class Anak extends Manusia {
    
public function tampilkanPeran(){
    return "$this->nama adalah seorang Anak yang berbakti dirumah";
}
}

class Siswa extends Manusia {

public function tampilkanPeran(){
    return "$this->nama adalah seorang Siswa yang rajin sekolah";
}
}

$tonoRumah = new Anak("Tono");
$tonoSekolah = new Siswa("Tini");

echo $tonoRumah->tampilkanPeran();
echo "<br>";
echo $tonoSekolah->tampilkanPeran();

// $tonoRumah = new Anak();
// $tonoRumah->nama = "Boti";
// echo $tonoRumah->tampilkanPeran() . "<br>";

// $tonosekolah = new Siswa();
// $tonosekolah->nama = "Suki";
// echo $tonosekolah->tampilkanPeran();

?>