<?php

class file {
    public $file;

    public function __construct($file)
    {
      $this->file = $file; 
      echo "File sedang dibuka... <br>";
    }

    public function info(){
        return "Junlah file yang anda miliki adalah " . $this->file . "<br>";
    }

    public function __destruct()
    {
        echo "File berhasil disimpan dan ditutup.";
    }
}

$data = new file(3);
echo $data->info();
?>