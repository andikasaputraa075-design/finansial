<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form input</title>
</head>
<body>
    <form action="" method="post">
        <center>
        <h2>biodata</h2>
        <hr>
        <table>
            <tr>
                <td>nama lengkap</td>
                <td>:</td>
                <td><input type="text" name="nama_lengkap"></td>
            </tr>
             <tr>
                <td>tempat lahir</td>
                <td>:</td>
                <td><input type="text" name="tempat_lahir">
                </tr>
                <tr>
                <td>tanggal lahir</td>
                <td>:</td>
                <td><input type="date" name="tanggal"></td>
            </tr>
             <tr>
                <td>jenis kelamin</td>
                <td>:</td>
                <td><input type="radio" name="jk" value="perempuan">perempuan</td>
                <td><input type="radio" name="jk" value="laki laki">laki laki</td>
            </tr>
            <tr>
                <td>agama</td>
                <td>:</td>
                <td><select name="agama" id="">
                    <option value="islam">islam</option>
                    <option value="kristen">kristen</option>
                    <option value="katolik">katolik</option>
                </select></td>
            </tr>
            <tr>
                <td>alamat</td>
                <td>:</td>
                <td><input type="text-area" name="alamat"></td>
            </tr>
             <tr>
                <td>no telepon</td>
                <td>:</td>
                <td><input type="text" name="telepon"></td>
            </tr>
            <td><input type="submit" name="kirim" value="simpan"></td>
        </table>
    </form>
</center>
</body>
</html>

<?php

if(isset($_POST['kirim'])) {
    // class deklarasi
    $nama_lengkap = $_POST['nama_lengkap'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal      = $_POST['tanggal'];
    $jk           = $_POST['jk'];
    $agama        = $_POST['agama'];
    $alamat       = $_POST['alamat'];
    $telepon      = $_POST['telepon'];

 class biodata
 {

    public function proses_data($namalengkap2, $tempatlahir2, $tanggal2, $jk2, $agama2, $alamat2, $telepon2)
 
{
    echo "<center>";
    echo "nama lengkap  : $namalengkap2 <br>";
    echo "tempat lahir  : $tempatlahir2 <br>";
    echo "tanggal lahir : $tanggal2 <br>";
    echo "jenis kelamin : $jk2 <br>";
    echo "agama         : $agama2 <br>";
    echo "alamat        : $alamat2 <br>";
    echo "telepon       : $telepon2 <br>";
    echo "</center>";
 }   
}

$cetak = new biodata;

echo $cetak->proses_data($nama_lengkap, $tempat_lahir, $tanggal, $jk, $agama, $alamat, $telepon); 

}
?>