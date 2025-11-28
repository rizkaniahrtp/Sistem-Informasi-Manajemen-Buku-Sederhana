<?php 
    require("function.php");

    $id_kategori = $_GET['id_kategori'];

    if(hapus_kategori($id_kategori) > 0){
        echo "
            <script>
                alert('Data berhasil dihapus dari database!');
                document.location.href = 'index_kategori.php';
            </script>
        ";
    }else{
        echo "
            <script>
                alert('Data gagal dihapus dari database!');
                document.location.href = 'index_kategori.php';
            </script>
        ";
    }
?>