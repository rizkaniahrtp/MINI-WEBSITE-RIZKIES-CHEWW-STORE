<?php
    require("function.php");
    $id_produk = $_GET['id'];

    if(hapus_data($id_produk) > 0){
        echo "
            <script>
                alert('Data berhasil dihapus!');
                document.location.href = 'index.php';
            </script>
        ";
    }else{
        echo "
            <script>
                alert('Data gagal dihapus!');
                document.location.href = 'index.php';
            </script>
        ";
    }
?>
