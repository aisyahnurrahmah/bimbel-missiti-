<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $query = "DELETE FROM galeri WHERE id = '$id'";
    if(mysqli_query($conn, $query)){
       echo "<script>
        alert('Foto Berhasil dihapus');
        window.location.href='galeri.php';
       </script>";
    } else {
         echo "<script>
            alert('Foto Gagal dihapus');
            window.location.href='galeri.php';
        </script>";
    }
} else {
     echo "<script>
        alert('ID Foto Tidak ditemukan');
        window.location.href='galeri.php';
       </script>";
}
?>