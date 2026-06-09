<?php

class User{
    public $nama = "Faisal ";

    public function tampilUser(){
        return "Nama user : " . $this->nama . "<br>";
    }
}

class Admin extends User{
    public function role(){
        return $this->nama . "adalah seorang Admin hotel. <br>";
    }
}

class Customer extends User{
    public function role(){
        return $this->nama . "adalah seorang Customer hotel. <br>";
    }
}

class Kamar{
    public function detailKamar(){
        return "Detail kamar hotel. <br>l";
    }
}

class Suite extends Kamar {
    public function Suite(){
        return parent::detailKamar() . "Kamar Suite : Tempat tidur king size, jacuzzi, ruang tamu. <br>";
    }
}

class Deluxe extends Kamar{
    public function Deluxe(){
        return parent::detailKamar() . "Kamar Deluxe : Tempat tidur queen size, balkon, TV. <br>";
    }
}

class Standard extends Kamar{
    public function Standard(){
        return parent::detailKamar() . "Kamar Standard : Tempat tidur single, kipas angin.<br>";
    }
}

$admin1 = new Admin();
echo $admin1->role();

$Customer1 = new Customer();
echo $Customer1->role();

$kamar1 = new Suite();
echo $kamar1->Suite();

$kamar2 = new Deluxe();
echo $kamar2->Deluxe();

$kamar3 = new Standard();
echo $kamar3->Standard();

?>