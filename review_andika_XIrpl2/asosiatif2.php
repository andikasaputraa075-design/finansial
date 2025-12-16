<?php
// asosiatif 2
$artikel = [
    [
        "nama" => "andika saputra",
        "kelas" => "XI rpl 2",
        "hobi" => "main game, workout",
        "makanan pavorit" => "milku and mie gacoan",
        "pencapaian" => "100 juta subscriber",
        ],
    [
         "nama" => "andika saputra",
        "kelas" => "XI rpl 2",
        "hobi" => "main game, workout",
        "makanan pavorit" => "milku and mie gacoan",
        "pencapaian" => "100 juta subscriber",
    ],
     [
         "nama" => "andika saputra",
        "kelas" => "XI rpl 2",
        "hobi" => "main game, workout",
        "makanan pavorit" => "milku and mie gacoan",
        "pencapaian" => "100 juta subscriber",
     ],

     ];

    //  foreach

    foreach ($artikel as $data) {
     echo "<p>". $data["nama"]. "</p>";
     echo "<p>". $data["kelas"]. "</p>";
     echo "<p>". $data["hobi"]. "</p>";
     echo "<p>". $data["makanan pavorit"]. "</p>";
      echo "<p>". $data["pencapaian"]. "</p>";
    }