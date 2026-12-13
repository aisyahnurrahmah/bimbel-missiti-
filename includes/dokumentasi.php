
<?php 
include '../config/koneksi.php'; ?>
<?php
$query = "SELECT galeri.*, galeri.id
          FROM galeri
          ORDER BY galeri.id DESC";
$data = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Missiti.smr</title>
    <link rel="stylesheet" href="../assets/galeri.css">
    <link rel="stylesheet" href="../assets/mini.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <section class="galeri-sect">
        <div class="galeri-header">
            <h2>Galeri Dokumentasi Kegiatan</h2>
            <p>Momen belajar seru bersama Missiti.smr</p>
        </div>
        <div class="galeri-grid">
            <?php 
                while ($row = mysqli_fetch_assoc($data)){
            ?>
                <div class="galeri-card">
                    <h3 class="judul-galeri"><?= $row['judul']; ?></h3>
            
                    <div class="galeri-img">
                        <img src="../uploads/<?= $row['nama_file']; ?>" alt="<?= $row['judul']; ?>">
                    </div>
                
                    <div class="konten-berita">
                        <small class="tanggal">📅 <?= date('d M Y', strtotime($row['created_at'])); ?></small>
                        <p>
                            <?= strlen($row['keterangan']) > 120 ? substr($row['keterangan'], 0, 120) . '...' : $row['keterangan']; ?>
                        </p>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>
    <br>
    <br>
    <?php include 'footer.php'; ?>
</body>
</html>
