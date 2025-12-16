<?php
// Menghasilkan gambar dinamis (misalnya, gambar dengan warna acak)
$color = '#' . dechex(rand(0x000000, 0xFFFFFF));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animasi dengan PHP</title>
    <style>
        .box {
            width: 200px;
            height: 200px;
            background-color: <?= $color ?>;
            animation: animateBox 2s infinite alternate;
        }

        @keyframes animateBox {
            0% {
                transform: scale(1);
                opacity: 1;
            }
            100% {
                transform: scale(1.2);
                opacity: 0.5;
            }
        }
    </style>
</head>
<body>
    <div class="box"></div>
</body>
</html>
