<?php
$host = "localhost";
$user = "root";
$pass = "7";
$db   = "sika";

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>