<?php

// class
class kucing {

// property
public $jenis = "anggora";
public $warna = "hitam";

// method
protected function makan()
{

    echo "kucing makan bata";
}

// method 3

public function deskripsi()
{
   echo $this->makan();
   echo "warna kucing : $this->warna";

}
}

// objec
$cetak = new kucing;
echo $cetak->deskripsi();
