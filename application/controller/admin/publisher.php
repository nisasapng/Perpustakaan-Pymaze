<?php
    require 'function.php';
    
    $publisher = query("SELECT * FROM publisher");
    if (!isset($_SESSION['username'])) {
        header("location: ../../loginform.php");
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
        <th>Nama</th>
        <th>Alamat</th>
        <th>Tahun_Berdiri</th>
      </tr>
    </thead>
    <tbody>
        <tr>
        <?php $i = 1; ?>
        <?php foreach($publisher as $row): ?>
        <tr>
            <td><?php echo $i ?></td>
            <td><?php echo $row["Nama_Publisher"]; ?></td>
            <td><?php echo $row["Alamat"]; ?></td>
            <td><?php echo $row["Tahun_Berdiri"]; ?></td>
        </tr>
        <?php $i++; ?>
        <?php endforeach; ?>
        </tr>
    </tbody>
  </table>
</body>
</html>