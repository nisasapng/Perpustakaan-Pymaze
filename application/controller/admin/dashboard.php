<?php
    require 'function.php';
    
    $buku = query("SELECT * FROM buku");
    if (!isset($_SESSION['username'])) {
        header("location: login.php");
        exit;
    }

    if( isset($_POST["cari"])){
        $buku = cari($_POST["keyword"]);
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda</title>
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
    <div class="search-bar">
        <form action="" method="post">
            <input type="text" name="keyword" placeholder="Cari buku" autocomplete="off">
            <button type="submit" name="cari">Cari</button>
        </form>
    </div>
  </header>
  <table>
    <thead>
      <tr>
        <th>No.</th>
        <th>Judul Buku</th>
        <th>Foto</th>
        <th>ISBN</th>
        <th>Tahun Terbit</th>
        <th>Harga</th>
        <th>Stok Buku</th>
        <th>Publisher</th>
        <th>Author</th>
        <th>Kategori</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
        <tr>
        <?php $i = 1; ?>
        <?php foreach($buku as $row): ?>
        <tr>
            <td><?php echo $i ?></td>
            <td><?php echo $row["Judul_Buku"]; ?></td>
            <td><img src="image/<?= $row["Foto"]; ?>" width="100"></td>
            <td><?php echo $row["ISBN"]; ?></td>
            <td><?php echo $row["Tahun_Terbit"]; ?></td>
            <td><?php echo $row["Harga"]; ?></td>
            <td><?php echo $row["Stok"]; ?></td>
            <td><?php echo $row["Publisher"]; ?></td>
            <td><?php echo $row["Author"]; ?></td>
            <td><?php echo $row["Kategori"]; ?></td>
            <td>
                <a href="update.php?id=<?= $row["id_buku"]; ?>">Ubah</a>
                <a href="delete.php?id=<?= $row["id_buku"]; ?>">| Hapus</a>
                <a href="download.php?file_name=<?= $row["Foto"]; ?>">| Download</a>
            </td>
        </tr>
        <?php $i++; ?>
        <?php endforeach; ?>
        </tr>
    </tbody>
  </table>
</body>
</html>