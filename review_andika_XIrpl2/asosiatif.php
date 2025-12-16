<?php
// cara membuat asosiatif 

$bio = [
    [
        "nama" => "andika saputra",
        "kelas" => "XI rpl 2"
    ]
    ];

    foreach($bio as $andika){
        echo "<h2>".$andika["nama"]."</h2>";
        echo "<p>".$andika["kelas"]."<p>";
        echo "<hr>";
    }