<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';
$tingkat = "SELECT * FROM program";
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
      <a href="tambahProgram.php" class="btn-input">Input Program</a>
    </header>

    <section class="cards">
      <div class="card">
        <table>
            <tr>
                <th>No</th>
                <th>foto</th>
                <th>Tingkat</th>
                <th>Program</th>
                <th>Keterangan</th>
                <th>Action</th>
            </tr>

            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($tampilprogram)) {
            ?>
            <tr>
                <td> <?php echo $no++; ?></td>
                <td>
                  <img src="../../uploads/<?php echo $row['foto_program'];?>" width = "120"> 
                </td>
                <td> <?php echo $row['tingkat'];?></td>
                <td> <?php echo $row['nama_program'];?></td>
                <td> <?php echo $row['keterangan']?></td>
                <td>
                    <a href="EditProgram.php?id=<?= $row['id']?>" class="btn-edit">EDIT</a>
                    <a href="hapusProgram.php?id=<?= $row['id']?>" class="btn-hapus" onclick="return confirm('yakin ingin menghapus data ini?')">HAPUS</a>
                </td>
            </tr>
            <?php } ?>
        </table>
      </div>
    </section>
  </div>

</body>
</html>