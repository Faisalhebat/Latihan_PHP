<?php

class Siswa {
    public $nama;
    public $sekolah = "SMK Wikrama BOGOR";

    public function __construct($nama)
    {
        $this->nama = $nama;
    }

    public function perkenalan(){
        return "halo, nama saya $this->nama dari sekolah $this->sekolah.";
    }
}

class SiswaBerprestasi extends Siswa{
    public $prestasi;

    public function setPrestasi(){
        $this->prestasi = $prestasi;
    }

    public function perkenalan()
    {
        
    }
}

?>