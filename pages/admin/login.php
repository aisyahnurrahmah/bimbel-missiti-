<?php
session_start();
include '../../config/koneksi.php';
?>

<?php
    $error = "";
    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])){
        $input = $_POST['username'];
        $password = $_POST['password'];

        //nested if untuk ngecek apakah input berupa email atau username
        if(filter_var($input, FILTER_VALIDATE_EMAIL)){
            $query = "SELECT * from users where email = '$input'";
        } else{
            $query = "SELECT * from users where username = '$input'";
        }
        $results = mysqli_query($conn, $query);

        if(mysqli_num_rows($results) > 0) {
            $row = mysqli_fetch_assoc($results);

            if(password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
                $_SESSION['username'] = $row['username'];

                // arahkan ke dashboard admin
                header("location: Dashboard.php");
                exit();
            }
            else {
                $error = "Password salah!";
            }
            } else {
                $error = "Username / email tidak ditemukan!";
            }
        }
    else{
        $error = "sampai jumpa!";
    }
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../assets/php.css">
</head>
<body>
    <div class="login-box">
        <h2>Admin Login</h2>
        <p class="subtitle">Silakan masuk untuk mengelola website</p>

        <?php if ($error != "") { ?>
        <script>
            alert("<?= $error; ?>");
        </script>
        <?php } ?>

        <form action="" method="POST">
            <label for="">Username / Email</label><br>
            <input type="text" name="username" required> <br><br>

            <label for="">Password</label> <br>
            <input type="password" name="password" required> <br><br>

            <button type="submit" name="login">Login</button>
        </form>
    </div>
</body>
</html>