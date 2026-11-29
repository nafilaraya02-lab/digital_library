
<?php
include 'koneksi.php';

// Proses pengembalian buku
if (isset($_POST['kembalikan'])) {
    $id = (int) $_POST['id_loans'];

    mysqli_begin_transaction($koneksi);

    // Mengambil data peminjaman
    $pinjam = mysqli_query($koneksi, "
        SELECT id_buku, tenggat,
        GREATEST(DATEDIFF(CURDATE(), tenggat), 0) AS terlambat
        FROM loans
        WHERE id_loans='$id' AND status='borrowed'
    ");

    if ($pinjam && mysqli_num_rows($pinjam) > 0) {
        $d = mysqli_fetch_assoc($pinjam);
        $id_buku = (int) $d['id_buku'];
        $hari = (int) $d['terlambat'];
        $total_denda = $hari * 500;

        // Mengubah status peminjaman
        $update = mysqli_query($koneksi, "
            UPDATE loans
            SET status='returned', tanggal_kembali=CURDATE()
            WHERE id_loans='$id' AND status='borrowed'
        ");

        // Menambah stok buku
        if ($update && mysqli_affected_rows($koneksi) > 0) {
            $stok = mysqli_query($koneksi, "
                UPDATE books
                SET available_stok = available_stok + 1
                WHERE id_buku='$id_buku'
            ");

            if ($stok) {
                // Menyimpan denda jika terlambat
                if ($total_denda > 0) {
                    $denda = mysqli_query($koneksi, "
                        INSERT INTO fines (id_loans, total, status, paid_at)
                        VALUES ('$id', '$total_denda', 'Belum Dibayar', NULL)
                    ");

                    if (!$denda) {
                        mysqli_rollback($koneksi);
                        die('Gagal menyimpan denda: ' . mysqli_error($koneksi));
                    }
                }

                mysqli_commit($koneksi);
                echo "<script>alert('Buku berhasil dikembalikan. Denda: Rp "
                    . number_format($total_denda, 0, ',', '.')
                    . "'); window.location='pengembalian.php';</script>";
                exit;
            }
        }
    }

    mysqli_rollback($koneksi);
    echo "<script>alert('Pengembalian gagal diproses.'); window.location='pengembalian.php';</script>";
    exit;
}

// Mengambil data buku yang sedang dipinjam
$data = mysqli_query($koneksi, "
    SELECT loans.*, users.nama_lengkap, books.judul
    FROM loans
    JOIN users ON loans.id_user = users.id_user
    JOIN books ON loans.id_buku = books.id_buku
    WHERE loans.status='borrowed'
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengembalian</title>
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
    <h2>DATA PENGEMBALIAN</h2>
    <p>Denda keterlambatan: Rp500 per hari.</p>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Anggota</th>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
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
            <td>Sedang Dipinjam</td>
            <td>
                <form method="POST">
                    <input type="hidden" name="id_loans"
                           value="<?= $d['id_loans']; ?>">
                    <button type="submit" name="kembalikan"
                        onclick="return confirm('Konfirmasi buku sudah dikembalikan?')">
                        Konfirmasi Pengembalian
                    </button>
                </form>
            </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
            <td colspan="7">Belum ada buku yang sedang dipinjam.</td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
