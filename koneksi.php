<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "aplikasi_keuangan";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Tidak bisa terkoneksi ke database");
}
?>