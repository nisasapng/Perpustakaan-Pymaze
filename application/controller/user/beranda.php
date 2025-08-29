<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Online</title>
    <link href="../../../image/favicon.ico" rel="icon">
    <link rel="stylesheet" href="https://unpkg.">
    <style><?php include "style.css"; ?></style>
</head>
<body>
<header>
    <nav>
      <ul class="navbar">
        <li><a href="beranda.php">Beranda</a></li>
        <li><a href="buku_tersedia.php">Buku Tersedia</a></li>
        <li><a href="buku_kamu.php">Buku Kamu</a></li>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <section class="content">
    <h1>Selamat Datang di Perpustakaan Online</h1>
    <!-- Tampilkan daftar buku baru -->
<div class="info">
    <h2>Buku Baru</h2>
    <div class="book-list">
        <div class="book-item">
            <img src="image/buku1.jpg" alt="Buku1">
            <p>Judul Buku 1</p>
        </div>
        <div class="book-item">
            <img src="image/buku2.jpg" alt="buku2">
            <p>Judul Buku 2</p>
        </div>
        <!-- Tambahkan lebih banyak buku baru sesuai kebutuhan -->
    </div>
</div>

<!-- Tampilkan daftar buku terlaris -->
<div class="info">
    <h2>Buku Terlaris</h2>
    <div class="book-list">
        <div class="book-item">
            <img src="image/buku3.jpg" alt="buku3">
            <p>Judul Buku Terlaris 1</p>
        </div>
        <div class="book-item">
            <img src="image/buku4.jpg" alt="buku4">
            <p>Judul Buku Terlaris 2</p>
        </div>
        <!-- Tambahkan lebih banyak buku terlaris sesuai kebutuhan -->
    </div>
</div>

<!-- Tampilkan informasi perpustakaan -->
<div class="info">
    <h2>Informasi Perpustakaan</h2>
    <p>Perpustakaan Online menyediakan akses ke berbagai koleksi buku berkualitas. Temukan dan baca buku-buku terbaru dan terlaris di sini.</p>
    <img src="path/to/library-image.jpg" alt="Library Image">
</div>

  </section>
</body>
</html>
