<?php
include 'modul8.php';

$npm = $_POST['npm'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$kelas = $_POST['kelas'];

mysqli_query($koneksi, "UPDATE mahasiswa SET nama = '$nama', alamat = '$alamat', kelas = '$kelas' WHERE npm = '$npm'") or die(mysqli_error($koneksi));

header("location:index.php?pesan=update");
?>