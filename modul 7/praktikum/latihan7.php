<!DOCTYPE html>
<head>
    <title>LATIHAN 7 PEMROGRAMAN WEB</title>
</head>
<body>
    <form method = "get">
        <table>
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td><input type = "text" name = "nama"/></td>
            </tr>
            <tr>
                <td>NIM</td>
                <td>:</td>
                <td><input type = "text" name ="nim"/></td>
            </tr>
            <tr align = "center">
                <td colspan = "3"><input type = "submit" name = "submit" value = "simpan"/>$nbsp;
                <input type = "Reset" name = "Reset" value = "Reset"/></td>
            </tr>
        </table>
    </form>
    <?php
    if (isset($_GET['submit'])) {
        $nama = $_Get['nama'];
        $nim = $_GET['nim'];

        echo "<br/><br/> INI OUTPUT SESUAI DARI FORM DIATAS<br/>";
        echo "Nama : " . $nama;
        echo "<br/>Nim : " . $nim;
    }
    ?>
    </body>
</html>