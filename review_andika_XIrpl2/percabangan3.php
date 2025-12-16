<?php
$jurusan = "TKRO";
$kelas = "XII TKRO";

if ($jurusan == "TKRO"){

    if($kelas == "X TKRO"){
        echo "ini kelas X TKRO";
    } else if ($kelas == "XI TKRO") {
        echo "ini kelas XI TKRO";
    } else if ($kelas == "XII TKRO"){
        echo "ini kelas XII TKRO";
    } else {
        echo "kelas tidak ada";
    }
} else if($jurusan == "RPL") {
      echo "ini jurusan RPL";
} else if ($jurusan == "TSMM") {
      echo "ini jurusan TSM";
} else {
    echo "jurusan tidak ada";
}


?>