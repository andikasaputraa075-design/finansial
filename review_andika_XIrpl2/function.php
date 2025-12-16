<?php


function data_diri($nama, $kelas, $tgl_lahir, $tempat, $jenis_kelamin)
{
    echo "nama :$nama <br>";
    echo "kelas :$kelas <br>";
    echo "tanggal lahir : $tgl_lahir <br>";
    echo "tempat lahir :$tempat <br>";
    echo "jenis kelamin :$jenis_kelamin<br>";
}
data_diri("andika", "XI RPL 2", "5 juli 2008", "bandung", "laki laki");

echo "<hr>";

function data_ahmad($nama1, $tgl_lahir2, $tempat2, $jenis2)
{
    echo "<h2> nama bapak </h2>";
    echo "nama :$nama1 <br>";
    echo "tanggal lahir : $tgl_lahir2<br>";
    echo "tempat lahir :$tempat2 <br> ";
    echo "jenis kelamin : $jenis2<br>";
}
data_ahmad("takkiya genji", "12 agustus 2025", "garut", "laki-laki");

