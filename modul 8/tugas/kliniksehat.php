<!DOCTYPE html>
<html>
    <head>
        <title>Membuat Database dan Menampilkan Data dari Database dengan PHP</title>
        <link rel="stylesheet" type="text/css" href="style.css">
    </head>
    <body>
        <div class="Judul">
            <h1>Membuat Koneksi Dengan PHP Dan MySQL</h1>
            <h2>Menampilkan data dari database</h2>
            <h3>Klinik Sehat</h3>
        </div>
        <br/>
        <br/>

        <h3>Data Klinik Sehat</h3>
        <table border="1" class="table">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Keluhan</th>
            </tr>
            <?php
            include "klinik.php";
            $query_mysql = mysqli_query($koneksi, "SELECT * FROM klinik") or die(mysqli_error($koneksi));
            $nomor = 1;
            while ($data = mysqli_fetch_array($query_mysql)) {
                ?>
               <tr>
                    <td><?php echo $data['id']; ?></td>
                    <td><?php echo $data['nama']; ?></td>
                    <td><?php echo $data['alamat']; ?></td>
                    <td><?php echo $data['keluhan']; ?></td>
                </tr>
            <?php } ?>
        </table>
    </body>
</html>