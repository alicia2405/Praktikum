<?php
$koneksi = mysqli_connect("localhost", "root", "", "perpus");

if (!$koneksi) {
    die("Koneksi database gagal : " . mysqli_connect_error());
}
?>