<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari formulir
    $name = $_POST["name"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $hobby = $_POST["hobby"];

    // Simpan data ke database atau sesuai kebutuhan aplikasi Anda
    // Contoh: Simpan ke file atau database
    // $data = array("name" => $name, "phone" => $phone, "address" => $address, "hobby" => $hobby);
    // SimpanDataKeDatabase($data);

    // Tampilkan pesan sukses
    echo "Data diri berhasil diperbarui.";
} else {
    echo "Akses tidak sah.";
}
?>
