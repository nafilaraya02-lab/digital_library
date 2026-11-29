
<?php
include 'koneksi.php';

// Proses persetujuan peminjaman
if (isset($_POST['setujui'])) {
    $id = (int) $_POST['id_loans'];

    mysqli_begin_transaction($koneksi);

    $pinjam = mysqli_query($koneksi, "
        SELECT id_buku FROM loans
        WHERE id_loans='$id' AND status='pending'
    ");

    if ($pinjam && mysqli_num_rows($pinjam) > 0) {
        $p = mysqli_fetch_assoc($pinjam);
        $id_buku = (int) $p['id_buku'];

        $stok = mysqli_query($koneksi, "
            UPDATE books
            SET available_stok = available_stok - 1
            WHERE id_buku='$id_buku' AND available_stok > 0
        ");

        if ($stok && mysqli_affected_rows($koneksi) > 0) {
            $update = mysqli_query($koneksi, "
                UPDATE loans
                SET status='borrowed'
                WHERE id_loans='$id' AND status='pending'
            ");

            if ($update && mysqli_affected_rows($koneksi) > 0) {
                mysqli_commit($koneksi);
            } else {
                mysqli_rollback($koneksi);
            }
        } else {
            mysqli_rollback($koneksi);
            echo "<script>alert('Stok buku tidak tersedia!');</script>";
        }
    } else {
        mysqli_rollback($koneksi);
    }

    header("location:pengajuan.php");
    exit;
}

// Mengambil data pengajuan
$data = mysqli_query($koneksi, "
    SELECT loans.*, users.nama_lengkap, books.judul
    FROM loans
    JOIN users ON loans.id_user = users.id_user
    JOIN books ON loans.id_buku = books.id_buku
    WHERE loans.status='pending'
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengajuan Peminjaman</title>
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
    <h2>PENGAJUAN PEMINJAMAN</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Anggota</th>
            <th>Judul Buku</th>
            <th>Tanggal Pengajuan</th>
            <th>Tenggat</th>
            <th>Status</th>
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
            <td><?= $d['tanggal_pinjam']; ?></td>
            <td><?= $d['tenggat']; ?></td>
            <td>Menunggu Persetujuan</td>
            <td>
                <form method="POST">
                    <input type="hidden" name="id_loans"
                           value="<?= $d['id_loans']; ?>">
                    <button type="submit" name="setujui"
                        onclick="return confirm('Setujui peminjaman buku ini?')">
                        Setujui
                    </button>
                </form>
            </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
            <td colspan="7">Belum ada pengajuan peminjaman.</td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
