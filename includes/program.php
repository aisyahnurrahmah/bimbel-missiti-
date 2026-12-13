<?php
include '../config/koneksi.php';

$query = "SELECT * FROM program ORDER BY id ASC";
$data  = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Missiti.smnr</title>
    <link rel="stylesheet" href="../assets/mini.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="buttonprogram">
        <button class="same-button active" data-jenjang="semua">Semua</button>
        <button class="same-button" data-jenjang="pra-sekolah">Pra Sekolah</button>
        <button class="same-button" data-jenjang="sd">SD</button>
        <button class="same-button" data-jenjang="smp">SMP</button>
        <button class="same-button" data-jenjang="sma">SMA</button>
    </div>

    <div class="program-container">
        <?php while ($row = mysqli_fetch_assoc($data)) { ?>
            <div class="card-program" data-jenjang="<?= strtolower(trim($row['tingkat'])); ?>">
                <div class="card-img">
                    <img src="../uploads/<?= $row['foto_program']; ?>" alt="<?= $row['nama_program']; ?>">
                </div>
                <div class="card-body">
                    <h3><?= $row['nama_program']; ?></h3>
                    
                    <?php
                    // Memisahkan baris pertama sebagai deskripsi <p> dan baris berikutnya sebagai list <ul class="card-include">
                    $baris = explode("\n", trim($row['keterangan']));
                    $deskripsi = array_shift($baris); // Baris ke-1 masuk ke <p>
                    ?>
                    
                    <?php if (!empty(trim($deskripsi))) { ?>
                        <p><?= htmlspecialchars(trim($deskripsi)); ?></p>
                    <?php } ?>

                    <?php if (!empty($baris)) { ?>
                        <ul class="card-include">
                            <?php foreach ($baris as $poin) {
                                $poin_bersih = ltrim(trim($poin), "•-* "); // Menghapus simbol bulat/strip manual jika ada agar tidak dobel dengan <li>
                                if (!empty($poin_bersih)) { ?>
                                    <li><?= htmlspecialchars($poin_bersih); ?></li>
                                <?php }
                            } ?>
                        </ul>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    </div>

    <?php include 'footer.php'; ?>
    <script src="../assets/mini.js"></script>
</body>
</html>