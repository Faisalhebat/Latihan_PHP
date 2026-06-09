<?php

class Pesanan
{
    public $noAntri;
    public const NAMARESTO = "Ju feng";
    protected $namaPelanggan;
    public static $jumlahPesanan = 0;

    public function __construct($noAntri, $namaPelanggan)
    {
        $this->noAntri = $noAntri;
        $this->namaPelanggan = $namaPelanggan;
        self::$jumlahPesanan++;
    }

    public static function totalPesanan()
    {
        return "Total pesanan anda sekarang: " . static::$jumlahPesanan;
    }

    public function tampilkanInfo()
    {
        return "No antrian anda: " . $this->noAntri . "<br>" .
            "Nama resto: " . self::NAMARESTO . "<br>" .
            "Nama pelanggan: " . $this->namaPelanggan . "<br>";
    }

    // private static $sudahTampil = false;

    // public function __destruct()
    // {
    //     if (!self::$sudahTampil) {
    //         echo "Pesanan anda selesai.";
    //         self::$sudahTampil = true;
    //     };
    // }
}

class PesanMenu extends Pesanan
{
    public $jenisMakanan;
    public $jenisMinuman;
    public $hargaMakanan;
    public $hargaMinuman;


    public function __construct($jenisMakanan, $jenisMinuman, $hargaMakanan, $hargaMinuman)
    {
        $this->jenisMakanan = $jenisMakanan;
        $this->jenisMinuman = $jenisMinuman;
        $this->hargaMakanan = $hargaMakanan;
        $this->hargaMinuman = $hargaMinuman;
    }

    public function settotalMenu()
    {
        return $this->hargaMakanan + $this->hargaMinuman;
    }

    public function gettotalmenu()
    {
        return number_format($this->settotalMenu(), 2, ",", ",");
    }

    public function tampilkanInfo()
    {
        return "Makanan: " . $this->jenisMakanan . "<br>" .
            "Minuman: " . $this->jenisMinuman . "<br>" .
            "Total harga: " . $this->gettotalMenu();
    }
}

class PesananTambahan extends Pesanan
{
    public $tambahanMneu;

    public function __construct($tambahanMneu)
    {
        $this->tambahanMneu = $tambahanMneu;
    }

    public function tampilkanInfo()
    {
        return "Menu tambahan anda: " . $this->tambahanMneu;
    }
    public function __destruct()
    {
        echo "<br> Pesanan anda selesai";
    }
}

class Pegawai
{
    public $namaPegawai;
    protected $jabatan;
    private $gaji;

    public function __construct($namaPegawai, $jabatan, $gaji)
    {
        $this->namaPegawai = $namaPegawai;
        $this->jabatan = $jabatan;
        $this->gaji = $gaji;
    }

    public function setGaji($gajian)
    {
        $this->gaji = $gajian;
    }

    public function getGaji()
    {
        return number_format($this->gaji, 2, ',', ',');
    }

    public function tampilkanData()
    {
        return "Nama pegawai: " . $this->namaPegawai . "<br>" .
            "Jabatan: " . $this->jabatan . "<br>" .
            "Gaji pegawai: " . $this->getGaji();
    }
}

class Kasir extends Pegawai
{
    private $metodePembayaran;
    public function __construct($metodePembayaran)
    {
        
        $this->metodePembayaran = $metodePembayaran;
    }

    public function tampilkanData()
    {
        return "Metode pembayaran: " . $this->metodePembayaran;
    }
}


class Pengantaran extends Pegawai
{
    public $arepengiriman;

    
    public function __construct($namaPegawai, $jabatan, $gaji, $arepengiriman)
    {
        parent::__construct($namaPegawai, $jabatan, $gaji);    
        $this->arepengiriman = $arepengiriman;
    }

    public function tampilkanData()
    {
        return "Nama pegawai: " . $this->namaPegawai . "<br>" .
            "Jabatan: " . $this->jabatan . "<br>" .
            "Gaji pegawai: " . $this->getGaji() . "<br>" . 
            "No meja: " . $this->arepengiriman;
    }
}


echo Pesanan::totalPesanan() . "<br>";
echo "<h3>Pesanan Pertama</h3> <br>";
$pesanan1 = new Pesanan("76", "Faisal", 8000);
echo $pesanan1->tampilkanInfo();

echo "<br>";

$pesanan2 = new PesanMenu("Kecoa goren", "Es kepal", 2100, 2100);
echo $pesanan2->tampilkanInfo();

echo "<br>";

//(ORI BUATAN FAISAL) ini opsioal buat menu tambahan.
$tambahan = new PesananTambahan("nasgor");
echo $tambahan->tampilkanInfo();

echo "<br>";

echo "<h3>Keterangan Pegawai</h3> <br>";
$kasir = new Kasir ("Tunai" . "<br>");
echo $kasir->tampilkanData();
$pegawai = new Pengantaran( "Miska" , "Kasir", 4800000, "56");
echo $pegawai->tampilkanData();
