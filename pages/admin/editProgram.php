<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';

// Ambil data program berdasarkan id dari URL
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM program WHERE id = '$id'");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $tingkat_program = $_POST['tingkat'];
    $nama_program    = $_POST['nama_program'];
    $keterangan      = $_POST['keterangan'];

    // Cek apakah admin memilih foto baru atau tidak
    if ($_FILES['foto_program']['error'] === UPLOAD_ERR_OK) {
        $foto   = $_FILES['foto_program']['name'];
        $tmp    = $_FILES['foto_program']['tmp_name'];
        $folder = "../../uploads/";

        $foto_baru = uniqid() . "-" . $foto;

        if (move_uploaded_file($tmp, $folder . $foto_baru)) {
            // Hapus foto lama dari folder uploads jika ada
            if (!empty($row['foto_program']) && file_exists($folder . $row['foto_program'])) {
                unlink($folder . $row['foto_program']);
            }

            $query = "UPDATE program SET 
                      foto_program = '$foto_baru',
                      tingkat      = '$tingkat_program',
                      nama_program = '$nama_program',
                      keterangan   = '$keterangan'
                      WHERE id = '$id'";
        } else {
            echo "Gagal mengupload foto baru.";
            exit();
        }
    } else {
        // Jika tidak ganti foto, update data teksnya saja
        $query = "UPDATE program SET 
                  tingkat      = '$tingkat_program',
                  nama_program = '$nama_program',
                  keterangan   = '$keterangan'
                  WHERE id = '$id'";
    }

    if (mysqli_query($conn, $query)) {
        header("Location: program.php");
        exit();
    } else {
        echo "Gagal Update Data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Program - Dashboard Admin</title>
  <link rel="stylesheet" href="../../assets/php.css">
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <div class="main-content">

    <section class="cards">
        <form action="" method="POST" enctype="multipart/form-data">
            <h3>Update Data Program</h3>
            <label for="">Foto Program</label> <br>
            <?php if (!empty($row['foto_program'])) { ?>
                <img src="../../uploads/<?= $row['foto_program']; ?>" width="120" style="margin: 8px 0; display: block; border-radius: 6px;">
            <?php } ?>
            <input type="file" name="foto_program"> <br>
            <br><br>

            <label for="">Tingkat</label> <br>        
            <select name="tingkat">
                <option value="">-- Pilih Tingkat --</option>
                <option value="Semua" <?= ($row['tingkat'] == 'Semua') ? 'selected' : ''; ?>>Semua</option>
                <option value="pra-sekolah" <?= ($row['tingkat'] == 'pra-sekolah') ? 'selected' : ''; ?>>Pra-Sekolah</option>
                <option value="SD" <?= ($row['tingkat'] == 'SD') ? 'selected' : ''; ?>>SD</option>
                <option value="SMP" <?= ($row['tingkat'] == 'SMP') ? 'selected' : ''; ?>>SMP</option>
                <option value="SMA" <?= ($row['tingkat'] == 'SMA') ? 'selected' : ''; ?>>SMA</option>
            </select> <br>
            <br><br>

            <label for="">Nama Program</label> <br>
            <input type="text" name="nama_program" value="<?= $row['nama_program']; ?>"> <br>
            <br><br>

            <label for="">Keterangan Tambahan</label> <br>
            <textarea name="keterangan"><?= $row['keterangan']; ?></textarea> <br>
            <br><br>

            <button type="submit" name="update">Simpan Perubahan</button>
            <a href="program.php" class="btn-back">Kembali</a>
        </form>
    </section>
  </div>

</body>
</html>