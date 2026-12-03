<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <header class="top-header">
        <h2>Digital School Library</h2>
    </header>
    <nav class="sub-header">
        <a href="index.php" class="active-nav">Homepage</a>
        <a href="deskripsi.php">Detail dan Ulasan Buku</a>
        <a href="favorite.php">Buku Favorit</a>
        <a href="pengajuanPinjam.php">Peminjaman</a>
        <a href="pengembalian.php">Pengembalian & Denda</a>
    </nav>

    <main class="main-content">
        <div class="search-container">
            <a href="#" class="btn-search">
                <img src="../images/searchBar.png" alt="search icon">
                <span>Cari judul, penulis, kode buku...</span>
            </a>
        </div>

        <div class="book-grid">
            <div class="book-card" onclick="bukaDeskripsi('Bahasa Pemograman Dasar', '../images/bb.jpg')">
                <img src="../images/bb.jpg" alt="book-cover">
                <h3>Bahasa Pemograman Dasar</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('Pemograman Pyton', '../images/a.jpg')">
                <img src="../images/a.jpg" alt="book-cover">
                <h3>Pemograman Pyton</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('Menguasai Pemograman', '../images/ff.jpg')">
                <img src="../images/ff.jpg" alt="book-cover">
                <h3>Menguasai Pemograman</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('Fisika Modern', '../images/qq.jpg')">
                <img src="../images/qq.jpg" alt="book-cover">
                <h3>Fisika Modern</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('Rindu Yang Tak Pernah sirna', '../images/c.jpg')">
                <img src="../images/c.jpg" alt="book-cover">
                <h3>Rindu Yang Tak Pernah sirna</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('ANNE OF GREEN GABLES', '../images/d.jpg')">
                <img src="../images/d.jpg" alt="book-cover">
                <h3>ANNE OF GREEN GABLES</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('Basic Of ENGLISH Grammar', '../images/ss.jpg')">
                <img src="../images/ss.jpg" alt="book-cover">
                <h3>Basic Of ENGLISH Grammar</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('Buku Ajar Aritmatika', '../images/bb.jpg')">
                <img src="../images/bb.jpg" alt="book-cover">
                <h3>Buku Ajar Aritmatika</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('3726 MDPL', '../images/e.jpg')">
                <img src="../images/e.jpg" alt="book-cover">
                <h3>3726 MDPL</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('MATAHARI', '../images/f.jpg')">
                <img src="../images/f.jpg" alt="book-cover">
                <h3>MATAHARI</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('IncagnitO', '../images/j.jpg')">
                <img src="../images/j.jpg" alt="book-cover">
                <h3>IncagnitO</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('The JUMBIES', '../images/h.jpg')">
                <img src="../images/h.jpg" alt="book-cover">
                <h3>The JUMBIES</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('AND THEN THERE WERE NONE', '../images/i.jpg')">
                <img src="../images/i.jpg" alt="book-cover">
                <h3>AND THEN THERE WERE NONE</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('THE SEVEN DIALS MYSTERY', '../images/j.jpg')">
                <img src="../images/j.jpg" alt="book-cover">
                <h3>THE SEVEN DIALS MYSTERY</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('MURDER AT MIDNIGHT MANSION', '../images/k.jpg')">
                <img src="../images/k.jpg" alt="book-cover">
                <h3>MURDER AT MIDNIGHT MANSION</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('Misteri Kota Penari Topeng', '../images/l.jpg')">
                <img src="../images/l.jpg" alt="book-cover">
                <h3>Misteri Kota Penari Topeng</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('THE LAST CASE', '../images/m.jpg')">
                <img src="../images/m.jpg" alt="book-cover">
                <h3>THE LAST CASE</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('Misteri Kota Tua', '../images/n.jpg')">
                <img src="../images/n.jpg" alt="book-cover">
                <h3>Misteri Kota Tua</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('MARMUT MERAH JAMBU', '../images/o.jpg')">
                <img src="../images/o.jpg" alt="book-cover">
                <h3>MARMUT MERAH JAMBU</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('MARIPOSA', '../images/p.jpg')">
                <img src="../images/p.jpg" alt="book-cover">
                <h3>MARIPOSA</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('KOS PAK RADEN', '../images/q.jpg')">
                <img src="../images/q.jpg" alt="book-cover">
                <h3>KOS PAK RADEN</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('KISAH TANAH JAWA', '../images/r.jpg')">
                <img src="../images/r.jpg" alt="book-cover">
                <h3>KISAH TANAH JAWA</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('Dracula', '../images/s.jpg')">
                <img src="../images/s.jpg" alt="book-cover">
                <h3>Dracula</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('THE HEAVENLY GLORY', '../images/t.jpg')">
                <img src="../images/t.jpg" alt="book-cover">
                <h3>THE HEAVENLY GLORY</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('Kita & Waktu', '../images/u.jpg')">
                <img src="../images/u.jpg" alt="book cover">
                <h3>Kita & Waktu</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('Lovers By The Sea', '../images/v.jpg')">
                <img src="../images/v.jpg" alt="book cover">
                <h3>Lovers By The Sea</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('LOVE IS A CHOICE', '../images/w.jpg')">
                <img src="../images/w.jpg" alt="book cover">
                <h3>LOVE IS A CHOICE</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('DIBALIK TRAGEDI 1965', '../images/y.jpg')">
                <img src="../images/y.jpg" alt="book cover">
                <h3>DIBALIK TRAGEDI 1965</h3>
                <span class="badge-status">Tersedia</span>
            </div>
            <div class="book-card" onclick="bukaDeskripsi('Roro Mendut', '../images/z.jpg')">
                <img src="../images/z.jpg" alt="book cover">
                <h3>Roro Mendut</h3>
                <span class="badge-status">Tersedia</span>
            </div>
        </div>
    </main>

    <script>
        function bukaDeskripsi(judul, gambar) {
            localStorage.setItem('buku_dipilih_dari_index', JSON.stringify({
                title: judul,
                img: gambar
            }));
            window.location.href = 'deskripsi.php';
        }
    </script>
</body>
</html>
