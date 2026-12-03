<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian & Denda Buku</title>
    <link rel="stylesheet" href="pengembalian.css">
</head>
<body>
    <header class="top-header">
        <h2>Digital school library</h2>
    </header>
    <nav class="sub-header">
        <a href="index.php">Homepage</a>
        <a href="deskripsi.php">Detail dan Ulasan Buku</a>
        <a href="favorite.php">Buku Favorit</a>
        <a href="pengajuanPinjam.php">Peminjaman</a>
        <a href="pengembalian.php" class="active-nav">Pengembalian & Denda</a>
    </nav>

    <main class="main-content">
        <div class="denda-summary-box">
            <div class="denda-info">
                <h3>TOTAL DENDA KETERLAMBATAN SAYA</h3>
                <p>Tarif denda keterlambatan: <strong>Rp 2.000 / hari</strong> setelah melewati batas waktu pinjam.</p>
            </div>
            <div class="denda-nominal">
                <span id="totalDendaText">Rp 0</span>
            </div>
        </div>

        <div class="toolbar-top" style="display: flex; justify-content: space-between; align-items: center;">
         <div class="section-header">
         <h3>DAFTAR PENGEMBALIAN BUKU</h3>
         </div>
         <button class="btn-delete" onclick="resetDataPinjam()">Reset Data Lama</button>
        </div>


        <div id="listPengembalian" class="return-list"></div>
    </main>

    <div id="modalKembali" class="modal-overlay">
        <div class="modal-box">
            <button class="close-btn" onclick="tutupModalKembali()">✕</button>
            
            <div class="modal-cover">
                <img id="retImg" src="" alt="Cover Buku" />
            </div>

            <div class="modal-info">
                <h4 id="retTitle"></h4>
                <p>Penulis: <span id="retAuthor"></span></p>
                <p>Tanggal Pinjam: <span id="retTglPinjam"></span></p>
                <p>Batas Kembali: <span id="retBatas"></span></p>
                <p>Keterlambatan: <strong id="retTelat"></strong></p>
                <p>Total Denda: <strong id="retDenda" class="text-danger"></strong></p>

                <form onsubmit="prosesPengembalian(event)" class="return-form">
                    <input type="hidden" id="retId" />
                    <label class="form-label">Catatan Pengembalian / Bukti Bayar Denda:</label>
                    <input type="text" id="retCatatan" placeholder="Contoh: Buku kondisi baik / Denda dibayar tunai" required />
                    <button type="submit" class="btn-navy btn-full">KONFIRMASI PENGEMBALIAN</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const gambarCadangan = "data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://w3.org' width='110' height='160'%3E%3Crect width='100%25' height='100%25' fill='%23031527'/%3E%3Ctext x='50%25' y='50%25' fill='%23ffffff' font-family='Arial' font-size='12' text-anchor='middle'%3ECover%3C/text%3E%3C/svg%3E";

        let dataPinjam = JSON.parse(localStorage.getItem('user_peminjaman')) || [
            {
                id: 1,
                title: 'Rindu Yang Tak Pernah Sirna',
                author: 'Nurul Hidayati',
                img: '../images/c.jpg',
                tanggal: '2026-11-20', // Contoh tanggal lewat batas agar terlihat simulasi dendanya
                durasi: '7 Hari',
                status: 'Dipinjam',
                catatanKembali: ''
            },
            {
                id: 2,
                title: 'ANNE OF GREEN GABLES',
                author: 'L. M. Montgomery',
                img: '../images/d.jpg',
                tanggal: '2026-12-01',
                durasi: '7 Hari',
                status: 'Dipinjam',
                catatanKembali: ''
            }
        ];


        function hitungDenda(tanggalPinjam, durasiText, status) {
            const jumlahHari = parseInt(durasiText) || 7;
            const tglMulai = new Date(tanggalPinjam);
            const tglBatas = new Date(tglMulai);
            tglBatas.setDate(tglMulai.getDate() + jumlahHari);

            const hariIni = new Date();
            const selisihWaktu = hariIni - tglBatas;
            const hariTelat = Math.max(0, Math.floor(selisihWaktu / (1000 * 60 * 60 * 24)));
            
            const totalDenda = status === 'Dikembalikan' ? 0 : hariTelat * 2000;

            return {
                batasStr: tglBatas.toISOString().split('T')[0],
                hariTelat: hariTelat,
                denda: totalDenda
            };
        }

        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function renderPengembalian() {
            const container = document.getElementById('listPengembalian');
            container.innerHTML = '';
            let akumulasiDenda = 0;

            if (dataPinjam.length === 0) {
                container.innerHTML = '<p class="empty-note">Tidak ada data peminjaman maupun pengembalian.</p>';
                document.getElementById('totalDendaText').innerText = 'Rp 0';
                return;
            }

            dataPinjam.forEach(item => {
                const infoDenda = hitungDenda(item.tanggal, item.durasi, item.status);
                akumulasiDenda += infoDenda.denda;

                const isDipinjam = item.status === 'Dipinjam';
                const badgeClass = isDipinjam ? 'badge-red' : 'badge-green';

                container.innerHTML += `
                    <div class="return-card">
                        <div class="return-cover">
                            <img src="${item.img || '../images/bb.jpg'}" alt="${item.title}" onerror="this.onerror=null; this.src='${gambarCadangan}';" />
                        </div>

                        <div class="return-details">
                            <h4>${item.title}</h4>
                            <p class="return-author">${item.author}</p>
                            <p class="return-meta">Pinjam: ${item.tanggal} • Batas Kembali: <strong>${infoDenda.batasStr}</strong></p>
                            
                            ${isDipinjam && infoDenda.denda > 0 ? `
                                <p class="denda-alert">Terlambat ${infoDenda.hariTelat} hari • Denda: ${formatRupiah(infoDenda.denda)}</p>
                            ` : ''}

                            ${!isDipinjam && item.catatanKembali ? `
                                <p class="return-note">Catatan: "${item.catatanKembali}"</p>
                            ` : ''}

                            <div class="return-actions">
                                ${isDipinjam ? `
                                    <button class="btn-navy" onclick="bukaModalKembali(${item.id})">Kembalikan Buku</button>
                                ` : `
                                    <button class="btn-delete" onclick="hapusRiwayat(${item.id})">Hapus Riwayat</button>
                                `}
                            </div>
                        </div>

                        <div class="return-status">
                            <span class="status-badge ${badgeClass}">${item.status}</span>
                        </div>
                    </div>
                `;
            });

            document.getElementById('totalDendaText').innerText = formatRupiah(akumulasiDenda);
        }

        function bukaModalKembali(id) {
            const item = dataPinjam.find(p => p.id === id);
            const infoDenda = hitungDenda(item.tanggal, item.durasi, item.status);

            document.getElementById('retId').value = item.id;
            document.getElementById('retTitle').innerText = item.title;
            document.getElementById('retAuthor').innerText = item.author;
            document.getElementById('retTglPinjam').innerText = item.tanggal;
            document.getElementById('retBatas').innerText = infoDenda.batasStr;
            document.getElementById('retTelat').innerText = infoDenda.hariTelat + ' hari';
            document.getElementById('retDenda').innerText = formatRupiah(infoDenda.denda);
            document.getElementById('retCatatan').value = '';

            const imgEl = document.getElementById('retImg');
            imgEl.onerror = function() {
                this.onerror = null;
                this.src = gambarCadangan;
            };
            imgEl.src = item.img || '../images/bb.jpg';

            document.getElementById('modalKembali').classList.add('active');
        }

        function prosesPengembalian(e) {
            e.preventDefault();
            const id = Number(document.getElementById('retId').value);
            const catatan = document.getElementById('retCatatan').value;

            const idx = dataPinjam.findIndex(p => p.id === id);
            dataPinjam[idx].status = 'Dikembalikan';
            dataPinjam[idx].catatanKembali = catatan;

            localStorage.setItem('user_peminjaman', JSON.stringify(dataPinjam));
            renderPengembalian();
            tutupModalKembali();
            alert('Buku berhasil dikembalikan dan status diperbarui!');
        }

        function hapusRiwayat(id) {
            if (confirm('Hapus riwayat pengembalian ini?')) {
                dataPinjam = dataPinjam.filter(p => p.id !== id);
                localStorage.setItem('user_peminjaman', JSON.stringify(dataPinjam));
                renderPengembalian();
            }
        }
        function resetDataPinjam() {
        localStorage.removeItem('user_peminjaman');
        location.reload();
        }
        function tutupModalKembali() {
        document.getElementById('modalKembali').classList.remove('active');
        }
        renderPengembalian();
    </script>
</body>