<?php

abstract class MesinAtm{
    abstract public function prosesTransaksi();

    public function tampilkanSapaan(){
        return "Selamat datang di ATM";
    }
}

class TarikTunai extends MesinAtm{
    public function prosesTransaksi()
    {
        return "Uang sedang disiapkan... Silahkan ambil uang anda";
    }
}

class CekSaldo extends MesinAtm{
    
    public function prosesTransaksi()
    {
        return "Menghubungkan ke database... saldo Anda adalah Rp. 5.000.000.";
    }
}

$tarTun = new TarikTunai();
echo $tarTun->tampilkanSapaan();
echo "<br>";
echo $tarTun->prosesTransaksi();
echo "<br>";
$cekSal = new CekSaldo();
echo $cekSal->prosesTransaksi();

?>