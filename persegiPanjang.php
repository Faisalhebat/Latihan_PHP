<?php

class Menghitung
{
    public $panjang;
    public $lebar;

    public function hitungLuas(){
        return "hasil panjang dikali lebar adalah " . $this->panjang  * $this->lebar ;
    }
}

$kotak = new Menghitung();
$kotak->panjang = 10;
$kotak->lebar = 5;

echo $kotak->hitungLuas();

?>