<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';
$foto = "SELECT * FROM galeri";
$tampilfoto = mysqli_query($conn, $foto);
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
      <a href="tambahDokumentasi.php" class="btn-input">Upload Dokumentasi</a>
    </header>

    <section class="cards">
      <div class="card">
        <table>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Keterangan</th>
                <th>Waktu Upload</th>
                <th>Action</th>
            </tr>

            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($tampilfoto)) {
            ?>
            <tr>
                <td> <?php echo $no++; ?></td>
                <td>
                  <img src="../../uploads/<?php echo $row['nama_file'];?>" width = "120"> 
                </td>
                <td><?php echo $row['keterangan'];?></td>
                <td> <?php echo $row['created_at'];?></td>
                <td>
                    <a href="Editgaleri.php?id=<?= $row['id']?>"class="btn-edit">EDIT</a>
                    <a href="HapusGaleri.php?id=<?= $row ['id']?>" class="btn-hapus" onclick="return confirm('yakin ingin menghapus data ini?')">HAPUS</a>
                </td>
            </tr>
            <?php } ?>
        </table>
      </div>
    </section>
  </div>

</body>
</html>