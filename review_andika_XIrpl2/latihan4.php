<?php
function persegi_panjang($panjang, $lebar)
// persegi panjang ...
{
    echo "<h3> persegi panjang </h3>";
    echo "panjang : $panjang <br>";
    echo "lebar persegi panjang : $lebar <br>";

    $hasil_persegipanjang = $panjang * $lebar;

    echo "hasil : $hasil_persegipanjang";
    
}
persegi_panjang(10, 15);
echo "<hr>";

function persegi($lebar1, $lebar2)
// persegi ...
{
    echo "<h3> persegi </h3>";
    echo "panjang : $lebar1 <br>";
    echo "lebar persegi panjang : $lebar2 <br>";

    $hasil_persegi = $lebar1 * $lebar2;

    echo "hasil : $hasil_persegi";
    }
persegi(5,5);
echo "<hr>";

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
segitiga(10, 2, 8);

echo "<hr>";

function lingkaran($pi,$jarijari)
// lingkaran ...
    
{
    echo "<h3> lingkarang </h3>";
    echo "pi : $pi <br>";
    echo "jarijari : $jarijari <br>";

    $hasil_lingkaran = $pi * $jarijari;

    echo "hasil : $hasil_lingkaran";
    }
lingkaran(22,47);