<?php
    include 'config/koneksi.php';

    $username = "admin";
    $email = "admin@gmail.com";
    $password = password_hash("123456", PASSWORD_DEFAULT);
    $nama_lengkap = "admin missiti";

    $query = "INSERT INTO users (username, email, password, nama_lengkap)
                VALUES ('$username', '$email', '$password', '$nama_lengkap')";
    
    if(mysqli_query($conn, $query)){
        echo "akun admin berhasil dibuat";
    }

    else {
        echo "gagal membuat akun:". mysqli_error($conn);
    }

?>