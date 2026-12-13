<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';

// Hitung jumlah data dari masing-masing tabel
$jml_program = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM program"))['total'];
$jml_siswa   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM data_pendaftar"))['total'];
$jml_galeri  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM galeri"))['total'];

// Hitung khusus siswa yang statusnya masih Pending (butuh tindakan admin)
$jml_pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM data_pendaftar WHERE status = 'Pending'"))['total'];

// Ambil 5 pendaftar terbaru untuk ditampilkan di ringkasan dashboard
$pendaftar_terbaru = mysqli_query($conn, "SELECT * FROM data_pendaftar ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Missisti.smr</title>
  <link rel="stylesheet" href="../../assets/php.css">
</head>
<body>

 <?php include 'sidebar.php'; ?>

  <div class="main-content">
    <header>
      <h1>Selamat Datang di Dashboard Admin Bimbel Missisti.smr</h1>
      <a href="../../includes/home.php" target="_blank" class="btn-input">Lihat Website</a>
    </header>

    <!-- Kartu Statistik Dinamis -->
    <section class="cards">
      <div class="card">
        <h3>Total Program</h3>
        <p><?= $jml_program; ?></p>
      </div>

      <div class="card">
        <h3>Total Pendaftar</h3>
        <p><?= $jml_siswa; ?></p>
      </div>

      <div class="card">
        <h3>Menunggu Konfirmasi</h3>
        <p style="color: #f39c12;"><?= $jml_pending; ?></p>
      </div>

      <div class="card">
        <h3>Foto Dokumentasi</h3>
        <p><?= $jml_galeri; ?></p>
      </div>
    </section>

    <!-- Tabel Ringkasan Pendaftar Terbaru -->
    <div class="card" style="margin-top: 25px; text-align: left;">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
        <h3 style="margin: 0;">Pendaftar Terbaru</h3>
        <a href="siswa.php" class="btn-edit">Lihat Semua Siswa</a>
      </div>

      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Program</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          while ($row = mysqli_fetch_assoc($pendaftar_terbaru)) {
          ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nama_siswa']); ?></td>
            <td><?= htmlspecialchars($row['program']); ?></td>
            <td><?= htmlspecialchars($row['status']); ?></td>
            <td>
              <a href="EditSiswa.php?id=<?= $row['id']; ?>" class="btn-edit">Edit Status</a>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>

  </div>

</body>
</html>