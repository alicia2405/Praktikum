<?php
$koneksi = mysqli_connect("localhost", "root", "", "klinik");

if (!$koneksi) {
    die("Koneksi database gagal : " . mysqli_connect_error());
}
?>