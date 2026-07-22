<?php
session_start();
include "koneksi.php";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi,
    "SELECT * FROM users
    WHERE username='$username'
    AND password='$password'");

    $cek = mysqli_num_rows($query);

    if($cek > 0){

        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;

        header("Location: dashbord.php");
        exit();

    } else {

        echo "<script>
        alert('Username atau Password Salah!');
        </script>";

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Admin - Fitshop House</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="login-box">
    <h1>FITSHOP HOUSE</h1>
    <h3>Administrator Panel</h3>

    <form action="" method="POST">

        <label>Username</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit" name="login">Login</button>

    </form>

</div>

</body>
</html>