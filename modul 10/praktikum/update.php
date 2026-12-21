<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $npm    = trim($_POST['npm'] ?? '');
    $nama   = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $kelas  = trim($_POST['kelas'] ?? '');

    if ($npm !== '') {
        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE mahasiswa SET nama = ?, alamat = ?, kelas = ? WHERE npm = ?"
        );
        mysqli_stmt_bind_param($stmt, "ssss", $nama, $alamat, $kelas, $npm);

        if (!mysqli_stmt_execute($stmt)) {
            die("Gagal mengupdate data: " . mysqli_stmt_error($stmt));
        }
        mysqli_stmt_close($stmt);
    }

    header("Location: index.php?pesan=update");
    exit;
}

header("Location: index.php");
exit;
