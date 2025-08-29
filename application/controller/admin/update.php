<?php
    require 'function.php';

    $id_buku = $_GET["id"];
    $buku = query("SELECT * FROM buku WHERE id_buku = $id_buku")[0];
    if( isset($_POST["submit"]) ) {
        if( update($_POST) > 0){
            echo "
                <script>
                    alert('Data berhasil diubah!');
                    document.location.href = 'dashboard.php';
                </script>
            ";
        } else {
            echo "
            <script>
            alert('Data gagal diubah!');
            document.location.href = 'dashboard.php';
            </script>
            ";
        }

    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Buku</title>
    <link href="../../../image/favicon.ico" rel="icon">
    <style><?php include "style.css"; ?></style>
</head>
<body>
<header>
    <nav>
      <ul class="navbar">
        <li><a href="dashboard.php">Beranda</a></li>
        <li><a href="insert.php">Tambahkan Buku</a></li>
        <li><a href="#">Publisher</a></li>
        <li><a href="author.php">Author</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

    <div class="insert">
    <form action="" method="post" align="center" enctype="multipart/form-data">

                <input type= "hidden" name="id_buku" value="<?= $buku["id_buku"]; ?>" autocomplete="off">
                <input type= "hidden" name="gambarLama" value="<?= $buku["Foto"]; ?>">

                <label for="judul_buku">Judul Buku</label>
                <input type="text" name="judul_buku" id="judul_buku" required value="<?= $buku["Judul_Buku"]; ?> ">

                <label for="foto" >Foto</label>
                <img src="image/<?= $buku["Foto"]; ?>" width="100">
                <input type="file" name="foto" id="foto">

                <label for="isbn">ISBN</label>
                <input type="text" name="isbn" id="isbn" value="<?= $buku["ISBN"]; ?> ">

                <label for="tahun">Tahun Terbit</label>
                <input type="text" name="tahun" id="tahun" min="1900" max="2099" value="<?= $buku["Tahun_Terbit"]; ?> ">

                <label for="harga">Harga</label>
                <input type="text" name="harga" id="harga" value="<?= $buku["Harga"]; ?> ">

                <label for="stok">Stok</label>
                <input type="text" name="stok" id="stok" value="<?= $buku["Stok"]; ?> ">

                <label for="nama_publisher">Publisher</label>
                <input type="text" name="nama_publisher" id="nama_publisher" value="<?= $buku["Publisher"]; ?> ">

                <label for="nama_author">Author</label>
                <input type="text" name="nama_author" id="nama_author" value="<?= $buku["Author"]; ?> "><br>

                <label for="kategori">Kategori</label>
                <input type="text" name="kategori" id="kategori" value="<?= $buku["Kategori"]; ?> "><br>

                <button type="submit" name="submit">Ubah Data</button>
    </form>
</div>
</body>
</html>