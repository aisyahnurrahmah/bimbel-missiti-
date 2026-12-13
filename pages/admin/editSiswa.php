<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';

// Ambil data siswa berdasarkan ID dari URL
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM data_pendaftar WHERE id = '$id'");
$row = mysqli_fetch_assoc($result);

// Proses update cuma untuk kolom status
if (isset($_POST['update'])) {
    $status = $_POST['status'];

    $query = "UPDATE data_pendaftar SET status = '$status' WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        header("Location: siswa.php");
        exit();
    } else {
        echo "Gagal Update Status: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Status Siswa</title>
  <link rel="stylesheet" href="../../assets/php.css">
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <div class="main-content">

    <section class="cards">
        <form action="" method="POST">
            <h3>Detail & Update Status Pendaftar</h3>
            <label>Nama Siswa</label> <br>
            <input type="text" value="<?= htmlspecialchars($row['nama_siswa']); ?>" class="input-locked" readonly> <br>
            <br>

            <?php if (isset($row['email'])) { ?>
                <label>Email</label> <br>
                <input type="text" value="<?= htmlspecialchars($row['email']); ?>" class="input-locked" readonly> <br>
                <br>
            <?php } ?>

            <?php if (isset($row['no_hp'])) { ?>
                <label>Nomor HP / WhatsApp</label> <br>
                <input type="text" value="<?= htmlspecialchars($row['no_hp']); ?>" class="input-locked" readonly> <br>
                <br>
            <?php } ?>

            <label>Program yang Dipilih</label> <br>
            <input type="text" value="<?= htmlspecialchars($row['program']); ?>" class="input-locked" readonly> <br>
            <br>

            <!-- HANYA BAGIAN INI YANG BISA DIUBAH -->
            <label for="status">Status Pendaftaran</label> <br>
            <select name="status" id="status" required>
                <option value="Pending" <?= ($row['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                <option value="Diterima" <?= ($row['status'] == 'Diterima') ? 'selected' : ''; ?>>Diterima</option>
                <option value="Aktif" <?= ($row['status'] == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                <option value="Ditolak" <?= ($row['status'] == 'Ditolak') ? 'selected' : ''; ?>>Ditolak</option>
            </select> <br>
            <br><br>

            <button type="submit" name="update">Simpan Status</button>
            <a href="siswa.php" class="btn-back">Kembali</a>
        </form>
    </section>
  </div>

</body>
</html>