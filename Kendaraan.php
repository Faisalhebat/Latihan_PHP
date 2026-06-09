<?php

class Mobil 
{
    public $merk;
    public $status = "Berhenti";

    public function jalankanMobil()
    {
        return "Mobil " . $this->merk . " sedang " . $this->status ;
    }

}

$mobilSaya = new Mobil();
$mobilSaya->merk = "Toyota";
$mobilSaya->status = "Berjalan";

echo $mobilSaya->jalankanMobil();

?>