<?php
$servername = "localhost";
$database = "missiti_smr";
$username = "root";
$password = "";

// membuat koneksi 
$conn = mysqli_connect($servername, $username, $password, $database);

// cek koneksi
if(!$conn){
    die("koneksi gagal:". mysqli_connect_error());
}


?>