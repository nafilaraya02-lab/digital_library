
<?php
include 'koneksi.php';

// Proses pembayaran denda
if (isset($_POST['bayar'])) {
    $id = (int) $_POST['id_denda'];

    mysqli_query($koneksi, "
        UPDATE fines
        SET status='Lunas', paid_at=NOW()
        WHERE id_denda='$id' AND status='Belum Dibayar'
    ");

    header("location:denda.php");
    exit;
}

// Mengambil data denda
$data = mysqli_query($koneksi, "
    SELECT fines.*, users.nama_lengkap, books.judul
    FROM fines
    JOIN loans ON fines.id_loans = loans.id_loans
    JOIN users ON loans.id_user = users.id_user
    JOIN books ON loans.id_buku = books.id_buku
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Denda</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

<div class="header">Digital School Library</div>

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
    <h2>DATA DENDA</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Anggota</th>
            <th>Judul Buku</th>
            <th>Total Denda</th>
            <th>Status</th>
            <th>Tanggal Bayar</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        if ($data && mysqli_num_rows($data) > 0) {
            while ($d = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($d['nama_lengkap']); ?></td>
            <td><?= htmlspecialchars($d['judul']); ?></td>
            <td>Rp <?= number_format($d['total'], 0, ',', '.'); ?></td>
            <td><?= htmlspecialchars($d['status']); ?></td>
            <td><?= $d['paid_at'] ? $d['paid_at'] : '-'; ?></td>
            <td>
                <?php if ($d['status'] == 'Belum Dibayar') { ?>
                    <form method="POST">
                        <input type="hidden" name="id_denda"
                               value="<?= $d['id_denda']; ?>">
                        <button type="submit" name="bayar"
                            onclick="return confirm('Konfirmasi pembayaran denda?')">
                            Bayar
                        </button>
                    </form>
                <?php } else { ?>
                    -
                <?php } ?>
            </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
            <td colspan="7">Belum ada data denda.</td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
