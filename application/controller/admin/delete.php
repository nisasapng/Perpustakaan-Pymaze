<?php
    require 'function.php';
    $id_buku = $_GET["id"];
    if( hapus($id_buku) > 0){
        echo "
            <script>
                alert('Data berhasil dihapus!');
                document.location.href = 'dashboard.php';
            </script>
        ";
    } else {
        echo "<script>
        alert('Data gagal dihapus!');
        document.location.href = 'dashboard.php';
        </script>
        ";
    }
?>