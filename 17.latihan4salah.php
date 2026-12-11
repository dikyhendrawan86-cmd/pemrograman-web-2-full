<?php
$host = "localhost";
$user = "root";
$password = "password_salah";

$koneksi = mysqli_connect($host, $user, $password);

if (!$koneksi) {
    die("Koneksi gagal ");
}
?>