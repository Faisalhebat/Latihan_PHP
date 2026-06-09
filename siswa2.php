<?php
class siswa2 {
    public $nama;
    public $kelas;
    private $nilai;

    public function setKelas($kelas){
        if(gettype($kelas) == "integer" && $kelas >= 10 && $kelas <= 12){
            $this->kelas = $kelas;
        } else {
            echo "kelas harus antara 10/11/12 <br>";
        }
    }

    public function setNilai($nilai){
        if(gettype($nilai) == "integer" && $nilai >= 0 && $nilai <= 100){
            $this->nilai = $nilai;
        } else {
            echo "Nilai harus antara 0-100 <br>";
        }
    }

    public function getNama(){
        return ucwords($this->nama);
    }

    public function getKelas(){
        if($this->kelas == 10){
            return "X";
        } elseif ($this->kelas == 11){
            return "XI" ;
        }elseif ($this->kelas == 12){
            return "XII";
        }else{
            return "Kelas harus antara 10/11/12";
        }
    }

    public function getNilai()
    {
        return $this->nilai;
    }

    public function tampilData(){
        return "Nama: " . $this->getNama() . "<br>" . "Kelas: " . $this->getKelas() . "<br>" . "Nilai: " . $this->getNilai();
    }
}

$siswa = new siswa2();
$siswa->nama = "anya geraldine";
$siswa->setKelas(11);
$siswa->setNilai(90);


echo $siswa->tampilData();
?>