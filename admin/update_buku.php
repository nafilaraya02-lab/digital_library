
<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM books WHERE id_buku='$id'");
$b = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $judul = $_POST['judul'];
    $author = $_POST['author'];
    $publisher = $_POST['publisher'];
    $tahun = $_POST['tahun_publikasi'];
    $isbn = $_POST['isbn'];
    $description = $_POST['description'];
    $cover = $_POST['cover'];
    $stok = $_POST['stok'];

    $dipinjam = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT COUNT(*) AS total FROM loans
        WHERE id_buku='$id' AND status='borrowed'
    "));

    $tersedia = $stok - $dipinjam['total'];

    if ($tersedia < 0) {
        echo "<script>alert('Stok tidak boleh kurang dari jumlah buku yang dipinjam!');</script>";
    } else {
        mysqli_query($koneksi, "UPDATE books SET
            judul='$judul',
            author='$author',
            publisher='$publisher',
            tahun_publikasi='$tahun',
            isbn='$isbn',
            description='$description',
            cover='$cover',
            stok='$stok',
            available_stok='$tersedia'
            WHERE id_buku='$id'");

        header("location:data_buku.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Update Buku</title>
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
    <h2>UPDATE DATA BUKU</h2>

    <form method="POST">
        <label>Judul Buku</label>
        <input type="text" name="judul" value="<?= $b['judul']; ?>" required>

        <label>Author</label>
        <input type="text" name="author" value="<?= $b['author']; ?>" required>

        <label>Publisher</label>
        <input type="text" name="publisher" value="<?= $b['publisher']; ?>">

        <label>Tahun Publikasi</label>
        <input type="number" name="tahun_publikasi" value="<?= $b['tahun_publikasi']; ?>">

        <label>ISBN</label>
        <input type="text" name="isbn" value="<?= $b['isbn']; ?>">

        <label>Deskripsi</label>
        <textarea name="description"><?= $b['description']; ?></textarea>

        <label>Cover</label>
        <input type="text" name="cover" value="<?= $b['cover']; ?>">

        <label>Stok</label>
        <input type="number" name="stok" value="<?= $b['stok']; ?>" min="0" required>

        <button type="submit" name="update">Simpan Perubahan</button>
    </form>
</div>

</body>
</html>
