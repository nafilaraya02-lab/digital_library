<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitur Deskripsi Buku</title>
    <link rel="stylesheet" href="deskripsi.css">
</head>
<body>
    <header class="top-header">
        <h2>Digital school library</h2>
    </header>
    <nav class="sub-header">
        <a href="index.php">Homepage</a>
        <a href="deskripsi.php" class="active-nav">Detail dan Ulasan Buku</a>
        <a href="favorite.php">Buku Favorit</a>
        <a href="pengajuanPinjam.php">Peminjaman</a>
        <a href="pengembalian.php">Pengembalian & Denda</a>
    </nav>

    <main class="main-content">
        <div class="toolbar-top">
            <div class="section-header">
                <h3>Pilih Buku untuk Melihat Deskripsi dan Ulasan</h3>
            </div>
        </div>

        <div id="gridKatalog" class="book-grid"></div>
    </main>

    <!-- Popup Detail Buku -->
    <div id="modalDetail" class="modal-overlay">
        <div class="modal-box">
            <button class="close-btn" onclick="tutupModal()">✕</button>

            <div class="modal-cover">
                <img id="detImg" src="" alt="Cover Buku" />
            </div>

            <div class="modal-info">
                <h4 id="detTitle"></h4>
                <p>Buku karya <span id="detAuthor"></span></p>
                <p>Genre: <span id="detGenre"></span></p>
                <p>Penerbit: <span id="detPublisher"></span></p>
                <p>Tahun terbit: <span id="detYear"></span></p>
                <p>Jumlah halaman: <span id="detPages"></span></p>
                <p>Bahasa: <span id="detLang"></span></p>
                <p>ISBN: <span id="detIsbn"></span></p>

                <div class="rating-row">
                    <span class="star">★</span> <strong id="detRating"></strong>
                </div>

                <div class="book-description">
                    <strong>Deskripsi dan Sinopsis:</strong>
                    <p id="detDesc"></p>
                </div>

                <div class="action-buttons">
                    <button class="btn-navy" onclick="pindahKePinjam()">Pinjam langsung</button>
                    <button class="btn-navy" onclick="tambahKeFavorit()">Favorit</button>
                </div>

                <!-- Form & Daftar Ulasan User -->
                <div class="book-descriptions">
                    <strong>Tulis Ulasan Kamu:</strong>
                    <form onsubmit="simpanUlasan(event)" class="review-form">
                        <input type="hidden" id="editReviewId" />
                        <input type="text" id="inputReview" placeholder="Ketik ulasanmu di sini..." required />
                        <button type="submit" class="btn-navy btn-small">Kirim</button>
                    </form>
                    <div id="listUlasan" class="review-list"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Gambar cadangan offline (SVG) agar tidak pernah error atau kedap-kedip
        const gambarCadangan = "data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://w3.org' width='200' height='300'%3E%3Crect width='100%25' height='100%25' fill='%23031527'/%3E%3Ctext x='50%25' y='50%25' fill='%23ffffff' font-family='Arial' font-size='14' text-anchor='middle'%3ECover Buku%3C/text%3E%3C/svg%3E";

        const katalogPerpus = [
            {
                id: 1,
                title: 'Rindu Yang Tak Pernah Sirna',
                author: 'Nurul Hidayati',
                genre: 'Romance, Drama',
                publisher: 'GagasMedia',
                year: '2021',
                pages: '280 halaman',
                lang: 'Indonesia',
                isbn: '978-979-780-865-5',
                rating: '4.5',
                img: '../images/c.jpg',
                desc: 'Kisah perjalanan perasaan dan kenangan yang tetap bertahan melewati jarak dan waktu.'
            },
            {
                id: 2,
                title: 'ANNE OF GREEN GABLES',
                author: 'L. M. Montgomery',
                genre: 'Classic, Drama',
                publisher: 'L. C. Page & Co.',
                year: '1908',
                pages: '320 halaman',
                lang: 'Inggris',
                isbn: '978-0-14-036741-6',
                rating: '4.7',
                img: '../images/d.jpg',
                desc: 'Petualangan Anne Shirley, gadis yatim piatu penuh imajinasi yang membawa keceriaan di Green Gables.'
            },
            {
                id: 3,
                title: 'Bahasa Pemograman Dasar',
                author: 'Tim Informatika',
                genre: 'Edukasi, Teknologi',
                publisher: 'Penerbit Sekolah',
                year: '2023',
                pages: '240 halaman',
                lang: 'Indonesia',
                isbn: '978-602-000-101-1',
                rating: '4.6',
                img: '../images/bb.jpg',
                desc: 'Panduan lengkap mempelajari logika algoritma dan dasar-dasar pemrograman untuk pemula.'
            },
            {
                id: 4,
                title: '3726 MDPL',
                author: 'Nurwina Sari',
                genre: 'Fiksi, Petualangan',
                publisher: 'Romancious',
                year: '2024',
                pages: '296 halaman',
                lang: 'Indonesia',
                isbn: '978-623-310-123-4',
                rating: '4.8',
                img: '../images/e.jpg',
                desc: 'Cerita pendakian, persahabatan, dan perjuangan meraih puncak tertinggi Gunung Rinjani.'
            }
        ];

        let bukuAktif = null;
        let dbUlasan = JSON.parse(localStorage.getItem('user_ulasan')) || [];

        function renderKatalog() {
            const grid = document.getElementById('gridKatalog');
            grid.innerHTML = '';
            katalogPerpus.forEach(buku => {
                grid.innerHTML += `
                    <div class="book-card" onclick="bukaDetail(${buku.id})">
                        <img src="${buku.img}" alt="${buku.title}" onerror="this.onerror=null; this.src='${gambarCadangan}';" />
                        <p class="book-title">${buku.title}</p>
                        <span class="badge-detail">Lihat Deskripsi</span>
                    </div>
                `;
            });
        }

        function bukaDetail(id) {
            bukuAktif = katalogPerpus.find(b => b.id === id);
            if (!bukuAktif) return;

            document.getElementById('detTitle').innerText = bukuAktif.title;
            document.getElementById('detAuthor').innerText = bukuAktif.author;
            document.getElementById('detGenre').innerText = bukuAktif.genre;
            document.getElementById('detPublisher').innerText = bukuAktif.publisher;
            document.getElementById('detYear').innerText = bukuAktif.year;
            document.getElementById('detPages').innerText = bukuAktif.pages;
            document.getElementById('detLang').innerText = bukuAktif.lang;
            document.getElementById('detIsbn').innerText = bukuAktif.isbn;
            document.getElementById('detRating').innerText = bukuAktif.rating;
            document.getElementById('detDesc').innerText = bukuAktif.desc;

            const imgEl = document.getElementById('detImg');
            imgEl.onerror = function() {
                this.onerror = null;
                this.src = gambarCadangan;
            };
            imgEl.src = bukuAktif.img;

            document.getElementById('editReviewId').value = '';
            document.getElementById('inputReview').value = '';
            renderUlasan();
            document.getElementById('modalDetail').classList.add('active');
        }

        function renderUlasan() {
            const list = document.getElementById('listUlasan');
            const ulasanBukuIni = dbUlasan.filter(u => u.bookId === bukuAktif.id);
            list.innerHTML = '';

            if (ulasanBukuIni.length === 0) {
                list.innerHTML = '<small class="empty-note">Belum ada ulasanmu</small>';
                return;
            }

            ulasanBukuIni.forEach(u => {
                list.innerHTML += `
                    <div class="review-item">
                        <span>${u.teks}</span>
                        <div class="review-actions">
                            <button type="button" class="btn-edit" onclick="editUlasan(${u.id})">Edit</button>
                            <button type="button" class="btn-delete" onclick="hapusUlasan(${u.id})">Hapus</button>
                        </div>
                    </div>
                `;
            });
        }

        function simpanUlasan(e) {
            e.preventDefault();
            const editId = document.getElementById('editReviewId').value;
            const teks = document.getElementById('inputReview').value;

            if (editId) {
                const idx = dbUlasan.findIndex(u => u.id === Number(editId));
                dbUlasan[idx].teks = teks;
            } else {
                dbUlasan.push({
                    id: Date.now(),
                    bookId: bukuAktif.id,
                    teks: teks
                });
            }

            localStorage.setItem('user_ulasan', JSON.stringify(dbUlasan));
            document.getElementById('editReviewId').value = '';
            document.getElementById('inputReview').value = '';
            renderUlasan();
        }

        function editUlasan(id) {
            const u = dbUlasan.find(item => item.id === id);
            document.getElementById('editReviewId').value = u.id;
            document.getElementById('inputReview').value = u.teks;
        }

        function hapusUlasan(id) {
            dbUlasan = dbUlasan.filter(u => u.id !== id);
            localStorage.setItem('user_ulasan', JSON.stringify(dbUlasan));
            renderUlasan();
        }
        function tambahKeFavorit() {
        let favs = JSON.parse(localStorage.getItem('user_favorit')) || [];
        if (!favs.some(f => f.title === bukuAktif.title)) {
        favs.push({
        id: Date.now(),
        title: bukuAktif.title,
        img: bukuAktif.img,
        catatan: 'Ditambahkan dari detail buku'
       });
        localStorage.setItem('user_favorit', JSON.stringify(favs));
        alert('Buku berhasil ditambahkan ke Favorit!');
        } else {
        alert('Buku ini sudah ada di Favoritmu.');
        }
        }

        function pindahKePinjam() {
        localStorage.setItem('buku_akan_dipinjam', JSON.stringify(bukuAktif));
        window.location.href = 'pengajuanPinjam.php';
       }
        function tutupModal() {
        document.getElementById('modalDetail').classList.remove('active');
      }

      const bukuDariIndex = JSON.parse(localStorage.getItem('buku_dipilih_dari_index'));
      if (bukuDariIndex) {
      let cocok = katalogPerpus.find(b => b.title.toLowerCase() === bukuDariIndex.title.toLowerCase());
      if (!cocok) {
      cocok = {
            id: Date.now(),
            title: bukuDariIndex.title,
            author: 'Penulis Perpustakaan',
            genre: 'Umum / Edukasi',
            publisher: 'Penerbit Sekolah',
            year: '2024',
            pages: '250 halaman',
            lang: 'Indonesia',
            isbn: '978-602-000-000-0',
            rating: '4.5',
            img: bukuDariIndex.img,
            desc: 'Buku koleksi Digital School Library berjudul "' + bukuDariIndex.title + '". Tersedia untuk dibaca dan dipinjam oleh siswa.'
        };
        katalogPerpus.unshift(cocok);
    }
    renderKatalog();
    bukaDetail(cocok.id);
    localStorage.removeItem('buku_dipilih_dari_index');
    } else {
    renderKatalog();
    bukaDetail(1);
    }
    </script>
</body>