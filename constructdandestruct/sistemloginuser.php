<?php

class login {
    public $nama;

    public function __construct($nama)
    {
      $this->nama = $nama; 
      echo "Selamat datang $this->nama <br>";
    }

    public function info(){
        return "Anda sudah login 33x dgn nama:" . $this->nama . "<br>";
    }

    public function __destruct()
    {
        echo "Terima kasih, $this->nama Telah Logout";
    }
}

$data = new login("anggun");

echo $data->info();

?>