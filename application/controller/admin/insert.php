<?php
    require 'function.php';

    if( isset($_POST["submit"]) ) {
        if( tambah($_POST) > 0){
            echo "
                <script>
                    alert('Data berhasil ditambahkan!');
                    document.location.href = 'dashboard.php';
                </script>
            ";
        } else {
            echo "
            <script>
            alert('Data gagal ditambahkan!');
            document.location.href = 'dashboard.php';
            </script>
            ";
        }

    }

$query_author = "SELECT * FROM author";
$result_author = mysqli_query($conn, $query_author);
$query_publisher = "SELECT * FROM publisher";
$result_publisher = mysqli_query($conn, $query_publisher);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>
    <link href="../../../image/favicon.ico" rel="icon">
    <style><?php include "style.css"; ?></style>
</head>
<body>
<header>
    <nav>
      <ul class="navbar">
        <li><a href="dashboard.php">Beranda</a></li>
        <li><a href="insert.php">Tambahkan Buku</a></li>
        <li><a href="publisher.php">Publisher</a></li>
        <li><a href="author.php">Author</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

    <div class="insert">
    <form action="" method="post" align="center" enctype="multipart/form-data">
                <label for="judul_buku">Judul Buku</label>
                <input type="text" name="judul_buku" id="judul_buku" required>

                <label for="foto" >Foto</label>
                <input type="file" name="foto" id="foto">

                <label for="isbn">ISBN</label>
                <input type="text" name="isbn" id="isbn">

                <label for="tahun">Tahun Terbit</label>
                <input type="text" name="tahun" id="tahun" min="1900" max="2099">

                <label for="harga">Harga</label>
                <input type="text" name="harga" id="harga">

                <label for="stok">Stok</label>
                <input type="text" name="stok" id="stok">

                <label>Publisher:</label>
        <select name="publisher" required>
            <?php
            while ($row = mysqli_fetch_assoc($result_publisher)) {
                echo "<option value='" . $row['Nama_Publisher'] . "'>" . $row['Nama_Publisher'] . "</option>";
            }
            ?>
            </select>

                <label>Author:</label>
        <select name="author" required>
            <?php
            while ($row = mysqli_fetch_assoc($result_author)) {
                echo "<option value='" . $row['Nama'] . "'>" . $row['Nama'] . "</option>";
            }
            ?>
            </select>

                <label for="kategori">Kategori</label>
                <input type="text" name="kategori" id="kategori"><br>

                <button type="submit" name="submit">Tambah Data</button>
    </form>
</div>
</body>
</html>