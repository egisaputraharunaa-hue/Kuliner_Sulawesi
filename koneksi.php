<?php
$koneksi = mysqli_connect("localhost", "root", "", "kuliner_sulawesi");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>