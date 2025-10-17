<?php

$servername = "localhost";
$username = "root";
$password = "Azizyar5151$";
$dbname = "deneme";

$baglanti = new mysqli($servername,$username ,$password, $dbname,);
mysqli_set_charset($baglanti, "UTF8");

if($baglanti)
{
    echo "Baglanti basarili";
}
?>