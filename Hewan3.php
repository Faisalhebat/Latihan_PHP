<?php
class Hewan
{
    public $nama = 'Harimau';
    public $kaki;
    private $mamalia;
    public $panjangBadanCM = 450;

    public function showNama()
    {
        return $this->nama;
    }

    // 22 Apr 2026
    /* SETTER UNTUK ISI CEK APAKAH ISI MAMALIA ANTARA TRUE DAN FALSE, KALO BUKAN TRUE/FALSE
    FALSE MAKA MUNCULKAN ERROR */

    /* 23 Apr 2026
     BUAT GETTER UNTUK MENGUBAH CM MENJADI M

     BUAT METHOD BERNAMA cekPanjangBadan() MENGHASILKAN "hewan [gajah] memiliki panjang badan [450] CM 
    dan jika diubah menjadi M maka [4,5 (ini hasil dari getter)]" */

    //TAMBAH OUTPUT


    public function cekPanjangBadan()
    {
        return "Hewan " . $this->nama . " Memiliki panjang badan " . $this->panjangBadanCM . " CM ". " dan jika diubah menjadi M maka " . $this->getpanjangBadanCM();
    }

    public function getpanjangBadanCM()
    {
        return $this->panjangBadanCM / 100 . " M";
    }

    public $error = false;
    public function setJenis($mamalia)
    {
        if (gettype($mamalia) == "boolean") {
            $this->mamalia = $mamalia;
            $this->error = false;
        } else {
            $this->error = "Isi keterangan mamalia harus true/false";
        }
    }

    public function information()
    {
        return "hewan " . $this->nama . ($this->mamalia == true ? " termasuk mamalia " : " tidak termasuk mamalia " .
            " Memiliki panjang badan " . $this->panjangBadanCM . " CM ". " dan jika diubah menjadi M maka " . $this->getpanjangBadanCM());
    }
}

$jenis = new Hewan();
// $jenis->setJenis(true);
// if ($jenis->error == false) {
//     echo $jenis->information();
// } else {
//     echo $jenis->error;
// }
echo $jenis->cekPanjangBadan();
echo "<br>";
echo $jenis->information();
?>