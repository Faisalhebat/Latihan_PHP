<?php

class siswa
{
    public $nama;
    public $kelas;

    // CONSTRUCT
    //fungsi ini otomatis dijalankan saat instansiasi object
    public function __construct($nama, $kelas)
    {
        $this->nama = $nama;
        $this->kelas = $kelas;
        echo "objek $this->nama berhasil dibuang dan dimusnahkan <br>";
    }

    public function perkenalan()
    {
        return "halo, nama saya " . $this->nama . " dari kelas " . $this->kelas . "<br>";
    }

    public function __destruct()
    {
       echo "objek dengan nama $this->nama telah selesai dibuat";
    }
}

$siswa1 = new siswa("andi", 12);
// $siswa1->nama = "andi";
// $siswa1->kelas = 12;

echo $siswa1->perkenalan();
unset ($siswa1);
echo " <br>siap bikin objek lain";

?>