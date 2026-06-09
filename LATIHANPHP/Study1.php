<?php

class Hotel
{
    public $namaCustomer;
    public $tipeFasilitas;
    protected $hargaKamar;
    protected static $tambahanKasur;
    public const NAMAHOTEL = "BURJ KHALIFA";

    public function __construct($namaCustomer, $tambahanKasur, $tipeFasilitas)
    {
        $this->namaCustomer = $namaCustomer;
        static::$tambahanKasur = $tambahanKasur;
        $this->tipeFasilitas = $tipeFasilitas;
    }

    public function getNamaCustomer()
    {
        return ucwords($this->namaCustomer);
    }

    public $errorharga = false;
    public function setHarga($harga)
    {
        if ($harga > 5000000 && $harga <= 10000000) {
            $this->hargaKamar = $harga;
            $this->errorharga = false;
        } else {
            $this->errorharga = "Kamar Vvip/Vip dimulai dari harga 5 juta.";
        }
    }

    public function hitungHarga()
    {
        return $this->hargaKamar + static::$tambahanKasur;
    }
}

class Vvip extends Hotel
{
    private $pelayan;

    public function __construct($namaCustomer, $hargaKamar, $tipeFasilitas, $pelayan)
    {
        parent::__construct($namaCustomer, $hargaKamar, $tipeFasilitas);
        $this->pelayan = $pelayan;
    }

    public function tampilKeterangan()
    {
        return
            "Nama Hotel: " . self::NAMAHOTEL . "<br>" .
            "Nama Customer: " . $this->namaCustomer  . "<br>" .
            "Tipe Kamar: " . $this->tipeFasilitas . "<br>" .
            "Pelayan: " . $this->pelayan . "<br>" .
            "Harga kamar: " . $this->hargaKamar . "<br>" .
            "Harga kasur tambahan: " . static::$tambahanKasur . "<br>".
            "Harga kamar + kasur tambahan: " . $this->hitungHarga();
    }
}

class Vip extends Hotel {

    public function tampilKeterangan()
    {
        return
            "Nama Hotel: " . self::NAMAHOTEL . "<br>" .
            "Nama Customer: " . $this->namaCustomer  . "<br>" .
            "Tipe Kamar: " . $this->tipeFasilitas . "<br>" .
            "Harga kamar: " . $this->hargaKamar . "<br>" .
            "Harga kamar + kasur tambahan: " . $this->hitungHarga();
    }
}

class Jelata {
    public const NAMAHOTEL = "Misqueen Hotel";
    protected static $jenisSerangga;

    public function __construct($jenisSerangga)
    {
        static::$jenisSerangga = $jenisSerangga ;
    }

    public function tampilKeterangan(){
        return 
            "Nama Hotel: " . self::NAMAHOTEL . "<br>" .
            "Serangga: " . static::$jenisSerangga . "<br>";    
    }
}

class Dell extends Jelata {
    public function dell(){
        return parent::tampilKeterangan() . "Kamar lumayan bagus, ada kipas dan kulkas.";
    }
}

class Butut extends Jelata {
    public function butut(){
        return parent::tampilKeterangan() . "Kamar hama isinya serangga tidak layak huni.";
    }
}

echo "<h3>Paket Vvip</h3>";
$Vvip = new Vvip("Sari", 5000, "Vvip", "Susi");
$Vvip->setHarga(9000000);

if ($Vvip->errorharga != false){
    echo $Vvip->errorharga;
}else{
    echo $Vvip->tampilKeterangan() . "<br>";
}

echo "<br>";

echo "<h3>Paket Vip</h3>";
$Vvip = new Vip("Sari", 5000, "Vvip", "Susi");
$Vvip->setHarga(9000000);

if ($Vvip->errorharga != false){
    echo $Vvip->errorharga;
}else{
    echo $Vvip->tampilKeterangan();
}

echo "<h3>Paket Dell</h3>";
$jelek1 = new Dell ("Kecoa");
echo $jelek1->dell() . "<br>";;

echo "<br>";

echo "<h3>Paket Butut</h3>";
$jelek2 = new Butut ("Lebah");
echo $jelek2->butut();