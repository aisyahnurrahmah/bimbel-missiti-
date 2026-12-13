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
                <img src="../assets/missiti-1.jpeg" alt="Gambar 2">
            </div>
            <div class="foto-slide">
                <img src="https://picsum.photos/id/1016/1200/500" alt="Gambar 3">
            </div>
        </div>
        <button class="nav-btn btnprev"></button>
        <button class="nav-btn btnnext"></button>
    </div>
    <!-- Main Content  -->
    <main class="home-wrap">
    
        <section class="home-welcome">
            <h1>Mendampingi Tumbuh Kembang & Prestasi Belajar Anak</h1>
            <p>Bimbingan belajar interaktif, sabar, dan fokus pada pemahaman konsep untuk tingkat Pra Sekolah hingga SMA di Samarinda.</p>
            <a href="contact.php" class="btn-primary">Daftar Sekarang &rarr;</a>
        </section>

        <section class="intro-section">
            <div class="section-container">
                <h2>Selamat Datang di Bimbel Missiti</h2>
                <p>
                    Bimbel Missiti hadir sebagai mitra belajar terpercaya bagi orang tua dalam mendampingi putra-putrinya. 
                    Kami percaya setiap anak memiliki potensi dan gaya belajar yang unik. Dengan metode bimbingan yang ramah, 
                    sabar, dan menyenangkan, kami siap membantu siswa memahami pelajaran sekolah dengan percaya diri.
                </p>
            </div>
        </section>

        <section class="grid-section">
            <div class="section-container">
                <h2 class="section-title">Mengapa Memilih Bimbel Missiti?</h2>
                <div class="fitur-grid">
                    <div class="fitur-card">
                        <div class="fitur-icon">🎓</div>
                        <h3>Pengajar Sabar & Telaten</h3>
                        <p>Pembimbing yang memahami karakter dan pendekatan belajar tiap siswa.</p>
                    </div>
                    <div class="fitur-card">
                        <div class="feature-icon">👥</div>
                        <h3>Kelas Kecil & Eksklusif</h3>
                        <p>Jumlah siswa dibatasi agar interaksi dan perhatian guru tetap maksimal.</p>
                    </div>
                    <div class="fitur-card">
                        <div class="fitur-icon">📝</div>
                        <h3>Evaluasi Berkala</h3>
                        <p>Laporan perkembangan belajar siswa disampaikan secara rutin kepada orang tua.</p>
                    </div>
                    <div class="fitur-card">
                        <div class="fitur-icon">🏡</div>
                        <h3>Suasana Belajar Nyaman</h3>
                        <p>Lingkungan belajar yang bersih, kondusif, dan mendukung konsentrasi anak.</p>
                    </div>
                </div>
            </div>
        </section>

       
    </main>
  <?php include 'footer.php'; ?>
    <script src="../assets/mini.js"></script>
</body>
</html>