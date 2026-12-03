<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Peminjaman</title>
    <link rel="stylesheet" href="pengajuan.css">
</head>
<body>
    <header class="top-header">
        <h2>Digital school library</h2>
    </header>
    <nav class="sub-header">
        <a href="index.php">Homepage</a>
        <a href="deskripsi.php">Detail dan Ulasan Buku</a>
        <a href="favorite.php">Buku Favorit</a>
        <a href="pengajuanPinjam.php" class="active-nav">Peminjaman</a>
        <a href="pengembalian.php">Pengembalian & Denda</a>
    </nav>

    <main class="main-content">
        <div class="toolbar-top">
            <div class="section-header">
                <h3>RIWAYAT & PENGAJUAN PEMINJAMAN SAYA</h3>
            </div>
            <button class="btn-navy" onclick="bukaModalPinjam()">Lihat Form Ajukan Peminjaman</button>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Tanggal Pinjam</th>
                        <th>Durasi Pinjam</th>
                        <th>Status</th>
                        <th>Aksi User</th>
                    </tr>
                </thead>
                <tbody id="tabelPinjamUser"></tbody>
            </table>
        </div>
    </main>
<div id="modalPinjam" class="modal-overlay">

    <div id="modalPinjam" class="modal-overlay">
        <div class="modal-box">
            <button class="close-btn" onclick="tutupModalPinjam()">✕</button>
            
            <div class="modal-cover">
                <img id="pinjamImg" src="../images/bb.jpg" alt="Cover Buku">
            </div>

            <div class="modal-info">
                <h4 id="pinjamTitle">Bahasa Pemograman Dasar</h4>
                <p>Buku karya <span id="pinjamAuthor">Penulis Perpustakaan</span></p>
                <p>Genre: <span id="pinjamGenre">Edukasi / Teknologi</span></p>
                <p>Penerbit: <span id="pinjamPublisher">Penerbit Sekolah</span></p>
                <p>Tahun terbit: <span id="pinjamYear">2024</span></p>
                <p>Jumlah halaman: <span id="pinjamPages">250 halaman</span></p>
                <p>Bahasa: <span id="pinjamLang">Indonesia</span></p>
                <p>ISBN: <span id="pinjamIsbn">978-602-000-000-0</span></p>

                <button class="btn-navy btn-full" onclick="ajukanPinjamBaru()">AJUKAN PEMINJAMAN</button>
            </div>
        </div>
    </div>

    <div id="modalEditDurasi" class="modal-overlay">
        <div class="modal-box modal-small">
            <button class="close-btn" onclick="tutupModalEdit()">✕</button>
            <form class="crud-form" onsubmit="simpanPerubahanDurasi(event)">
                <h4>Ubah Durasi Peminjaman</h4>
                <input type="hidden" id="editIdPinjam" />
                <p id="editNamaBuku" class="book-label"></p>
                <label class="form-label">Pilih Lama Peminjaman:</label>
                <select id="editDurasiHari">
                    <option value="3 Hari">3 Hari</option>
                    <option value="7 Hari">7 Hari (1 Minggu)</option>
                    <option value="14 Hari">14 Hari (2 Minggu)</option>
                </select>
                <button type="submit" class="btn-navy">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <script>
        const bukuDefault = {
            title: 'Bahasa Pemograman Dasar',
            author: 'Penulis Perpustakaan',
            genre: 'Edukasi / Teknologi',
            publisher: 'Penerbit Sekolah',
            year: '2024',
            pages: '250 halaman',
            lang: 'Indonesia',
            isbn: '978-602-000-000-0',
            img: '../images/bb.jpg'
        };

        let bukuDipinjam = JSON.parse(localStorage.getItem('buku_akan_dipinjam')) || bukuDefault;

        let riwayatUser = JSON.parse(localStorage.getItem('user_peminjaman')) || [
            {
                id: 1,
                title: 'Rindu Yang Tak Pernah Sirna',
                author: 'Tere Liye',
                tanggal: '2026-12-02',
                durasi: '7 Hari',
                status: 'Menunggu Persetujuan'
            }
        ];

        function muatInfoBuku() {
            document.getElementById('pinjamTitle').innerText = bukuDipinjam.title;
            document.getElementById('pinjamAuthor').innerText = bukuDipinjam.author || 'Penulis Perpustakaan';
            document.getElementById('pinjamGenre').innerText = bukuDipinjam.genre || 'Umum / Edukasi';
            document.getElementById('pinjamPublisher').innerText = bukuDipinjam.publisher || 'Penerbit Sekolah';
            document.getElementById('pinjamYear').innerText = bukuDipinjam.year || '2024';
            document.getElementById('pinjamPages').innerText = bukuDipinjam.pages || '250 halaman';
            document.getElementById('pinjamLang').innerText = bukuDipinjam.lang || 'Indonesia';
            document.getElementById('pinjamIsbn').innerText = bukuDipinjam.isbn || '978-602-000-000-0';

            const imgEl = document.getElementById('pinjamImg');
            imgEl.src = bukuDipinjam.img || '../images/bb.jpg';
            imgEl.onerror = function() {
                this.src = `https://placeholder.com{encodeURIComponent(bukuDipinjam.title)}`;
            };
        }

        function renderRiwayat() {
            const tbody = document.getElementById('tabelPinjamUser');
            tbody.innerHTML = '';

            if (riwayatUser.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="empty-row">Belum ada pengajuan peminjaman.</td></tr>';
                return;
            }

            riwayatUser.forEach(item => {
                tbody.innerHTML += `
                    <tr>
                        <td><strong>${item.title}</strong></td>
                        <td>${item.author}</td>
                        <td>${item.tanggal}</td>
                        <td>${item.durasi}</td>
                        <td><span class="status-pill">${item.status}</span></td>
                        <td>
                            <button class="btn-edit" onclick="bukaEditDurasi(${item.id})">Ubah Durasi</button>
                            <button class="btn-delete" onclick="batalkanPinjam(${item.id})">Batalkan</button>
                        </td>
                    </tr>
                `;
            });
        }

        function ajukanPinjamBaru() {
            const hariIni = new Date().toISOString().split('T')[0];
            riwayatUser.push({
                id: Date.now(),
                title: bukuDipinjam.title,
                author: bukuDipinjam.author || 'Penulis Perpustakaan',
                tanggal: hariIni,
                durasi: '7 Hari',
                status: 'Menunggu Persetujuan'
            });
            localStorage.setItem('user_peminjaman', JSON.stringify(riwayatUser));
            renderRiwayat();
            tutupModalPinjam();
            alert('Peminjaman buku "' + bukuDipinjam.title + '" berhasil diajukan!');
        }

        function bukaEditDurasi(id) {
            const item = riwayatUser.find(r => r.id === id);
            document.getElementById('editIdPinjam').value = item.id;
            document.getElementById('editNamaBuku').innerText = 'Buku: ' + item.title;
            document.getElementById('editDurasiHari').value = item.durasi;
            document.getElementById('modalEditDurasi').classList.add('active');
        }

        function simpanPerubahanDurasi(e) {
            e.preventDefault();
            const id = Number(document.getElementById('editIdPinjam').value);
            const idx = riwayatUser.findIndex(r => r.id === id);
            riwayatUser[idx].durasi = document.getElementById('editDurasiHari').value;

            localStorage.setItem('user_peminjaman', JSON.stringify(riwayatUser));
            renderRiwayat();
            tutupModalEdit();
        }

        function batalkanPinjam(id) {
            if (confirm('Apakah kamu yakin ingin membatalkan pengajuan peminjaman ini?')) {
                riwayatUser = riwayatUser.filter(r => r.id !== id);
                localStorage.setItem('user_peminjaman', JSON.stringify(riwayatUser));
                renderRiwayat();
            }
        }

        function bukaModalPinjam() {
            muatInfoBuku();
            document.getElementById('modalPinjam').classList.add('active');
        }

        function tutupModalPinjam() {
            document.getElementById('modalPinjam').classList.remove('active');
        }

        function tutupModalEdit() {
            document.getElementById('modalEditDurasi').classList.remove('active');
        }

        muatInfoBuku();
        renderRiwayat();
    </script>
</body>
</html>
