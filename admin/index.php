
<?php
include 'koneksi.php';

$buku = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM books"));
$anggota = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM users WHERE role='user'"));
$pengajuan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM loans WHERE status='pending'"));
$dipinjam = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM loans WHERE status='borrowed'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

<div class="header">
    Digital School Library
</div>

<div class="sidebar">
    <h3>ADMIN</h3>
    <a href="index.php">Dashboard</a>
    <a href="pengajuan.php">Pengajuan Peminjaman</a>
    <a href="data_buku.php">Kelola Data Buku</a>
    <a href="data_anggota.php">Data Anggota</a>
    <a href="pengembalian.php">Pengembalian</a>
    <a href="denda.php">Data Denda</a>
    <a href="logout.php">Logout</a>
</div>

<div class="content">
    <h2>SELAMAT DATANG ADMIN</h2>

    <div class="dashboard">
        <div class="card">
            Jumlah Buku
            <h2><?= $buku['total']; ?></h2>
        </div>

        <div class="card">
            Jumlah Anggota
            <h2><?= $anggota['total']; ?></h2>
        </div>

        <div class="card">
            Menunggu Persetujuan
            <h2><?= $pengajuan['total']; ?></h2>
        </div>

        <div class="card">
            Buku Dipinjam
            <h2><?= $dipinjam['total']; ?></h2>
        </div>
    </div>
</div>

</body>
</html>
