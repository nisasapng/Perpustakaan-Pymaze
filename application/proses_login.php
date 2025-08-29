<?php
session_start(); // Mulai sesi (pastikan dijalankan sebelum HTML output)

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Lakukan validasi login, contoh sederhana:
    if ($username == "admin" && $password == "admin") {
        // Login berhasil untuk admin, arahkan ke dashboard admin
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username; // Set username ke 'admin'
        header("Location: controller/admin/dashboard.php");
        exit();
    } elseif ($username == "user" && $password == "user") {
        // Login berhasil untuk user, arahkan ke dashboard user
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username; // Set username ke 'user'
        header("Location: controller/user/beranda.php");
        exit();
    } elseif ($login_failed) {
        echo "Username atau password salah";
        exit;
    } else {
        // Login gagal, arahkan kembali ke halaman login
        header("Location: loginform.php");
        exit();
    }
} else {
    // Jika bukan metode POST, arahkan ke halaman login
    header("Location: loginform.php");
    exit();
}
?>