<?php
$koneksi = mysqli_connect("localhost", "root", "", "servis");

if (!$koneksi) {
    die("Koneksi database gagal : " . mysqli_connect_error());
}
?>