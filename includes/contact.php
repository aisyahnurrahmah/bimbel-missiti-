<?php     
        include '../config/koneksi.php'; 
        // Proses simpan ke tabel data_pendaftar lalu redirect ke WhatsApp
    if (isset($_POST['daftar'])) {
        $nama    = $_POST['nama'];
        $email   = $_POST['email'];
        $jenis_kelamin = $_POST['gender'];
        $program = $_POST['prodi'];

        $query = "INSERT INTO data_pendaftar (nama_siswa, email, jenis_kelamin, program) VALUES ('$nama', '$email', '$jenis_kelamin', '$program')";

    if (mysqli_query($conn, $query)) {
        $no_wa   = "6282343119259";
        $pesan   = "Halo Miss Isti, saya *$nama* ($jenis_kelamin) ingin mendaftar program *$program*";
        $link_wa = "https://wa.me/" . $no_wa . "?text=" . urlencode($pesan);

        header("Location:". $link_wa);
        exit();
    } else {
        echo "Gagal mendaftar: " . mysqli_error($conn);
    }
    }

    $query_program = mysqli_query($conn, "SELECT * FROM program");
?>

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

    <div class="maincontact">
        <div class="contactbox">
            <div class="info-contact">
                <h2>Contact Us🙌</h2>
                <h2>Punya pertanyaan seputar program kami? Tim kami siap membantu! 🙌</h2>
                <p class="desc-contact">
                    Lembaga bimbingan belajar yang fokus pada pengembangan diri anak-anak untuk menunjang berbagai tingkat pendidikan.
                </p>

                <div class="info-item">
                    <span class="icon">📍</span>
                    <div>
                        <strong>Alamat:</strong>
                        <p>Bukuan, Samarinda, Kalimantan Timur</p>
                    </div>
                </div>

                <div class="info-item">
                    <span class="icon">📞</span>
                     <div>
                    <strong>Whatsapp:</strong>
                    <p><a href="https://wa.me/6282343119259" target="_blank">+62 823-4311-9259</a></p>
                    </div>
                </div>

                <div class="info-item">
                    <span class="icon">📷</span>
                    <div>
                        <strong>Instagram:</strong>
                        <p><a href="https://www.instagram.com/missisti.smr/" target="_blank">Missiti.smr</a></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="formbox">
            <form action="#" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nama">Nama Lengkap : </label>
                    <input type="text" name="nama" id="nama" placeholder="Masukkan Nama Anda..." required> 
                </div>
                <div class="form-group">
                    <label for="email">email: </label>
                    <input type="email" id="email" name="email" placeholder="Masukkan Email Anda..." required>
                </div>
                <div class="form-group">
                    <label for="gender">jenis kelamin:</label> 
                    <div class="radio-gender">
                        <input type="radio" name="gender" value="laki-laki"> laki laki
                        <input type="radio" name="gender" value="perempuan"> perempuan <br>
                    </div>
                </div>
                <div class="form-group">
                    <label for="program">program: </label>
                    <select name="prodi" id="program" required>
                        <option value="" disabled selected>-- Pilih Program-- </option>
                        <?php foreach ($query_program as $program) { ?>
                            <option value="<?= $program['tingkat'] . ' - ' . $program['nama_program']; ?>">
                                <?= $program['tingkat'] . ' - ' . $program['nama_program']; ?>
                            </option>
                          <?php } ?>
                    </select>
                </div>
                
                <button type="submit" name="daftar" id="btnlogin">Daftar Sekarang!</button>
            </form>
            <p id="pesan"></p>
        </div>
    </div>

   <?php include 'footer.php'; ?>
    <script src="../assets/mini.js"></script>
</body>
</html>