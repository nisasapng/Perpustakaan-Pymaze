<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link href="../../../image/favicon.ico" rel="icon">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fafafa;
        }

        header {
            background-color: #ffffff;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
            padding: 1em 0;
        }

        nav {
            text-align: center;
        }

        .navbar {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .navbar li {
            display: inline;
            margin-right: 20px;
        }

        .navbar a {
            text-decoration: none;
            color: #333333;
            font-weight: bold;
            font-size: 1.2em;
        }

        .content {
            padding: 20px;
        }

        .profile-container {
            max-width: 600px;
            margin: auto;
            text-align: center;
            background-color: #ffffff;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .profile-image-container {
            position: relative;
            display: inline-block;
            overflow: hidden;
            border-radius: 50%;
            width: 150px;
            height: 150px;
            margin-bottom: 20px;
        }

        .profile-image {
            width: 100%;
            height: auto;
            border-radius: 50%;
            cursor: pointer;
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            border-radius: 50%;
        }

        .profile-image-container:hover .overlay {
            opacity: 1;
        }

        .overlay-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #fff;
        }

        .overlay-content button {
            background-color: transparent;
            border: none;
            color: #fff;
            cursor: pointer;
            margin: 5px;
        }

        .profile-form {
            text-align: left;
            max-width: 400px;
            margin: auto;
        }

        .profile-form label {
            display: block;
            margin-bottom: 8px;
            color: #333333;
        }

        .profile-form input {
            width: 100%;
            padding: 10px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }

        .edit-btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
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
        <div class="profile-container">
            <h1>Profile</h1>
            
            <!-- Bingkai dan kontrol foto profil -->
            <div class="profile-image-container">
                <img src="image/pp.jpeg" alt="Profile Image" class="profile-image" id="profile-image">
                <div class="overlay">
                    <div class="overlay-content">
                        <button onclick="uploadPhoto()">Pasang Foto</button>
                        <button onclick="changePhoto()">Ganti Foto</button>
                        <button onclick="deletePhoto()">Hapus Foto</button>
                    </div>
                </div>
            </div>

            <!-- Formulir untuk data diri -->
            <form class="profile-form" onsubmit="return false;">
                <label for="nama">Nama:</label>
                <input type="text" id="nama" name="nama" value="John Doe" disabled>
                
                <label for="no-telpon">No. Telpon:</label>
                <input type="text" id="no-telpon" name="no-telpon" value="123456789" disabled>
                
                <label for="alamat">Alamat:</label>
                <input type="text" id="alamat" name="alamat" value="Jl. Contoh No. 123" disabled>
                
                <label for="hobi">Hobi:</label>
                <input type="text" id="hobi" name="hobi" value="Membaca, Berenang" disabled>

                <button type="button" class="edit-btn" onclick="enableEdit()">Edit</button>
                <button type="submit" class="edit-btn" onclick="saveData()">Simpan</button>
            </form>
        </div>
    </section>

    <script>
        function enableEdit() {
            var inputs = document.querySelectorAll('.profile-form input');
            inputs.forEach(function(input) {
                input.disabled = false;
            });

            document.querySelector('.edit-btn').style.display = 'none';
            document.querySelector('.profile-form button[type="submit"]').style.display = 'block';
        }

        function saveData() {
            var nama = document.getElementById('nama').value;
            var noTelpon = document.getElementById('no-telpon').value;
            var alamat = document.getElementById('alamat').value;
            var hobi = document.getElementById('hobi').value;

            // Set nilai atribut value pada masing-masing input
            document.getElementById('nama').value = nama;
            document.getElementById('no-telpon').value = noTelpon;
            document.getElementById('alamat').value = alamat;
            document.getElementById('hobi').value = hobi;

            var inputs = document.querySelectorAll('.profile-form input');
            inputs.forEach(function(input) {
                input.disabled = true;
            });

            document.querySelector('.edit-btn').style.display = 'block';
            document.querySelector('.profile-form button[type="submit"]').style.display = 'none';
        }

        function uploadPhoto() {
            // Logika untuk mengunggah foto baru
            alert('Pilih foto untuk diunggah');
        }

        function changePhoto() {
            // Logika untuk mengganti foto
            alert('Pilih foto baru untuk mengganti foto profil');
        }

        function deletePhoto() {
            // Logika untuk menghapus foto
            alert('Foto profil akan dihapus');
        }
    </script>
</body>
</html>
