-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20230528.920751a77a
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 May 2023 pada 06.10
-- Versi server: 10.4.24-MariaDB
-- Versi PHP: 8.1.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `latihan13`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `akun`
--

CREATE TABLE `akun` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `nama` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `akun`
--

INSERT INTO `akun` (`id`, `username`, `password`, `nama`) VALUES
(2, 'admin', 'pass4admin', 'Admin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `author`
--

CREATE TABLE `author` (
  `id_author` int(11) NOT NULL,
  `Foto` varchar(50) NOT NULL,
  `Nama` varchar(50) NOT NULL,
  `Phone` int(15) NOT NULL,
  `Email` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `author`
--

INSERT INTO `author` (`id_author`, `Foto`, `Nama`, `Phone`, `Email`) VALUES
(6, '6474a6db096c6.jpg', 'arya', 999999, 'sulthanfa86@gmail.com'),
(7, '6474a8189551a.jpeg', 'arkun', 999999, 'sulthanfa86@gmail.com');

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `Judul_Buku` varchar(50) NOT NULL,
  `Foto` varchar(50) NOT NULL,
  `ISBN` varchar(50) NOT NULL,
  `Tahun_Terbit` year(4) NOT NULL,
  `Harga` int(20) NOT NULL,
  `Stok` int(50) NOT NULL,
  `Publisher` varchar(50) NOT NULL,
  `Author` varchar(50) NOT NULL,
  `Kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`id_buku`, `Judul_Buku`, `Foto`, `ISBN`, `Tahun_Terbit`, `Harga`, `Stok`, `Publisher`, `Author`, `Kategori`) VALUES
(16, 'Kerudung merah kirmizi     ', '64739bfddb5d0.jpg', '9786022082293     ', '2022', 150000, 12, ' Jakarta : Kepustakaan Populer Gramedia     ', 'Tere Liye     ', ' Fiksi '),
(17, 'Janji  ', '6473a2ed531c3.jpeg', ' 9786239726201   ', '2021', 200000, 21, ' Jakarta : Sabak Grip Nusantara   ', 'Tere Liye  ', 'biografi'),
(23, 'as', '6474dbb791cce.jpg', ' 9786239726201', '2023', 150000, 21, 'arkun', 'arkun', ' Fiksi Indonesia');

-- --------------------------------------------------------

--
-- Struktur dari tabel `publisher`
--

CREATE TABLE `publisher` (
  `id_pub` int(11) NOT NULL,
  `Nama_Publisher` varchar(50) NOT NULL,
  `Alamat` varchar(100) NOT NULL,
  `Tahun_Berdiri` year(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `publisher`
--

INSERT INTO `publisher` (`id_pub`, `Nama_Publisher`, `Alamat`, `Tahun_Berdiri`) VALUES
(4, 'arkun', 'Jl. Waimun', '2021');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `akun`
--
ALTER TABLE `akun`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `author`
--
ALTER TABLE `author`
  ADD PRIMARY KEY (`id_author`);

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`);

--
-- Indeks untuk tabel `publisher`
--
ALTER TABLE `publisher`
  ADD PRIMARY KEY (`id_pub`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `akun`
--
ALTER TABLE `akun`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `author`
--
ALTER TABLE `author`
  MODIFY `id_author` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `publisher`
--
ALTER TABLE `publisher`
  MODIFY `id_pub` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
