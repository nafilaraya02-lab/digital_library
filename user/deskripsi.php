<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitur Deskripsi Buku</title>
</head>
<body>
    <header class="top-header">
        <h2>Digital School Library</h2>
    </header>
    <nav class="sub-header">
        <a href="deskripsi.php" class="active-nav">Detail dan Ulasan Buku</a>
        <a href=""></a>
        <a href=""></a>
    </nav>
    <main class="main-content">
        <div class="toolbar-top">
            <div class="section-header">
                <h3>Pilih Buku untuk Melihat Deskripsi dan Ulasan</h3>
            </div>
        </div>

        <div id="gridKatalog" class="book-grid"></div>
    </main>

    <div id="modalDetail" class="modal-overlay">
        <div class="modal-box">
            <button class="close-btn" onclick="tutupModal()">X</button>

            <div class="modal-cover">
                <img id="detImg" src="" alt="Cover Buku">
            </div>

            <div class="modal-info">
                <h4 id="detTitle"></h4>
                <p>Buku Karya <span id="detAuthor"></span></p>
                <p>Genre: <span id="detGenre"></span></p>
                <p>Penerebit: <span id="detPublisher"></span></p>
                <p>Tahun terbit: <span id="detYear"></span></p>
                <p>Jumlah halaman: <span id="detPages"></span></p>
                <p>Bahasa: <span id="detLang"></span></p>
                <p>ISBN: <span id="detIsbn"></span></p>

                <div class="rating-row">
                    <span class="star">★</span> <strong id="detRating"></strong>
                </div>

                <div class="book-description">
                    <strong>Deskripsi dan Sinopsis</strong>
                    <p id="detDesc"></p>
                </div>

                <div class="action-buttons" style="margin-top: 12px;">
                    <button class="btn-navy" onclick="pindahPinjam()">Pinjam langsung</button>
                    <button class="btn-navy" onclick="tambahKefavorit()">Favorit</button>
                </div>

                <div class="book-descriptions" style="margin-top: 12px;">
                    <strong>Tulis Ulasan Kamu:</strong>
                    <form onsubmit="simpanUlasan(event)" style="display:flex; gap:6px; margin-top:6px">
                        <input type="hidden" id="editReviesId">
                        <input type="text" id="editReviewId">
                        <button type="submit" class="btn-navy" style="padding:5px 10px;">Kirim</button>
                    </form>
                    <div id="listUlasan" style="margin-top:8px"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const katalogPerpus = [
            {
                id: 1,
                title: 'Anne of Green Gables',
                author: 'L. M. Montgomery',
                genre: 'Klasik, Drama',
                publisher: 'Sweet Cherry Publishing',
                year: '2018	',
                pages: '384',
                lang: 'Inggris',
                isbn: '9781782264439',
                rating: '',
                img: 'd.jpg',
                desc: 'Kisah Anne, anak yatim piatu yang tinggal bersama keluarga Cuthbert di Green Gables.',
            }
             {
                id: 2,
                title: 'Dracula',
                author: 'Bram Stoker',
                genre: 'Horor, Klasik',
                publisher: 'Penguin Classics',
                year: '2010',
                pages: '432',
                lang: 'Inggris',
                isbn: '9780143106166',
                rating: '',
                img: 's.jpg',
                desc: 'Kisah Count Dracula, vampir misterius yang membawa teror kepada manusia.',
            }
             {
                id: 3,
                title: 'And Then There Were None',
                author: 'Agatha Christie',
                genre: 'Misteri, Kriminal',
                publisher: 'Belum terverifikasi',
                year: '1939',
                pages: '-',
                lang: 'Inggris',
                isbn: '-',
                rating: '',
                img: 'i.jpg',
                desc: 'Sepuluh orang diundang ke sebuah pulau terpencil dan mengalami kejadian misterius.',
            }
             {
                id: 4,
                title: 'The Jumbies',
                author: 'Tracey Baptiste',
                genre: 'Tracey Baptiste',
                publisher: 'Algonquin Books',
                year: '2016',
                pages: '240',
                lang: 'Inggris',
                isbn: '9781616205928',
                rating: '',
                img: 'h.jpg',
                desc: 'Kisah Corinne yang menghadapi makhluk mistis dari cerita rakyat Karibia.'
            }
             {
                id: 5,
                title: 'Incognito',
                author: 'Windhy Puspitadewi',
                genre: 'Fantasi, Petualangan',
                publisher: 'Gramedia Pustaka Utama',
                year: '2009',
                pages: '-',
                lang: 'Indonesia',
                isbn: '9789792245523',
                rating: '',
                img: 'g.jpg',
                desc: 'Kisah petualangan yang menggabungkan unsur fantasi dan misteri.'
            }
              {
                id: 6,
                title: 'Marmut Merah Jambu	',
                author: 'Raditya Dika',
                genre: 'Komedi, Romansa',
                publisher: 'Bukune',
                year: '2010',
                pages: '228',
                lang: 'Indonesia',
                isbn: '9786028066648',
                rating: '',
                img: 'o.jpg',
                desc: 'Kumpulan cerita humor tentang pengalaman cinta dan kehidupan sehari-hari.'
            }
             {
                id: 7,
                title: 'Misteri Kota Tua',
                author: 'Yovita Siswati',
                genre: 'Misteri, Petualangan',
                publisher: 'KPG',
                year: '2014	',
                pages: '158',
                lang: 'Indonesia',
                isbn: '9786024817640	',
                rating: '',
                img: 'n.jpg',
                desc: 'Petualangan anak-anak dalam memecahkan misteri di kawasan kota tua.'
            }
             {
                id: 8,
                title: 'Kisah Tanah Jawa',
                author: '@kisahtanahjawa',
                genre: 'Horor, Misteri',
                publisher: 'GagasMedia',
                year: '2019',
                pages: '213',
                lang: 'Indonesia',
                isbn: '9789797809331	',
                rating: '',
                img: 'r.jpg',
                desc: 'Membahas kisah mistis, mitos, dan misteri yang berkembang di Tanah Jawa.'
            }
             {
                id: 9,
                title: 'Matahari',
                author: 'Tere Liye',
                genre: 'Fantasi, Petualangan',
                publisher: 'Gramedia Pustaka Utama',
                year: '2016',
                pages: '400	',
                lang: 'Indonesia',
                isbn: '9786020332116',
                rating: '',
                img: 'f.jpg',
                desc: 'Petualangan Ali, Raib, dan Seli menjelajahi dunia paralel.'
            }
             {
                id: 10,
                title: 'Pemrograman Python untuk Pemula',
                author: 'Sugeng Winardi',
                genre: 'Pendidikan, Teknologi',
                publisher: 'Deepublish',
                year: '2023',
                pages: '112	',
                lang: 'Indonesia',
                isbn: '9786230266362',
                rating: '',
                img: 'b.jpg',
                desc: 'Buku pembelajaran dasar bahasa pemrograman Python untuk pemula.'
            }
             {
                id: 11,
                title: '3726 MDPL',
                author: 'Nurwina Sari',
                genre: 'Romansa, Remaja',
                publisher: 'Romancious',
                year: '2024',
                pages: '280	',
                lang: 'Indonesia',
                isbn: '9786233102599',
                rating: '',
                img: 'e.jpg',
                desc: 'Kisah fiksi remaja tentang perjalanan dan perasaan.'
            }
             {
                id: 12,
                title: 'Fisika Modern: Teori, Soal, dan Pembahasan',
                author: 'Indrawati Wilujeng',
                genre: 'Pendidikan, Sains',
                publisher: 'Deepublish',
                year: '2022',
                pages: '122	',
                lang: 'Indonesia',
                isbn: '9786230237713',
                rating: '',
                img: 'qq.jpg',
                desc: 'Membahas teori fisika modern, latihan soal, dan pembahasannya.'
            }
             {
                id: 13,
                title: 'Bahasa Pemrograman Dasar',
                author: 'Universitas Budi Luhur',
                genre: 'Pendidikan, Teknologi',
                publisher: 'Belum terverifikasi',
                year: '2024',
                pages: '-',
                lang: 'Indonesia',
                isbn: '-',
                rating: '',
                img: 'a,jpg',
                desc: 'Buku pembelajaran tentang dasar-dasar bahasa pemrograman.'
            }
              {
                id: 14,
                title: 'Cara Pintas Menguasai Pemrograman Berorientasi Objek',
                author: 'Nohfriadi dkk',
                genre: 'Pendidikan, Teknologi',
                publisher: 'Deepublish',
                year: '-',
                pages: '-',
                lang: 'Indonesia',
                isbn: '-',
                rating: '',
                img: 'ff.jpg',
                desc: 'Membahas konsep dan penerapan pemrograman berorientasi objek.'
            }
              {
                id: 15,
                title: 'Roro Mendut',
                author: 'Y.B. Mangunwijaya',
                genre: 'Sejarah, Romansa',
                publisher: 'Gramedia',
                year: '1983',
                pages: '-',
                lang: 'Indonesia',
                isbn: '-',
                rating: '',
                img: 'z.jpg',
                desc: 'Kisah Roro Mendut pada masa Kerajaan Mataram.'
            }
              {
                id: 16,
                title: 'Love Is a Choice',
                author: 'Belum diketahui',
                genre: 'Romansa',
                publisher: 'RDM Publishers',
                year: '-',
                pages: '-',
                lang: '-',
                isbn: '-',
                rating: '',
                img: 'w.jpg',
                desc: 'Deskripsi belum ditemukan.'
            }
              {
                id: 17,
                title: 'Buku Ajar Aritmatika',
                author: 'Levi Padalulu',
                genre: 'Pendidikan,Matematika ',
                publisher: 'Belum terverifikasi',
                year: '-',
                pages: '-',
                lang: 'Indonesia',
                isbn: '-',
                rating: '',
                img: 'bb.jpg',
                desc: 'Buku pembelajaran mengenai konsep dasar aritmatika.'
            }
              {
                id: 18,
                title: 'Rindu yang Tak Pernah Sirna',
                author: 'Nur Dhiya fiqa',
                genre: 'Romansa',
                publisher: 'Belum terverifikasi',
                year: '2024',
                pages: '-',
                lang: 'Indonesia',
                isbn: '-',
                rating: '',
                img: 'c.jpg',
                desc: 'Kisah tentang kerinduan dan perjalanan perasaan.'
            }
             {
                id: 19,
                title: 'Murder at Midnight Mansion',
                author: 'Nur Dhiya fiqa',
                genre: 'Romansa',
                publisher: 'Belum terverifikasi',
                year: '2024',
                pages: '-',
                lang: 'Indonesia',
                isbn: '-',
                rating: '',
                img: 'k.jpg',
                desc: 'Kisah tentang kerinduan dan perjalanan perasaan.'
            }
             {
                id: 20,
                title: 'Misteri Kota Penari Topeng',
                author: 'Yovita Siswati',
                genre: 'Misteri, Petualangan',
                publisher: '-',
                year: '-',
                pages: '-',
                lang: 'Indonesia',
                isbn: '-',
                rating: '',
                img: 'l.jpg',
                desc: 'Cerita petualangan dengan teka-teki dan misteri kota.'
            }
              {
                id: 21,
                title: 'The Last Case',
                author: 'Emily Hawthorne',
                genre: 'Misteri, Thriller',
                publisher: '-',
                year: '-',
                pages: '-',
                lang: 'Inggris',
                isbn: '-',
                rating: '',
                img: 'm.jpg',
                desc: 'Kisah misteri tentang sebuah kasus terakhir.'
            }
              {
                id: 22,
                title: 'Kumpulan Quotes Mariposa',
                author: 'Luluk HF',
                genre: 'Romansa, Remaja',
                publisher: '-',
                year: '-',
                pages: '-',
                lang: 'Indonesia',
                isbn: '-',
                rating: '',
                img: 'p.jpg',
                desc: 'Kumpulan kutipan dari cerita Mariposa.'
            }
              {
                id: 23,
                title: 'Kos Pak Raden (Tiba-tiba Ramdhan)',
                author: 'Dunia Neptunus',
                genre: 'Komedi, Fiksi',
                publisher: '-',
                year: '-',
                pages: '-',
                lang: 'Indonesia',
                isbn: '-',
                rating: '',
                img: 'q.jpg',
                desc: 'Cerita kehidupan dan kejadian di kos Pak Raden.'
            }
              {
                id: 24,
                title: 'Kita & Waktu',
                author: 'Langit & Senja',
                genre: 'Romansa',
                publisher: '-',
                year: '-',
                pages: '-',
                lang: 'Indonesia',
                isbn: '-',
                rating: '',
                img: 'u.jpg',
                desc: 'Cerita tentang hubungan, waktu, dan perjalanan perasaan.'
            }
              {
                id: 25,
                title: 'Lovers by the Sea',
                author: 'Mimida isy',
                genre: 'Romansa',
                publisher: '-',
                year: '-',
                pages: '-',
                lang: '-',
                isbn: '-',
                rating: '',
                img: 'v.jpg',
                desc: 'Kisah romansa dengan latar kehidupan di tepi laut.'
            }

        ];
        let bukuAktif = null;
        let dbUlasan = JSON.parse(localStorage.getItem('user_ulasan')) || [];

        function renderKatalog(){
            const grid = document.getElementById('gridKatalog');
            grid.innerHTML = '';
            katlogPerpus.forEach(buku => {
                const fallback = `https://placeholder.com{encoreURIComponent(buku.title)}`;
                grid.innerHTML += `
                    <div class="book-card" onclick="bukaDetail(${buku.id})">
                        <img src="${buku.img}" alt="${buku.title}" onerror="this.src='${fallback}'">
                        <p class="book-title">${buku.title}</p>
                        <small style="color:#1589ff; font-weight:600;">Lihat Deskripsi</small>
                    </div>
                `;
            });
        }
        function bukuDetail(id) {
            bukuAktif = katalogPerpus.find(b => b.id === id);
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
            imgEl.src = bukuAktif.img;
            imgEl.onerror = function() {
                this.src = `https://place.com{encodeURIComponent(bukuAktif.title)}`;
            };
            document.getElementById('editReviewId').value= '';
            document.getElementById('inputReview').value = '';
            renderUlasan();
            document.getElementById('modalDetail').classList.add('active');
        }

        function renderUlasan() {
            const list = document.getElementById('listUlasan');
            const ulasanBukuIni = dbUlasan.filter(u => u.bookid === bukuAktif.id);
            list.innerHTML = '';

            if (ulasanBukuIni.length === 0) {
                list.innerHTML = '<small style="color:#666;">Belum ada ulasanmu</small>';
                return;
            }

            ulasanBukuIni.forEach(u => {
                list.innerHTML += `
                    <div style="display:flex; justify-content:space-between; align-items:center; background:#fff; padding:5px 8px; border-radius:4px; margin-top:4px;">
                        <span>${u.teks}</span>
                        <div style="display:flex; gap:4px;">
                            <button type="button" class="btn-edit" onclick="editUlasan(${u.id})">Edit</button>
                            <button type="button" class="btn-delete" onclick="hapusUlasan(${u.id})">Hapus</button>
                        </div>
                    </div>
                `;
            });
        }

        function simpanUlasan(e) {
            e.preventDefault();
            const editId = document.getElementById('editReviesId').value;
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
                
                localStorage.setItem('user_ulasan', JSON.stringify(dbUlasan));
                ment.getElementById('editReviewId').value='';
                ment.getElementById('inputReview').value='';
                erUlasan();

                function editUlasan(id) {
                    const u = dbUlasan.find(item => item.id === id);
                    ment.getElementById('editReviewId').value = u.id;
                    ment.getElementById('inputReview').value = u.teks;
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
                            catatan: 'Ditambahkan dadri detail buku'
                        });
                        localStorage.setItem('user_favorit', JSON.stringify(favs));
                        alert('Buku berhasil ditambahkan ke Favorit');
                    } else {
                        alert('Buku ini sudah ada di Favoritmu')
                    }
                }
                function pindahKePinjam(){
                    localStorage.setItem('buku_akan_dipinjam', JSON.stringify(bukuAktif));
                    window.location.href='';
                }

                function tutupModal() {
                    document.getElementById('modalDetail').classList.remove('active');
                }
                renderKatalog();
                bukuDetail(1);
            }
        }
    </script>
</body>
</html>