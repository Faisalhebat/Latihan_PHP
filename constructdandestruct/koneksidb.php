<?php

class db {
    public $bahasa;

    public function __construct($bahasa)
    {
      $this->bahasa = $bahasa; 
      echo "Koneksi database berhasil dibuat. <br>";
    }

    public function info(){
        return "Nama bahasa: " . $this->bahasa . "<br>";
    }

    public function __destruct()
    {
        echo "Koneksi database ditutup.";
    }
}

$data = new db("JS");

echo $data->info();
?>