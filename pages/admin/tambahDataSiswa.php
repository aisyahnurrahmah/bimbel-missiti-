<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';

// Ambil daftar program untuk dropdown
$query_program = mysqli_query($conn, "SELECT * FROM program ORDER BY tingkat ASC, nama_program ASC");

if (isset($_POST['simpan'])) {
    $nama_siswa = $_POST['nama_siswa'];
    $program =  $_POST['program'];
    $status = $_POST['status'];

    $query = "INSERT INTO data_pendaftar (nama_siswa, program, status) 
              VALUES ('$nama_siswa', '$program', '$status')";

    if (mysqli_query($conn, $query)) {
        header("Location: siswa.php");
        exit();
    } else {
        echo "Gagal Menyimpan Data: " . mysqli_error($conn);
    }
}
// Ambil daftar pilihan ENUM dari kolom status di tabel data_pendaftar
$query_status = mysqli_query($conn, "SHOW COLUMNS FROM data_pendaftar LIKE 'status'");
$row_status   = mysqli_fetch_assoc($query_status);

// Ubah teks "enum('pending','aktif','non aktif')" menjadi array ['pending', 'aktif', 'non aktif']
$daftar_status = explode("','", preg_replace("/(enum|set)\('(.+?)'\)/", "\\2", $row_status['Type']));
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Data Siswa - Admin</title>
  <link rel="stylesheet" href="../../assets/php.css">
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <div class="main-content">
    <section class="cards">
        <form action="" method="POST">
            <h3>Input Data Siswa Baru</h3>

            <label>Nama Siswa</label> <br>
            <input type="text" name="nama_siswa" required> <br><br>

            <label>Email</label> <br>
            <input type="email" name="email" required> <br><br>

            <label>Jenis Kelamin</label> <br>
            <select name="jenis_kelamin" required>
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="laki-laki">Laki-laki</option>
                <option value="perempuan">Perempuan</option>
            </select> <br><br>

            <label>Program</label> <br>
            <select name="program" required>
                <option value="">-- Pilih Program --</option>
                <?php foreach ($query_program as $program ) {?>
                    <option value="<?= $program['tingkat'] . ' - ' . $program['nama_program']; ?>">
                        <?= $program['tingkat'] . ' - ' . $program['nama_program']; ?>
                    </option>
                <?php } ?>
            </select> <br><br>

            <label>Status</label>
            <select name="status" required>
                <?php foreach ($daftar_status as $status) { ?>
                    <option value="<?= $status; ?>" <?= ($status == 'pending') ? 'selected' : ''; ?>>
                        <?= $status; ?>
                    </option>
                <?php } ?>
            </select>

            <button type="submit" name="simpan">Simpan</button>
            <a href="siswa.php" class="btn-back">Kembali</a>
        </form>
    </section>
  </div>

</body>
</html>