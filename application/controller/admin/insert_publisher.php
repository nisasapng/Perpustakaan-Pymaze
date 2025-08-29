<?php
    require 'function.php';

    if( isset($_POST["submit"]) ) {
        if( tambah_publisher($_POST) > 0){
            echo "
                <script>
                    alert('Data berhasil ditambahkan!');
                    document.location.href = 'publisher.php';
                </script>
            ";
        } else {
            echo "
            <script>
            alert('Data gagal ditambahkan!');
            document.location.href = 'insert_publisher.php';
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
    <title>Tambah Buku</title>
    <link href="../../../image/favicon.ico" rel="icon">
    <style><?php include "style.css"; ?></style>
</head>
<body>
<header>
    <nav>
      <ul class="navbar">
        <li><a href="dashboard.php">Beranda</a></li>
        <li><a href="insert_publisher.php">Tambahkan Publisher</a></li>
        <li><a href="publisher.php">Publisher</a></li>
        <li><a href="author.php">Author</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

    <div class="insert">
    <form action="" method="post" align="center" enctype="multipart/form-data">
                <label for="nama">Nama</label>
                <input type="text" name="Nama" id="nama" required>

                <label for="Alamat">Alamat</label>
                <input type="text" name="Alamat" id="Alamat">

                <label for="Tahun">Tahun</label>
                <input type="text" name="Tahun" id="Tahun">
                <br />

                <button type="submit" name="submit">Tambah Data</button>
    </form>
</div>
</body>
</html>