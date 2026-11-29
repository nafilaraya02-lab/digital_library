<?php
include 'koneksi.php';

$data = mysqli_query($koneksi, "SELECT * FROM users WHERE role='user'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota</title>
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
    <h2>DATA ANGGOTA</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>Username</th>
            <th>Email</th>
            <th>Tanggal Daftar</th>
        </tr>

        <?php
        $no = 1;
        while ($d = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama_lengkap']; ?></td>
            <td><?= $d['username']; ?></td>
            <td><?= $d['email']; ?></td>
            <td><?= $d['created_at']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
