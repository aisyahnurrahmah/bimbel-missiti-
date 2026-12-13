<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $tingkat_program = $_POST['tingkat'];
    $nama_program    = $_POST['nama_program'];
    $keterangan      = $_POST['keterangan'];

    // upload foto
    $foto   = $_FILES['foto_program']['name'];
    $tmp    = $_FILES['foto_program']['tmp_name'];
    $folder = "../../uploads/";

    // rename file image
    $foto_baru = uniqid() . "-" . $foto;

    if ($_FILES['foto_program']['error'] === UPLOAD_ERR_OK) {
        if (move_uploaded_file($tmp, $folder . $foto_baru)) {
            // proses insert ke database
            $query = "INSERT INTO program (foto_program, tingkat, nama_program, keterangan) 
                      VALUES ('$foto_baru', '$tingkat_program', '$nama_program', '$keterangan')";

            if (mysqli_query($conn, $query)) {
                header("Location: program.php");
                exit();
            } else {
                echo "Gagal Insert Data: " . mysqli_error($conn);
            }
        } else {
            echo "Gagal memindahkan foto ke folder uploads.";
        }
    } else {
        echo "Error upload: " . $_FILES['foto_program']['error'];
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
            <h3>Input Dokumentasi Baru</h3>
            <label for="">Foto Program</label> <br>
            <input type="file" name="foto_program" required> <br>
            <br><br>

            <label for="">Tingkat</label> <br>        
            <select name="tingkat" required>
                <option value="">-- Pilih Tingkat --</option>
                <option value="Semua">Semua</option>
                <option value="pra-sekolah">Pra-Sekolah</option>
                <option value="SD">SD</option>
                <option value="SMP">SMP</option>
                <option value="SMA">SMA</option>
            </select> <br>
            <br><br>

            <label for="">Nama Program</label> <br>
            <input type="text" name="nama_program" required> <br>
            <br><br>

            <label for="">Keterangan Tambahan</label> <br>
            <textarea name="keterangan"></textarea> <br>
            <br><br>

            <button type="submit" name="simpan">Simpan</button>
            <a href="program.php" class="btn-back">Kembali</a>
        </form>
    </section>
  </div>

</body>
</html>