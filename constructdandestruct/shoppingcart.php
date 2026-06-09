<?php

class beli {
    public $jumlah;

    public function __construct($jumlah)
    {
      $this->jumlah = $jumlah; 
      echo "Keranjang belanja siap digunakan. <br>";
    }

    public function keranjang(){
        return "Total belanjaang " . $this->jumlah . " Berhasil di masukan semua ke dalam keranjang <br>";
    }

    public function __destruct()
    {
        echo "Keranjang telah dibersihkan.";
    }
}

$data = new beli("40");

echo $data->keranjang();
?>