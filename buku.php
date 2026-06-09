<?php

class buku 
{
    public $judul;
    public $penulis;

    public function tampilkanDetail(){
        return "buku" . $this->judul . "ditulis oleh" . $this->penulis;
    }
}

$judul = new buku();
$judul->judul = " Laskar Pelangi ";
$judul->penulis = " Andrea Hirata";

echo $judul->tampilkanDetail();

?>