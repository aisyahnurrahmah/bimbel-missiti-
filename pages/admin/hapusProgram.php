<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $query = "DELETE FROM program WHERE id = '$id'";
    if(mysqli_query($conn, $query)){
       echo "<script>
        alert('Data Program Berhasil dihapus');
        window.location.href='program.php';
       </script>";
    } else {
         echo "<script>
            alert('Data Program Gagal dihapus');
            window.location.href='program.php';
        </script>";
    }
} else {
     echo "<script>
        alert('ID Program Tidak ditemukan');
        window.location.href='program.php';
       </script>";
}
?>