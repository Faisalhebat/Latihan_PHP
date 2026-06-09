<?php

class Produk
{
    public $namaBarang;
    public $harga;

    public function formatHarga()
    {
        return $this->namaBarang . "Rp. " . $this->harga;
    }
}

$laptop = new Produk();
$laptop->namaBarang = "Lenovo ";
$laptop->harga = "1.000.000 ";

$mouse = new Produk();
$mouse->namaBarang = "Mouse ";
$mouse->harga = "50.000";

echo $laptop->formatHarga();
echo "<br>";
echo $mouse->formatHarga();

?>