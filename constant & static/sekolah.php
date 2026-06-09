<?php

class Siswa{
    public $nama;
    public const SEKOLAH = "SMK Wikrama BOGOR";
    public static $totalSiswa = 0;
    protected static $label = "SISWA UMUM";

    public function __construct($nama)
    {
        $this->nama = $nama ;
        self::$totalSiswa++;
    }

    public static function perkenalan($objeksiswa){
        return "Halo, nama saya" . $objeksiswa->nama . "<br>". "dari " . self::SEKOLAH ."<br>". "Kategori: " . self::$label;
    }

    public static function tampilkanTotal(){
        return "Total siswa saat ini " . static::$totalSiswa ;
    }
}

class SiswaBerprestasi extends Siswa {
    protected static $label = "SISWA BERPRESTASI";

    public static function perkenalan($objeksiswa)
    {
        return parent::perkenalan($objeksiswa) . " Juara Web Design" ;
    } 
}

echo Siswa::tampilkanTotal();
echo "<br>";

$andi = new Siswa ("Andi");
$budi = new Siswa ("Budi");
$putri = new SiswaBerprestasi("Putri");

echo SiswaBerprestasi::perkenalan($putri);
echo "<br>";
echo Siswa::tampilkanTotal();


?>