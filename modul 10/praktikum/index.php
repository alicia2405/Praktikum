<!DOCTYPE html>
<html>
    <head>
        <title>Data Mahasiswa</title>
        <link rel="stylesheet" type="text/css" href="style.css">
    </head>
    <body>
        <div class="judul">
            <h1>Data Mahasiswa</h1>
            <h2>Menampilkan data dari database</h2>
            <h3>www.unipma.ac.id</h3>
        </div>
        <br/>

        <?php
        $pesan = $_GET['pesan'] ?? '';
        if ($pesan === 'update') {
            echo "<p>Data berhasil diupdate.</p>";
        } elseif ($pesan === 'hapus') {
            echo "<p>Data berhasil dihapus.</p>";
        }
        ?>

        <table border="1" class="table">
            <tr>
                <th>NPM</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Kelas</th>
                <th>Aksi</th>
            </tr>
            <?php
            include "koneksi.php";
            $query_mysql = mysqli_query($koneksi, "SELECT * FROM mahasiswa") or die(mysqli_error($koneksi));
            while ($data = mysqli_fetch_assoc($query_mysql)) {
                $npmEncoded = urlencode($data['npm']);
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($data['npm']); ?></td>
                    <td><?php echo htmlspecialchars($data['nama']); ?></td>
                    <td><?php echo htmlspecialchars($data['alamat']); ?></td>
                    <td><?php echo htmlspecialchars($data['kelas']); ?></td>
                    <td>
                        <a href="edit.php?npm=<?php echo $npmEncoded; ?>">Edit</a> |
                        <a href="hapus.php?npm=<?php echo $npmEncoded; ?>" onclick="return confirm('Hapus data ini?');">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </body>
</html>