<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';
$id = $_GET['id'];
$berita = mysqli_query($conn, "SELECT * FROM berita WHERE id_berita = '$id'");
$data = mysqli_fetch_assoc($berita);

$kategori = mysqli_query($conn, "SELECT * FROM kategori");

// cek apa ada foto baru di unggah
if (isset($_POST['update'])){
    $id_kategori = $_POST['id_kategori'];
    $judul_berita = $_POST['judul_berita'];
    $isi_berita = $_POST['isi_berita'];
    $tanggal_berita = $_POST['tanggal_berita'];

    if($_FILES['foto_berita']['name'] != ""){
        $foto = $_FILES['foto_berita']['name'];
        $tmp = $_FILES['foto_berita']['tmp_name'];
        $folder = "../../uploads/";
        $foto_baru = uniqid() . "-" . $foto;

        // Hapus foto lama jika ada
        if(file_exists($folder. $data['foto_berita'])){
            unlink($folder . $data['foto_berita']);
        }
        move_uploaded_file($tmp, $folder . $foto_baru);
    } else {
        $foto_baru = $data['foto_berita'];
    }

    $query = "UPDATE berita SET
            id_kategori = '$id_kategori',
            judul_berita  = '$judul_berita',
            isi_berita = '$isi_berita',
            foto_berita = '$foto_baru'
            WHERE id_berita = '$id'";
    
    if(mysqli_query($conn, $query)) {
        header("Location: berita.php");
        exit();
    } else {
        echo "Gagal Insert Data ". mysqli_error($conn);
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="../../assets/admin/adminStyles.css">
</head>
<body>

 <?php include 'sidebar.php'; ?>

  <div class="main-content">
    <header>
        <h2><?= $data['judul_berita'] ?></h2>
       
    </header>

    <section class="cards">
        <form action="" method="POST" enctype="multipart/form-data">
            <h3>Update Detail Dokumentasi</h3>
            <label for="">Nama Kategori</label>
            <br>
            <select name="id_kategori" id="">
                <?php while ($row = mysqli_fetch_assoc($kategori)) { ?> 
                    <option value="<?= $row['id_kategori'] ?>"
                    <?= ($row['id_kategori'] == $data['id_kategori']) ? 'selected' : '' ?>
                    ><?= $row['nama_kategori'] ?></option>
                <?php } ?>
            </select> <br> <br>

            <label for="">Judul Berita</label> <br>
            <input type="text" name="judul_berita" value="<?= $data['judul_berita'] ?>" required> <br> <br>
            
            <label for="">Tanggal Berita</label> <br>
            <input type="date" name="tanggal_berita" value="<?= $data['tanggal_berita'] ?>"> <br>

            <label for="">Isi Berita</label> <br>
            <textarea name="isi_berita" id=""><?= $data['judul_berita'] ?></textarea> <br>

            <?php if($data['foto_berita']) { ?>
                <img src="../../uploads/<?= $data['foto_berita'] ?>" width="100">
            <?php } ?>
            <label for="">Foto Berita</label> <br>
            <input type="file" name="foto_berita" > <br>

            <button type="submit" name="update">Simpan</button>
            <a href="galeri.php" class="btn-back">kembali</a>
        </form>
    </section>
  </div>

</body>
</html>