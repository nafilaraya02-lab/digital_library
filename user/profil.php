<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya</title>
    <link rel="stylesheet" href="profil.css">
</head>
<body>

<div class="container">
    <h2>Profil Saya</h2>

    <div class="profil">
        <p><b>Nama Lengkap:</b>
            <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? '') ?>
        </p>

        <p><b>Username:</b>
            <?= htmlspecialchars($_SESSION['username'] ?? '') ?>
        </p>

        <p><b>Email:</b>
            <?= htmlspecialchars($_SESSION['email'] ?? '') ?>
        </p>

        <p><b>Role:</b>
            <?= htmlspecialchars($_SESSION['role'] ?? '') ?>
        </p>
    </div>

    <a href="catalog.php">Kembali</a>
</div>

</body>
</html>
