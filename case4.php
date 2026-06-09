<?php

class Manusia
{
    public $nama;
    public $jenisKelamin;
    public $umur;
    public $tanggalLahir;

    public function __construct($nama, $jenisKelamin,$umur,  $tanggalLahir)
    {
        $this->nama = $nama;
        $this->jenisKelamin = $jenisKelamin;
        $this->umur = $umur;
        $this->tanggalLahir = $tanggalLahir;
    }

    public function makan()
    {
        return "$this->nama sedang makan nasi padang.";
    }

    public function jalan()
    {
        return "$this->nama sedang berjalan santai.";
    }

    public function belajar()
    {
        return "$this->nama berumur $this->umur tahun sedang belajar PHP.";
    }

    public  function setUmur($umur) {
        if (gettype($umur) == "integer" && $umur > 0){ 
            $this->umur = $umur; 
        } elseif ($umur < 0){ 
            $this->umur = "Error: umur tidak boleh negatif"; 
        } else{ 
            $this->umur = "Error: umur tidak boleh desimal";
        }
    }

    public function setjenisKelamin($jenisKelamin)
    {
        if ($jenisKelamin == "L" || $jenisKelamin == "P") {
            $this->jenisKelamin = $this->jenisKelamin;
        } else {
            echo "‼Jenis kelamin harus L/P";
        }
    }

    public function getjenisKelamin()
    {
        if ($this->jenisKelamin == "L") {
            return "Laki-laki";
        } elseif ($this->jenisKelamin == "P") {
            return "Perempuan";
        } else {
            return "Harus P/L";
        }
    }

    public function gettanngalLahir()
    {
        $date = date_create($this->tanggalLahir);
        return date_format($date, "d F Y");
    }

    public function biodata(                                            )
    {
        return "Nama: " . $this->nama . "<br>" . "Umur: " . $this->umur . "<br>" . "Jenis kelamin: " . $this->getjenisKelamin() .
            "<br>" . "TTL " . $this->gettanngalLahir();
    }
}

$ident = new Manusia("Faisal", "Lk",-9, "23-02-2010");
$ident->setUmur(21);
echo $ident->biodata();
