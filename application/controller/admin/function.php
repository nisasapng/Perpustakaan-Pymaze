<?php
    session_start();
    $conn = mysqli_connect("localhost", "root", "", "latihan13") or die("Connect failed: %s\n". $conn -> error);

    function query($query){
        global $conn;
        $result = mysqli_query($conn, $query);
        $rows = [];
        while($row = mysqli_fetch_assoc($result)){
            $rows[] = $row;
        }
        return $rows;
    }

    function tambah($data){
        global $conn;
        $judul_buku = htmlspecialchars($data["judul_buku"]);
        $isbn = htmlspecialchars($data["isbn"]);
        $tahun = htmlspecialchars($data["tahun"]);
        $harga = htmlspecialchars($data["harga"]);
        $stok = htmlspecialchars($data["stok"]);
        $nama_publisher = htmlspecialchars($data["publisher"]);
        $nama_author = htmlspecialchars($data["author"]);
        $kategori = htmlspecialchars($data["kategori"]);

        $foto = upload();

        if(!$foto){
            return false;
        }
        $query = "INSERT INTO buku VALUES
        ('', '$judul_buku', '$foto' ,'$isbn', '$tahun', '$harga', '$stok', '$nama_publisher', '$nama_author', '$kategori')";
        
        mysqli_query($conn, $query);
        return mysqli_affected_rows($conn);
    }

    function tambah_author($data){
        global $conn;
        $nama = htmlspecialchars($data["Nama"]);
        $phone = htmlspecialchars($data["Phone"]);
        $email = htmlspecialchars($data["Email"]);

        $foto = upload();

        if(!$foto){
            return false;
        }
        $query = "INSERT INTO author VALUES
        ('',  '$foto' , '$nama', '$phone', '$email')";
        
        mysqli_query($conn, $query);
        return mysqli_affected_rows($conn);
    }

    function tambah_publisher($data){
        global $conn;
        $nama = htmlspecialchars($data["Nama"]);
        $Alamat = htmlspecialchars($data["Alamat"]);
        $Tahun = htmlspecialchars($data["Tahun"]);

        $query = "INSERT INTO publisher VALUES
        ('',  '$nama' , '$Alamat', '$Tahun')";
        
        mysqli_query($conn, $query);
        return mysqli_affected_rows($conn);
    }

    function upload(){
        
        $namaFile = $_FILES['foto']['name'];
        $ukuran = $_FILES['foto']['size'];
        $error = $_FILES['foto']['error'];
        $tmpName = $_FILES['foto']['tmp_name'];

        if($error === 4){
            echo "<script>
                alert('pilih gambar terlebih dahulu');
            </script>";
            return false;
        }

        $ekstensivalidasigambar = ['jpg', 'jpeg', 'png'];
        $ekstensigambar = explode('.', $namaFile);
        $ekstensigambar = strtolower(end($ekstensigambar));
        
        if(!in_array($ekstensigambar, $ekstensivalidasigambar)){
            echo "<script>
                alert('harus upload gambar');
            </script>";
            return false;
        }

        if($ukuran > 5000000){
            echo "<script>
                alert('ukuran gambar terlalu besar');
            </script>";
            return false;
        }

        $namaFileBaru = uniqid();
        $namaFileBaru .= '.';
        $namaFileBaru .= $ekstensigambar;

        move_uploaded_file($tmpName, 'image/' . $namaFileBaru);
        return $namaFileBaru;
    }

    function hapus($id){
        global $conn;
        mysqli_query($conn, "DELETE FROM buku WHERE id_buku = $id");
        return mysqli_affected_rows($conn);
    }

    function update($data){
        global $conn;
        $id_buku = $data["id_buku"];
        $judul_buku = htmlspecialchars($data["judul_buku"]);
        $isbn = htmlspecialchars($data["isbn"]);
        $tahun = htmlspecialchars($data["tahun"]);
        $harga = htmlspecialchars($data["harga"]);
        $stok = htmlspecialchars($data["stok"]);
        $nama_publisher = htmlspecialchars($data["nama_publisher"]);
        $nama_author = htmlspecialchars($data["nama_author"]);
        $kategori = htmlspecialchars($data["kategori"]);

        $gambarLama = htmlspecialchars($data["gambarLama"]);

        if($_FILES['foto']['error'] === 4){
            $foto = $gambarLama;
        } else {
            $foto = upload();
        }

        $query = "UPDATE buku SET
       Judul_Buku = '$judul_buku', 
       Foto = '$foto',
       ISBN = '$isbn', 
       Tahun_Terbit = '$tahun', 
       Harga = '$harga', 
       Stok = '$stok', 
       Publisher = '$nama_publisher', 
       Author = '$nama_author', 
       Kategori = '$kategori' WHERE id_buku = '$id_buku'";
        
        mysqli_query($conn, $query);
        return mysqli_affected_rows($conn);
    }

    function cari($keyword){
        $query = "SELECT * FROM buku WHERE judul_buku LIKE '%$keyword%'";
        return query($query);
    }
?>