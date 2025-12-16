<?php

// bangun datar ...

class bangundatar{


// method persegi...

public function persegi($sisi){
    echo "<h2><center> bangun datar</center></h2>";
    echo "<hr>";
    echo "<h3> persegi</h3>";
    echo "sisi : $sisi <br>";
    echo "persegi: $sisi <br>";
    echo "rumus : s x s";
    $hasil_persegi = $sisi * $sisi;

    echo "hasil : $hasil_persegi";
    
}

// method persegi pajnang...

public function persegi_panjang($panjang, $lebar){
    echo "<h3> persegi panjang </h3>";
    echo "panjang : $panjang <br>";
    echo "lebar persegi panjang : $lebar <br>";

    $hasil_persegipanjang = $panjang * $lebar;

    echo "hasil : $hasil_persegipanjang";
    
}
function segitiga($tinggi, $alas, $keliling)
// segitiga ...
{
    echo "<h3> segitiga </h3>";
    echo "tinggi : $tinggi <br>";
    echo "alas : $alas<br>";
    echo "keliling : $keliling <br>";

    $hasil_segitiga = $tinggi * $alas % $keliling;

    echo "hasil : $hasil_segitiga";
    }
    function lingkaran($pi,$jarijari)
// lingkaran ...
    
{
    echo "<h3> lingkarang </h3>";
    echo "pi : $pi <br>";
    echo "jarijari : $jarijari <br>";

    $hasil_lingkaran = $pi * $jarijari;

    echo "hasil : $hasil_lingkaran";
    
    }
    
}
// object ...
$hasil = new bangundatar();
$hasil->persegi(3);
$hasil->persegi_panjang(2, 8);
$hasil->segitiga(5, 6, 4);
$hasil->lingkaran(4, 7);
