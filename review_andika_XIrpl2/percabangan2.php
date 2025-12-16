<?php
echo "<h4> PERCABANGAN 2 <h4/>";
echo "<hr>";
echo "<br>";

$nilai = 450;
 
if ($nilai >=90 && $nilai <=100) {
echo "kece eyy grade A";

} elseif ($nilai >= 80 && $nilai <= 89) {
    echo "bisa lah grade B";
} elseif ($nilai >= 70 && $nilai <= 79) {
    echo "tereh moal bener grade c";
} elseif ($nilai >= 60 && $nilai <= 69) {
    echo " tolol grade D";
} elseif ($nilai >= 50 && $nilai <= 59) {
    echo "ges tong sakola grade E";
} elseif ($nilai >= 0 && $nilai <= 49) {
    echo "maaf sekolah lagi yang banyak, ulah ngepush wae kehed";
} else {
    echo "nilai tidak valid";
}


?>