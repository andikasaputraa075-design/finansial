<?php
$nama      = "andika";
$telepon   = "0895334905970";
$tanggal   = "9 september 2025";
$jenis     = "Minuman";
$menu      = "Americano";
$jumlah    = 5;

echo "~~~~~~~~~~ Assalaam Coffee ~~~~~~~~~~~~~ <br>";
echo "===================================<br>";
echo "Nama Pemesan : $nama<br>";
echo "No telp      : $telepon<br>";
echo "Tgl Beli     : $tanggal<br>";
echo "Jenis        : $jenis<br>";
echo "Menu         : $menu<br>";
echo "Jumlah       : $jumlah<br>";

if ($jenis == "Minuman") {
    if ($menu == "Americano") {
        $harga = 15000;
    }else if ($menu == "Jus jeruk") {
        $harga = 15000;
    } else if ($menu == "thai tea") {
        $harga = 20000;
    }else{
        $harga = 0;
    }
}
$total = $harga * $jumlah;
if($total >= 50000){
   $diskon = $total * 0.1;
}else{
    $diskon = 0 ;
}
$hasil = $total - $diskon;
echo "-----------------------------------------------------------<br>";
echo "Total        : $total  <br>";
echo "Diskon 10%   : $diskon <br>";
echo "-----------------------------------------------------------<br>";
echo "Total Bayar  : $hasil <br>";
echo "=================================== <br>";
echo "======  Terimakasih anda memesan !!   ======= <br>"   ;
echo "+++++++++++++++++++++++++++++++++++ <br>";
?>