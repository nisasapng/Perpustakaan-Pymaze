<?php
    require 'function.php';
    
    $author = query("SELECT * FROM author");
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
        <th>Foto</th>
        <th>Nama</th>
        <th>Phone</th>
        <th>Email</th>
      </tr>
    </thead>
    <tbody>
        <tr>
        <?php $i = 1; ?>
        <?php foreach($author as $row): ?>
        <tr>
            <td><?php echo $i ?></td>
            <td><img src="image/<?= $row["Foto"]; ?>" width="100"></td>
            <td><?php echo $row["Nama"]; ?></td>
            <td><?php echo $row["Phone"]; ?></td>
            <td><?php echo $row["Email"]; ?></td>
        </tr>
        <?php $i++; ?>
        <?php endforeach; ?>
        </tr>
    </tbody>
  </table>
</body>
</html>