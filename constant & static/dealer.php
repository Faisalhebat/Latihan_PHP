<?php

class Kendaraan {
    public $model;
    public const DEALER = "Indo Jaya Motor";
    public static $stokUnit = 0;
    protected static $kategori = "Unit reguler";

    public function __construct($model)
    {
        $this->model = $model;
        self::$stokUnit++;
    }

    public static function cekUnit($objekKendaraan){
        return "Unit: " . $objekKendaraan->model . "<br>". "Dealer " . self::DEALER ."<br>". "Status " . static::$kategori . "<br>";
    }

    public static function totalStok(){
        return "Total stok di dealer: " . static::$stokUnit . " unit";
    }
}

class MobilMewah extends Kendaraan{

    protected static $kategori = "UNIT PREMIUM LIFESTYLE";

    public static function cekUnit($objekKendaraan){
        return parent::cekUnit($objekKendaraan) . "Garansi mobil 15 tahun";
    }
}

echo Kendaraan::totalStok() . "<br>";

$avanza = new Kendaraan("Avanza");
$brio = new Kendaraan("Brio");
$Ferrari = new MobilMewah("Ferrari");

echo MobilMewah::cekUnit($Ferrari) . "<br>";
echo Kendaraan::totalStok();
?>