<?php
include "koneksi.php";

$npm    = $_POST['npm'];
$nama   = $_POST['nama'];
$alamat = $_POST['alamat'];
$kelas  = $_POST['kelas'];

$query = mysqli_query($koneksi, "INSERT INTO mahasiswa VALUES('$npm', '$nama', '$alamat', '$kelas')");

if ($query) {
    header("location:modul9.php?pesan=input");
} else {
    echo "Gagal menyimpan data: " . mysqli_error($koneksi);
}
