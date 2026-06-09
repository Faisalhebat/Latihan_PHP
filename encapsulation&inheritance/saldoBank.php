<?php

class Manusia{
    public $nama;
    private $saldoBank;

    public function __construct($nama, $saldoBank)
    {
        $this->nama = $nama;
        $this->saldoBank = $saldoBank;
    }

    public function getSaldo(){
        return "Saldo saat ini Rp." . $this->saldoBank;
    }

    public function setSetorTunai($jumlahUang){
         $this->saldoBank += $jumlahUang;
    }
}

$pakDono = new Manusia("Gentong", 5000);
echo $pakDono->getSaldo();
echo "<br>";
$pakDono->setSetorTunai(2000);
echo $pakDono->getSaldo();

?>