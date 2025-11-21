<!DOCTYPE html>
<html>
<head>
    <title>Test Penyisipan PHP Pada HTML</title>
</head>
<body>
    Kapal Asing, Silahkan Identifikasi Diri Anda! <br>   
    <?php
    //Berikut ini adalah inisiasi beberapa variabel
    $namad = "Bejo";
    $namat = "Noto";
    $namab = "Nogoro";
    ?>
    <b> Ini adalah kapal federasi planet USS Enterprise<br>
    <?php
        print("Saya $namad,$namat,$namab, kapten kapal</b>");
        echo "<br>";
        echo "saya",$namad,$namat,$namab;
    ?>
</body>
</html>