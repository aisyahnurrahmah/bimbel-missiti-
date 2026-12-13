<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Missiti.smnr</title>
    <link rel="stylesheet" href="../assets/mini.css">
</head>
<body>
 <?php include 'header.php'; ?>

    <!-- bagian slide foto -->
     <div class="container-slider">
        <div class="slide">
            <div class="foto-slide">
                <img src="https://picsum.photos/id/1013/1200/500" alt="Gambar 1">
            </div>
            <div class="foto-slide">
                <img src="https://picsum.photos/id/1015/1200/500" alt="Gambar 2">
            </div>
            <div class="foto-slide">
                <img src="https://picsum.photos/id/1016/1200/500" alt="Gambar 3">
            </div>
        </div>
        <button class="nav-btn btnprev"></button>
        <button class="nav-btn btnnext"></button>
    </div>
    
    <main class="main-about">
        <div class="jdl-utama">
            <h2>Tentang Bimbel Missiti</h2>
            <p>Mitra Belajar Terpercaya untuk Tumbuh Kembang & Prestasi Anak di Samarinda.</p>
        </div>
        <div class="about-us">
            <h2>Tentang Kami</h2>
            <p>Bimbel Missiti hadir untuk memberikan pendampingan belajar yang ramah, sabar, dan terfokus pada pemahaman konsep dasar. Kami percaya setiap anak memiliki potensi dan gaya belajar unik, sehingga pendekatan yang personal adalah kunci utama keberhasilan mereka.</p>
        </div>
        <h2 class="judul-poin">Nilai Utama Kami</h2>
        <div class="poin-plus">
            <div class="poin-1">
                <div class="icon-1">🧠</div>
                <h3>Paham Konsep</h3>
                <p>Fokus pada pemahaman dasar pelajaran, bukan sekadar menghafal rumus.</p>
            </div>
            <div class="poin-1">
                <div class="icon-1">💬</div>
                <h3>Sabar & Interaktif</h3>
                <p>Pendampingan telaten yang membuat anak tidak ragu untuk bertanya.</p>
            </div>
            <div class="poin-1">
                <div class="icon-1">📈</div>
                <h3>Laporan Berkala</h3>
                <p>Orang tua selalu mendapatkan laporan perkembangan belajar anak secara rutin.</p>
            </div>
        </div>
    </main>
   <?php include 'footer.php'; ?>
    <script src="../assets/mini.js"></script>
</body>
</html>