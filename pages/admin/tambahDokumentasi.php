<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';
$galeri = mysqli_query($conn, "SELECT * FROM galeri");

?>
<?php 

if(isset($_POST['simpan'])){
    $judul_kegiatan = $_POST['judul'];
    $nama_foto = $_FILES['nama_file'];
    $keterangan = $_POST['keterangan'];
    $created_at = date("Y-m-d H:i:s");

    // upload foto
    $foto = $_FILES['nama_file']['name'];
    $tmp = $_FILES['nama_file']['tmp_name'];
    $folder = "../../uploads/";

    // rename file image
    $foto_baru = uniqid() . "-" . $foto;
    // opsional
    if($_FILES['nama_file']['error'] === UPLOAD_ERR_OK){
      if  (move_uploaded_file($tmp, $folder . $foto_baru)){
        // proses insert ke database
        $query = "INSERT INTO galeri (judul, keterangan, nama_file, created_at) VALUES ('$judul_kegiatan', '$keterangan', '$foto_baru', '$created_at')";

          if(mysqli_query($conn, $query)) {
            header("Location: galeri.php");
            exit();
          } else {
            echo "Gagal Insert Data ". mysqli_error($conn);
          }
      }
    } else {
      echo "Error upload ". $_FILES['nama_file']['error'];
    }
     
   

    

    
     
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="../../assets/php.css">
</head>
<body>
  <?php include 'sidebar.php'; ?>
  <div class="main-content">

    <section class="cards">
        <form action="" method="POST" enctype="multipart/form-data">
          <h3>Input Dokumentasi Kegiatan</h3>

            <label for="">Kegiatan</label> <br>
            <input type="text" name="judul" required> <br>
            <br><br><br>

            <label for="">Dokumentasi</label> <br>
            <input type="file" name="nama_file" required> <br>
            <br><br><br>
            <label for="">keterangan tambahan</label> <br>
            <textarea name="keterangan" id=""></textarea>

            <button type="submit" name="simpan">Simpan</button>
            <a href="galeri.php" class="btn-back">Kembali</a>
            
        </form>
    </section>
  </div>
</body>
</html>
