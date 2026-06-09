<?php
class Manusia
{
    public $nama;
    public $jenisKelamin;
    public $umur;
    public $uangsaku = 15000;

    public function __construct($nama, $jenisKelamin, $umur, $uangsaku)
    {
        $this->nama = $nama;
        $this->jenisKelamin = $jenisKelamin;
        $this->setUmur($umur);
        $this->getuangSaku($uangsaku);
        echo "Objek dengan $this->nama telah dibuat <br>";
    }

    public function getuangSaku()
    {
        return number_format($this->uangsaku, 2, ',', ',');
    }

    public function makan()
    {
        return $this->nama . " Sedang makan nasi padang";
    }

    public function makan2()
    {
        return $this->nama . " sedang makan nasi padang dgn membawa uang saku sebesar Rp. " . $this->getuangSaku();
    }

    public function belajar()
    {
        return "Siswa bernama " . $this->nama . " berumur " . $this->umur . " sedang belajar PHP";
    }

    public function jalan()
    {
        return $this->nama . " Sedang berjalan santai";
    }

    public function jajan()
    {
        return $this->nama . " Sedang pergi ke indomaret untuk membeli cemilan dengan uang sakunya sebesar Rp. " . $this->getuangSaku() . "<br>";
    }

    // public function identitas()
    // {
    //     return "Nama: " . $this->nama . "<br>" . "Jenis kelamin: " . $this->jenisKelamin . "<br>" . "Umur: " . $this->setUmur($umur) . "<br>" . "Uang saku: " . $this->getuangSaku($uangsaku);
    // }

    public $error = false;

    public function setUmur($umur)
    {

        if (gettype($umur) == "integer" && $umur > 0) {
            $this->umur = $umur;
            $this->error = false;
        } elseif ($umur < 0) {
            $this->error = "Error: Umur tidak boleh negatif";
        } else {
            $this->error = "error: Umur tidak boleh Desimal";
        }
    }
    
    public function __destruct()
    {
        echo "Objek dgn nama $this->nama berjasil dibuat <br> ";
    }
}


$siswo = new Manusia("Faisal", "perempuan", 7, 1500);

// $siswa = new Manusia();
// $siswa->nama = "Tono";
// $siswa->setUmur(7);
// if ($siswa->error == false) {
//     echo $siswa->belajar();
// } else {
//     echo $siswa->error;
// }

// echo "<br>";

// $siswi = new Manusia();
// $siswi->nama = "Tini";
// $siswi->jenisKelamin = " Perempuan ";
// $siswi->umur = "7 Tahun";
// if ($siswi->error == false) {
//     echo $siswi->belajar();
// } else {
//     echo $siswi->error;
// }

// echo "<br>";
// echo $siswa->makan2();
// echo "<br>";
// echo $siswi->makan2();
// echo "<br>";
// echo $siswa->jalan();

echo $siswo->jajan();
