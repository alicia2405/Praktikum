<?php
include 'koneksi.php';

$npm = trim($_GET['npm'] ?? '');
if ($npm !== '') {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM mahasiswa WHERE npm = ?");
    mysqli_stmt_bind_param($stmt, "s", $npm);

    if (!mysqli_stmt_execute($stmt)) {
        die("Gagal menghapus data: " . mysqli_stmt_error($stmt));
    }
    mysqli_stmt_close($stmt);
}

header("Location: index.php?pesan=hapus");
exit;
