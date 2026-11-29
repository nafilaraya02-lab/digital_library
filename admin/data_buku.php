<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $kategori = $_POST['id_kategori'];
    $judul = $_POST['judul'];
    $author = $_POST['author'];
    $publisher = $_POST['publisher'];
    $tahun = $_POST['tahun_publikasi'];
    $isbn = $_POST['isbn'];
    $description = $_POST['description'];
    $cover = $_POST['cover'];
    $stok = $_POST['stok'];

    mysqli_query($koneksi, "INSERT INTO books
    (id_kategori, judul, author, publisher, tahun_publikasi, isbn, description, cover, stok, available_stok)
    VALUES
    ('$kategori', '$judul', '$author', '$publisher', '$tahun', '$isbn', '$description', '$cover', '$stok', '$stok')");

    header("location:data_buku.php");
    exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM books");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku</title>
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
    <h2>KELOLA DATA BUKU</h2>

    <form method="POST">
        <label>Kategori</label>
        <select name="id_kategori" required>
            <option value="">Pilih Kategori</option>
            <?php
            $kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
            while ($k = mysqli_fetch_assoc($kategori)) {
            ?>
                <option value="<?= $k['id_kategori']; ?>">
                    <?= $k['nama_kategori']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Judul Buku</label>
        <input type="text" name="judul" required>

        <label>Author</label>
        <input type="text" name="author" required>

        <label>Publisher</label>
        <input type="text" name="publisher">

        <label>Tahun Publikasi</label>
        <input type="number" name="tahun_publikasi">

        <label>ISBN</label>
        <input type="text" name="isbn">

        <label>Deskripsi</label>
        <textarea name="description"></textarea>

        <label>Cover</label>
        <input type="text" name="cover">

        <label>Stok</label>
        <input type="number" name="stok" min="0" required>

        <button type="submit" name="simpan">Tambah Buku</button>
    </form>

    <h3>DAFTAR BUKU</h3>

    <table>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Author</th>
            <th>Publisher</th>
            <th>Tahun</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($d = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['judul']; ?></td>
            <td><?= $d['author']; ?></td>
            <td><?= $d['publisher']; ?></td>
            <td><?= $d['tahun_publikasi']; ?></td>
            <td><?= $d['stok']; ?></td>
            <td>
                <a href="update_buku.php?id=<?= $d['id_buku']; ?>">Update</a> |
                <a href="delete_buku.php?id=<?= $d['id_buku']; ?>" onclick="return confirm('Yakin ingin menghapus buku ini?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
