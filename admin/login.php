<?php
session_start();

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("location:admin/index.php");
    } else {
        header("location:user/index.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Digital School Library</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

<div class="login-container">
    <div class="login-box">

        <h2>Digital School Library</h2>
        <p>Silakan login untuk melanjutkan</p>

        <?php
        if (isset($_GET['pesan'])) {
            echo "<div class='pesan'>Username atau password salah!</div>";
        }
        ?>

        <form action="proses_login.php" method="POST">

            <div class="input-group">
                <label>Username / Email</label>
                <input type="text" name="username" placeholder="Masukkan username atau email" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>

            <button type="submit" name="login">LOGIN</button>

        </form>

    </div>
</div>

</body>
</html>
