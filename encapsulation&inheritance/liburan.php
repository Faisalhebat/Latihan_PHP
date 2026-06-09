<?php

class PaketLiburan
{
    protected $tujuan;
    protected $hargaDasar;

    public function __construct($tujuan, $hargaDasar)
    {
        $this->tujuan = $tujuan;
        $this->hargaDasar = $hargaDasar;
    }

    public function getTujuan()
    {
        return ucwords($this->tujuan);
    }
}

class PaketAlam extends PaketLiburan        
{
    private $biayaAsuransi;

    public $errorBiaya = false;
    public function setAsuransi($biaya)
    {
        if ($biaya > 0 && $biaya < 500000) {
            $this->biayaAsuransi = $biaya;
            $this->errorBiaya = false;
        } else {
            $this->errorBiaya = "Biaya asuransi tidak valid!";
        }
    }

    public function hitungTotal(){
        return $this->hargaDasar +  $this->biayaAsuransi;
    }

   public function tampilData()
    {
        return
            " Nama destinasi: " . $this->getTujuan() . "<br>" .
              "Harga dasar: " . $this->hargaDasar . "<br>" .
              "Asuransi: " . $this->biayaAsuransi . "<br>" .
              "Total: " . $this->hitungTotal();
    }
}

class PaketMewah extends PaketLiburan
{
    private $levelMewah;

    public $errorFasil = false;
    public function setLevel($levelMewah)
    {
        if ($levelMewah == 1 || $levelMewah == 2 || $levelMewah == 3) {
            $this->levelMewah = $levelMewah;
            $this->errorFasil = false;
        } else {
            $this->errorFasil = "Level mewah hanya tersedia 1-3";
        }
    }

    public function getFasilitas()
    {
        if ($this->levelMewah == 1) {
            return "Silver Lounge";
        } elseif ($this->levelMewah == 2) {
            return "Gold Strike";
        } elseif ($this->levelMewah == 3) {
            return "Diamond Private Butler";
        }
    }

   public function tampilData()
    {
        return
            " Nama destinasi: " . $this->getTujuan() . "<br>" .
             "Level: " . $this->levelMewah . "<br>" .
              "Harga dasar: " . $this->hargaDasar . "<br>" .
                "Fasilitas: " . $this->getFasilitas();
    }
}

echo "<h3>PAKET ALAM</h3>";
$PaketAlam = new PaketAlam("pegunungan mancung", 200000);
$PaketAlam->setAsuransi(15000);

if ($PaketAlam->errorBiaya != false){
    echo $PaketAlam->errorBiaya;
}else{
    echo $PaketAlam->tampilData();
}

echo "<br>";
echo "<br>";

echo "<h3>PAKET MEWAH</h3>";
$PaketMewah = new PaketMewah("Sambel", 10000);
$PaketMewah->setLevel(2);

if($PaketMewah->errorFasil != false){
    echo $PaketMewah->errorFasil;
}else{
    echo $PaketMewah->tampilData();
}

?>