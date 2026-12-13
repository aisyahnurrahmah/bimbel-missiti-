<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';
$tingkat = "SELECT * FROM data_pendaftar";
$tampilprogram = mysqli_query($conn, $tingkat);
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
    <header>
      <a href="tambahDataSiswa.php" class="btn-input" >Input Data Siswa</a>
    </header>

    <section class="cards">
      <div class="card">
        <table>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Program</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($tampilprogram)) {
            ?>
            <tr>
                <td> <?php echo $no++; ?></td>
                <td> <?php echo $row['nama_siswa'];?></td>
                <td> <?php echo $row['program'];?></td>
                <td><?php echo $row['status']?></td>
                <td>
                    <a href="EditSiswa.php?id=<?= $row['id']?>" class="btn-edit">EDIT</a>
                </td>
            </tr>
            <?php } ?>
        </table>
      </div>
    </section>
  </div>

</body>
</html>