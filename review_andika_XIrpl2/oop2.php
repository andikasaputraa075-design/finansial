<?php

class kendaraan{

// properti .......................................................................>//<
public $merek ="buggati";
public $warna1 ="merah";
}


// inheritance ....................................................................>//<
class mobil extends kendaraan

{
    public function jenis()

    {
        echo "mobil : koenigsegg jesko absolut";
        echo "<br>";
        echo "merek mobil : $this->merek";
        echo "<br>";
        echo "warna mobil : $this->warna1";
    }
}

$cetak = new mobil;
echo $cetak->jenis();
?>