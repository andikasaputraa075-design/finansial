<?php
// data siswa....

$artikel = [    
    [
        "nama" => "andika",
        "kelas" => "XI rpl 2",
        "hobi" => ["main game", "workout", "melamun"],

    ],
    [
        "nama" => "wandi",
        "kelas" => "XI rpl 2",
        "hobi" => ["memancing", "bermain", "membaca al quran"],
    ],
];

// foreachnya nihh....
echo "<h3> <center> data siswa </center> </h3>";
foreach($artikel as $post){
    echo "<hr>";
    echo "<p> nama :". $post["nama"]. "</p>";
    echo "<p> kelas :". $post["kelas"]. "</p>";
    echo "hobi :";
    echo "<ul class='hobi'>";
foreach($post["hobi"] as $hobi){
  echo "<li>". $hobi. "</li>";
}
    echo "</ul>";
    echo "<br>";
}