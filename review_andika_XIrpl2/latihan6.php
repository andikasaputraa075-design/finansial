<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran</title>
    <link rel="stylesheet" href="latihan6.css">
</head>
<style>
    /* latihan6.css */

body {
    background-color: #f1f1f5ff;
    font-family: Arial, sans-serif;
    color: #000000ff;
    padding: 20px;
}

h2 {
    background-color: #1100ffff;
    color: white;
    padding: 10px;
    border-radius: 5px;
    text-transform: uppercase;
    width: 60%;
    margin: 20px auto;
}

table {
    background-color: rgba(0, 0, 0, 1)000ff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    margin: auto;
}

td {
    padding: 10px;
}

input[type="text"],
input[type="date"],
input[type="number"],
select {
    padding: 5px;
    width: 200px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

input[type="submit"] {
    background-color: #28a745;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
}

input[type="submit"]:hover {
    background-color: #218838;
}

/* CSS untuk hasil struk */
center {
    display: block;
    margin-top: 20px;
    font-size: 16px;
}

center br + br {
    line-height: 1.5;
}

center::after {
    content: "";
    display: block;
    margin-top: 20px;
    border-bottom: 1px dashed #999;
}

.fom{
     background-color: #00ff08ff;
    margin-left:26%;
    margin-right:26%;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(255, 255, 255, 1);
   
}

</style>
<body>
    
    <center>
        <h2>restaurant Youtube Mexy Blond</h2>
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <table>
            <tr>
                <td>Nama Pembeli</td>
                <td>:</td>
                <td><input type="text" name="namapembeli" id=""></td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td><input type="date" name="tanggal" id=""></td>
            </tr>
           <tr>
           <td>Makanan</td>
           <td>:</td>
                <td><select name="makanan">
                <option value="sushi">Sushi</option>
                <option value="chicken">Chicken</option>
                <option value="spagetti">Spagetti</option>
                <option value="pizza">Pizza</option>
                <option value="burger">Burger</option>
                </select>
                </td>
          </tr> 
            <tr>
                <td>QTY Makanan</td>
                <td>:</td>
                <td><input type="number" name="qtymakanan" id=""></td>
            </tr>
          <tr>
           <td>Minuman</td>
           <td>:</td>
                <td><select name="minuman">
                <option value="Air mineral">Air Mineral</option>
                <option value="Teh Manis">Teh Manis</option>
                <option value="jus">Jus</option>
                <option value="Lemon Tea">Lemon Tea</option>
                <option value="Cappucino">Cappucino</option>
                </select>
                </td>
          </tr> 
            <tr>
                <td>QTY Minuman</td>
                <td>:</td>
                <td><input type="number" name="qtyminuman" id=""></td>
            </tr>
            <tr>
                <td><input type="submit" value="submit" name="simpan"></td>
            </tr>
        </table>
    </form>
</center>

<?php
echo "<center>";
if (isset($_POST['simpan'])) {
    $namapembeli     =($_POST['namapembeli']);
    $tanggal_pesanan =($_POST['tanggal']);
    $nama_makanan    =($_POST['makanan']);
    $total_makan     =($_POST['qtymakanan']);
    $nama_minuman    =($_POST['minuman']);
    $total_minuman   =($_POST['qtyminuman']);

    if ($nama_makanan == "sushi") {
        $harga_makanan = 10000;
    } else if ($nama_makanan == "chicken") {
        $harga_makanan = 20000;
    } else if ($nama_makanan == "spagetti") {
        $harga_makanan = 30000;
    } else if ($nama_makanan == "pizza") {
        $harga_makanan = 50000;
    } else if ($nama_makanan == "burger") {
        $harga_makanan = 10000;
    } else {
        $harga_makanan = 0;
    }

    if ($nama_minuman == "Ari mineral") {
        $harga_minuman = 5000;
    } else if ($nama_minuman == "Teh Manis") {
        $harga_minuman = 10000;
    } else if ($nama_minuman == "jus") {
        $harga_minuman = 15000;
    } else if ($nama_minuman == "Lemon Tea") {
        $harga_minuman = 20000;
    } else if ($nama_minuman == "Cappucino") {
        $harga_minuman = 25000;
    } else {
        $harga_minuman = 0;
    }

    $total_makan11 = $harga_makanan * $total_makan;
    $total_minuman11 = $harga_minuman * $total_minuman;
    $total = ($harga_makanan * $total_makan) + ($harga_minuman * $total_minuman);

    if ($total >= 50000) {
        $diskon = $total * 0.1;
    } else {
        $diskon = 0;
    }
    $hasil = $total - $diskon;

    class pesan
    {
        public function proses_data($namapembeli1, $tanggal_pesanan1, $nama_makanan1, $total_makan1, $nama_minuman1, $total_minuman1, $hasil, $total_makan11, $total_minuman11, $total, $diskon)
        {
            echo "<div class='fom'>";
            echo "====================================== <br>";
            echo "~ STRUK PEMBAYARAN RESTORAN BERKAH ~<br>";
            echo "======================================<br>";
            echo "Nama Pembeli     : $namapembeli1 <br>";
            echo "Tanggal Pesanan  : $tanggal_pesanan1 <br>";
            echo "Nama Makanan     : $nama_makanan1 <br>";
            echo "Harga Makanan    : $total_makan11 <br>";
            echo "Total Makan      : $total_makan1 <br>";
            echo "Nama Minuman     : $nama_minuman1 <br>";
            echo "Harga Minuman    : $total_minuman11 <br>";
            echo "Total Minuman    : $total_minuman1 <br>";
            echo "----------------------------------------------------------------<br>";
            echo "Total            : $total <br>";
            echo "----------------------------------------------------------------<br>";
            echo "Diskon 10%       : $diskon <br>";
            echo "----------------------------------------------------------------<br>";
            echo "TOTAL PEMBAYARAN : $hasil <br>";
            echo "</div>";
        }
    }

    $cetak = new pesan;
    echo $cetak->proses_data($namapembeli, $tanggal_pesanan, $nama_makanan, $total_makan, $nama_minuman, $total_minuman, $hasil, $total_makan11, $total_minuman11, $total, $diskon);
}
?>
</body>
</html>