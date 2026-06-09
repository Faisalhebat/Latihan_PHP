<?php

abstract class BasePayment{
    protected $amount;

    public function __construct($amount)
    {
        $this->amount = $amount;
    }

    public function getAmount(){
        return "Nominal Transaksi Rp " . number_format($this->amount, 0, ',', '.');
    }
    
    abstract public function prosesPembayaran();
}

// class TransferBank extends BasePayment{
//     private $nomorRekening;

//     public function __construct($amount, $noRek)
//     {
//         parent::__construct($amount);
//         $this->nomorRekening = $noRek;
//     }

//     public function prosesPembayaran()
//     {
//        return "Memproses tranfer bank ke rekening {$this->nomorRekening} sebesar {$this->getAmount()}.";
//     }
// }

// class Ewallet extends BasePayment{
//     private $nomorHp;

//     public function __construct($amount, $noHp)
//     {
//        parent::__construct($amount);    
//        $this->nomorHp = $noHp;
//     }

//     public function prosesPembayaran()
//     {
//         return "Mengirim permintaan saldo ke nomor E-Wallet {$this->getAmount()}.";
//     }
// }

$bayarTransfer = new TransferBank(10000, 123456);
echo $bayarTransfer->prosesPembayaran();
echo "<br>";
$transferBank = new Ewallet(1000, 12234);
echo $transferBank->prosesPembayaran();
?>