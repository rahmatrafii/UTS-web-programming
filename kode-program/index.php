<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Blog (CMS)</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            color: #333;
        }

        /* HEADER */
        header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: #fff;
            padding: 16px 24px;
            font-size: 1.4rem;
            font-weight: bold;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        }

        /* LAYOUT */
        .wrapper {
            display: flex;
            min-height: calc(100vh - 56px);
        }

        /* SIDEBAR */
        nav {
            width: 220px;
            background: #2c3e50;
            padding: 20px 0;
            flex-shrink: 0;
        }

        nav a {
            display: block;
            padding: 13px 20px;
            color: #cdd6df;
            text-decoration: none;
            font-size: 0.95rem;
            border-left: 4px solid transparent;
            transition: all 0.2s;
        }

        nav a:hover,
        nav a.active {
            background: #3d5166;
            color: #fff;
            border-left-color: #3498db;
        }

        /* CONTENT AREA */
        main {
            flex: 1;
            padding: 24px;
            overflow-x: auto;
        }

        .section { display: none; }
        .section.active { display: block; }

        h2 {
            margin-bottom: 16px;
            font-size: 1.2rem;
            color: #2c3e50;
        }

        /* BUTTON */
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            transition: opacity 0.2s;
        }
        .btn:hover { opacity: 0.85; }
        .btn-primary   { background: #3498db; color: #fff; }
        .btn-success   { background: #27ae60; color: #fff; }
        .btn-warning   { background: #f39c12; color: #fff; }
        .btn-danger    { background: #e74c3c; color: #fff; }
        .btn-secondary { background: #95a5a6; color: #fff; }
        .btn-sm { padding: 5px 10px; font-size: 0.78rem; }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,0.1);
        }

        th {
            background: #2c3e50;
            color: #fff;
            padding: 12px 14px;
            text-align: left;
            font-size: 0.85rem;
        }

        td {
            padding: 10px 14px;
            border-bottom: 1px solid #eee;
            font-size: 0.88rem;
            vertical-align: middle;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f9f9f9; }

        .foto-thumb {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #ddd;
        }

        .gambar-thumb {
            width: 60px;
            height: 45px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        /* MODAL */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-overlay.show { display: flex; }

        .modal {
            background: #fff;
            border-radius: 10px;
            padding: 24px;
            width: 500px;
            max-width: 95vw;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
            position: relative;
        }

        .modal h3 {
            margin-bottom: 18px;
            font-size: 1.1rem;
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 5px;
            color: #555;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 9px 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 0.9rem;
            font-family: inherit;
            transition: border-color 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3498db;
        }

        .form-group textarea { resize: vertical; min-height: 90px; }

        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 18px;
        }

        /* ALERT */
        .alert {
            padding: 11px 16px;
            border-radius: 6px;
            margin-bottom: 14px;
            font-size: 0.88rem;
            display: none;
        }
        .alert.show { display: block; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger  { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        /* KONFIRMASI HAPUS */
        .konfirmasi-modal .modal { max-width: 380px; text-align: center; }
        .konfirmasi-modal p { margin: 10px 0 20px; color: #555; }

        .foto-preview {
            margin-top: 6px;
        }
        .foto-preview img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        .tambah-btn-wrapper { margin-bottom: 16px; }

        .loading { color: #888; font-style: italic; }
    </style>
</head>
<body>

<header>📝 Sistem Manajemen Blog (CMS)</header>

<div class="wrapper">
    <!-- NAVIGASI -->
    <nav>
        <a href="#" class="active" onclick="tampilkanSection('penulis', this)">👤 Kelola Penulis</a>
        <a href="#" onclick="tampilkanSection('artikel', this)">📄 Kelola Artikel</a>
        <a href="#" onclick="tampilkanSection('kategori', this)">🏷️ Kelola Kategori</a>
    </nav>

    <main>
        <!-- ===================== PENULIS ===================== -->
        <div id="section-penulis" class="section active">
            <h2>Kelola Penulis</h2>
            <div id="alert-penulis" class="alert"></div>
            <div class="tambah-btn-wrapper">
                <button class="btn btn-primary" onclick="bukaModalTambahPenulis()">+ Tambah Penulis</button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbody-penulis">
                    <tr><td colspan="5" class="loading">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>

        <!-- ===================== ARTIKEL ===================== -->
        <div id="section-artikel" class="section">
            <h2>Kelola Artikel</h2>
            <div id="alert-artikel" class="alert"></div>
            <div class="tambah-btn-wrapper">
                <button class="btn btn-primary" onclick="bukaModalTambahArtikel()">+ Tambah Artikel</button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbody-artikel">
                    <tr><td colspan="6" class="loading">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>

        <!-- ===================== KATEGORI ===================== -->
        <div id="section-kategori" class="section">
            <h2>Kelola Kategori Artikel</h2>
            <div id="alert-kategori" class="alert"></div>
            <div class="tambah-btn-wrapper">
                <button class="btn btn-primary" onclick="bukaModalTambahKategori()">+ Tambah Kategori</button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbody-kategori">
                    <tr><td colspan="3" class="loading">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>
    </main>
</div>

<!-- ===== MODAL TAMBAH PENULIS ===== -->
<div class="modal-overlay" id="modal-tambah-penulis">
    <div class="modal">
        <h3>Tambah Penulis</h3>
        <div id="alert-modal-tambah-penulis" class="alert"></div>
        <div class="form-group">
            <label>Nama Depan *</label>
            <input type="text" id="tp-nama-depan" placeholder="Nama depan">
        </div>
        <div class="form-group">
            <label>Nama Belakang *</label>
            <input type="text" id="tp-nama-belakang" placeholder="Nama belakang">
        </div>
        <div class="form-group">
            <label>Username *</label>
            <input type="text" id="tp-username" placeholder="Username unik">
        </div>
        <div class="form-group">
            <label>Password *</label>
            <input type="password" id="tp-password" placeholder="Password">
        </div>
        <div class="form-group">
            <label>Foto Profil (opsional, maks 2 MB)</label>
            <input type="file" id="tp-foto" accept="image/*" onchange="previewFoto(this,'tp-preview')">
            <div class="foto-preview" id="tp-preview"></div>
        </div>
        <div class="modal-actions">
            <button class="btn btn-secondary" onclick="tutupModal('modal-tambah-penulis')">Batal</button>
            <button class="btn btn-success" onclick="simpanPenulis()">Simpan</button>
        </div>
    </div>
</div>

<!-- ===== MODAL EDIT PENULIS ===== -->
<div class="modal-overlay" id="modal-edit-penulis">
    <div class="modal">
        <h3>Edit Penulis</h3>
        <div id="alert-modal-edit-penulis" class="alert"></div>
        <input type="hidden" id="ep-id">
        <div class="form-group">
            <label>Nama Depan *</label>
            <input type="text" id="ep-nama-depan">
        </div>
        <div class="form-group">
            <label>Nama Belakang *</label>
            <input type="text" id="ep-nama-belakang">
        </div>
        <div class="form-group">
            <label>Username *</label>
            <input type="text" id="ep-username">
        </div>
        <div class="form-group">
            <label>Password (kosongkan jika tidak diubah)</label>
            <input type="password" id="ep-password" placeholder="Password baru">
        </div>
        <div class="form-group">
            <label>Foto Profil (opsional, maks 2 MB)</label>
            <input type="file" id="ep-foto" accept="image/*" onchange="previewFoto(this,'ep-preview')">
            <div class="foto-preview" id="ep-preview"></div>
        </div>
        <div class="modal-actions">
            <button class="btn btn-secondary" onclick="tutupModal('modal-edit-penulis')">Batal</button>
            <button class="btn btn-warning" onclick="updatePenulis()">Perbarui</button>
        </div>
    </div>
</div>

<!-- ===== MODAL HAPUS PENULIS ===== -->
<div class="modal-overlay konfirmasi-modal" id="modal-hapus-penulis">
    <div class="modal">
        <h3>⚠️ Konfirmasi Hapus</h3>
        <p>Yakin ingin menghapus penulis <strong id="hapus-penulis-nama"></strong>?</p>
        <input type="hidden" id="hapus-penulis-id">
        <div class="modal-actions" style="justify-content:center">
            <button class="btn btn-secondary" onclick="tutupModal('modal-hapus-penulis')">Batal</button>
            <button class="btn btn-danger" onclick="hapusPenulis()">Ya, Hapus</button>
        </div>
    </div>
</div>

<!-- ===== MODAL TAMBAH ARTIKEL ===== -->
<div class="modal-overlay" id="modal-tambah-artikel">
    <div class="modal">
        <h3>Tambah Artikel</h3>
        <div id="alert-modal-tambah-artikel" class="alert"></div>
        <div class="form-group">
            <label>Judul *</label>
            <input type="text" id="ta-judul" placeholder="Judul artikel">
        </div>
        <div class="form-group">
            <label>Penulis *</label>
            <select id="ta-penulis"></select>
        </div>
        <div class="form-group">
            <label>Kategori *</label>
            <select id="ta-kategori"></select>
        </div>
        <div class="form-group">
            <label>Isi Artikel *</label>
            <textarea id="ta-isi" placeholder="Isi artikel..."></textarea>
        </div>
        <div class="form-group">
            <label>Gambar * (maks 2 MB)</label>
            <input type="file" id="ta-gambar" accept="image/*" onchange="previewFoto(this,'ta-preview')">
            <div class="foto-preview" id="ta-preview"></div>
        </div>
        <div class="modal-actions">
            <button class="btn btn-secondary" onclick="tutupModal('modal-tambah-artikel')">Batal</button>
            <button class="btn btn-success" onclick="simpanArtikel()">Simpan</button>
        </div>
    </div>
</div>

<!-- ===== MODAL EDIT ARTIKEL ===== -->
<div class="modal-overlay" id="modal-edit-artikel">
    <div class="modal">
        <h3>Edit Artikel</h3>
        <div id="alert-modal-edit-artikel" class="alert"></div>
        <input type="hidden" id="ea-id">
        <div class="form-group">
            <label>Judul *</label>
            <input type="text" id="ea-judul">
        </div>
        <div class="form-group">
            <label>Penulis *</label>
            <select id="ea-penulis"></select>
        </div>
        <div class="form-group">
            <label>Kategori *</label>
            <select id="ea-kategori"></select>
        </div>
        <div class="form-group">
            <label>Isi Artikel *</label>
            <textarea id="ea-isi"></textarea>
        </div>
        <div class="form-group">
            <label>Gambar (kosongkan jika tidak diubah, maks 2 MB)</label>
            <input type="file" id="ea-gambar" accept="image/*" onchange="previewFoto(this,'ea-preview')">
            <div class="foto-preview" id="ea-preview"></div>
        </div>
        <div class="modal-actions">
            <button class="btn btn-secondary" onclick="tutupModal('modal-edit-artikel')">Batal</button>
            <button class="btn btn-warning" onclick="updateArtikel()">Perbarui</button>
        </div>
    </div>
</div>

<!-- ===== MODAL HAPUS ARTIKEL ===== -->
<div class="modal-overlay konfirmasi-modal" id="modal-hapus-artikel">
    <div class="modal">
        <h3>⚠️ Konfirmasi Hapus</h3>
        <p>Yakin ingin menghapus artikel <strong id="hapus-artikel-judul"></strong>?</p>
        <input type="hidden" id="hapus-artikel-id">
        <div class="modal-actions" style="justify-content:center">
            <button class="btn btn-secondary" onclick="tutupModal('modal-hapus-artikel')">Batal</button>
            <button class="btn btn-danger" onclick="hapusArtikel()">Ya, Hapus</button>
        </div>
    </div>
</div>

<!-- ===== MODAL TAMBAH KATEGORI ===== -->
<div class="modal-overlay" id="modal-tambah-kategori">
    <div class="modal">
        <h3>Tambah Kategori</h3>
        <div id="alert-modal-tambah-kategori" class="alert"></div>
        <div class="form-group">
            <label>Nama Kategori *</label>
            <input type="text" id="tk-nama" placeholder="Nama kategori">
        </div>
        <div class="form-group">
            <label>Keterangan</label>
            <textarea id="tk-keterangan" placeholder="Keterangan (opsional)"></textarea>
        </div>
        <div class="modal-actions">
            <button class="btn btn-secondary" onclick="tutupModal('modal-tambah-kategori')">Batal</button>
            <button class="btn btn-success" onclick="simpanKategori()">Simpan</button>
        </div>
    </div>
</div>

<!-- ===== MODAL EDIT KATEGORI ===== -->
<div class="modal-overlay" id="modal-edit-kategori">
    <div class="modal">
        <h3>Edit Kategori</h3>
        <div id="alert-modal-edit-kategori" class="alert"></div>
        <input type="hidden" id="ek-id">
        <div class="form-group">
            <label>Nama Kategori *</label>
            <input type="text" id="ek-nama">
        </div>
        <div class="form-group">
            <label>Keterangan</label>
            <textarea id="ek-keterangan"></textarea>
        </div>
        <div class="modal-actions">
            <button class="btn btn-secondary" onclick="tutupModal('modal-edit-kategori')">Batal</button>
            <button class="btn btn-warning" onclick="updateKategori()">Perbarui</button>
        </div>
    </div>
</div>

<!-- ===== MODAL HAPUS KATEGORI ===== -->
<div class="modal-overlay konfirmasi-modal" id="modal-hapus-kategori">
    <div class="modal">
        <h3>⚠️ Konfirmasi Hapus</h3>
        <p>Yakin ingin menghapus kategori <strong id="hapus-kategori-nama"></strong>?</p>
        <input type="hidden" id="hapus-kategori-id">
        <div class="modal-actions" style="justify-content:center">
            <button class="btn btn-secondary" onclick="tutupModal('modal-hapus-kategori')">Batal</button>
            <button class="btn btn-danger" onclick="hapusKategori()">Ya, Hapus</button>
        </div>
    </div>
</div>

<!-- ==================== JAVASCRIPT ==================== -->
<script>
// ---- UTILS ----
function tampilkanSection(nama, elNav) {
    document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
    document.querySelectorAll('nav a').forEach(a => a.classList.remove('active'));
    document.getElementById('section-' + nama).classList.add('active');
    elNav.classList.add('active');

    if (nama === 'penulis')  muatPenulis();
    if (nama === 'artikel')  muatArtikel();
    if (nama === 'kategori') muatKategori();
}

function bukaModal(id) { document.getElementById(id).classList.add('show'); }
function tutupModal(id) { document.getElementById(id).classList.remove('show'); }

function tampilkanAlert(id, pesan, tipe) {
    const el = document.getElementById(id);
    el.className = 'alert show alert-' + tipe;
    el.textContent = pesan;
    setTimeout(() => el.classList.remove('show'), 4000);
}

function esc(str) {
    const d = document.createElement('div');
    d.textContent = str;
    return d.innerHTML;
}

function previewFoto(input, previewId) {
    const prev = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            prev.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Tutup modal jika klik di overlay
document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', function(e) {
        if (e.target === this) this.classList.remove('show');
    });
});

// ============================================================
//  PENULIS
// ============================================================
function muatPenulis() {
    fetch('ambil_penulis.php')
        .then(r => r.json())
        .then(data => {
            const tbody = document.getElementById('tbody-penulis');
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;color:#aaa">Belum ada data penulis.</td></tr>';
                return;
            }
            tbody.innerHTML = data.map(p => `
                <tr>
                    <td><img class="foto-thumb" src="uploads_penulis/${esc(p.foto)}" alt="foto"
                             onerror="this.src='uploads_penulis/default.png'"></td>
                    <td>${esc(p.nama_depan)} ${esc(p.nama_belakang)}</td>
                    <td>${esc(p.user_name)}</td>
                    <td style="font-size:0.75rem;color:#aaa">${esc(p.password.substring(0,20))}...</td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="bukaEditPenulis(${p.id})">Edit</button>
                        <button class="btn btn-danger btn-sm" onclick="konfirmasiHapusPenulis(${p.id},'${esc(p.nama_depan)} ${esc(p.nama_belakang)}')">Hapus</button>
                    </td>
                </tr>
            `).join('');
        });
}

function bukaModalTambahPenulis() {
    document.getElementById('tp-nama-depan').value    = '';
    document.getElementById('tp-nama-belakang').value = '';
    document.getElementById('tp-username').value      = '';
    document.getElementById('tp-password').value      = '';
    document.getElementById('tp-foto').value          = '';
    document.getElementById('tp-preview').innerHTML   = '';
    document.getElementById('alert-modal-tambah-penulis').classList.remove('show');
    bukaModal('modal-tambah-penulis');
}

function simpanPenulis() {
    const fd = new FormData();
    fd.append('nama_depan',    document.getElementById('tp-nama-depan').value);
    fd.append('nama_belakang', document.getElementById('tp-nama-belakang').value);
    fd.append('user_name',     document.getElementById('tp-username').value);
    fd.append('password',      document.getElementById('tp-password').value);
    const fotoFile = document.getElementById('tp-foto').files[0];
    if (fotoFile) fd.append('foto', fotoFile);

    fetch('simpan_penulis.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            if (res.sukses) {
                tutupModal('modal-tambah-penulis');
                tampilkanAlert('alert-penulis', res.pesan, 'success');
                muatPenulis();
            } else {
                tampilkanAlert('alert-modal-tambah-penulis', res.pesan, 'danger');
            }
        });
}

function bukaEditPenulis(id) {
    document.getElementById('alert-modal-edit-penulis').classList.remove('show');
    document.getElementById('ep-password').value    = '';
    document.getElementById('ep-foto').value        = '';
    document.getElementById('ep-preview').innerHTML = '';

    fetch('ambil_satu_penulis.php?id=' + id)
        .then(r => r.json())
        .then(res => {
            if (!res.sukses) { alert(res.pesan); return; }
            const d = res.data;
            document.getElementById('ep-id').value           = d.id;
            document.getElementById('ep-nama-depan').value   = d.nama_depan;
            document.getElementById('ep-nama-belakang').value= d.nama_belakang;
            document.getElementById('ep-username').value     = d.user_name;
            document.getElementById('ep-preview').innerHTML  =
                `<img src="uploads_penulis/${esc(d.foto)}" alt="foto"
                      onerror="this.src='uploads_penulis/default.png'"
                      style="width:60px;height:60px;object-fit:cover;border-radius:6px;border:1px solid #ddd">`;
            bukaModal('modal-edit-penulis');
        });
}

function updatePenulis() {
    const fd = new FormData();
    fd.append('id',            document.getElementById('ep-id').value);
    fd.append('nama_depan',    document.getElementById('ep-nama-depan').value);
    fd.append('nama_belakang', document.getElementById('ep-nama-belakang').value);
    fd.append('user_name',     document.getElementById('ep-username').value);
    fd.append('password',      document.getElementById('ep-password').value);
    const fotoFile = document.getElementById('ep-foto').files[0];
    if (fotoFile) fd.append('foto', fotoFile);

    fetch('update_penulis.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            if (res.sukses) {
                tutupModal('modal-edit-penulis');
                tampilkanAlert('alert-penulis', res.pesan, 'success');
                muatPenulis();
            } else {
                tampilkanAlert('alert-modal-edit-penulis', res.pesan, 'danger');
            }
        });
}

function konfirmasiHapusPenulis(id, nama) {
    document.getElementById('hapus-penulis-id').value     = id;
    document.getElementById('hapus-penulis-nama').textContent = nama;
    bukaModal('modal-hapus-penulis');
}

function hapusPenulis() {
    const id = document.getElementById('hapus-penulis-id').value;
    const fd = new FormData();
    fd.append('id', id);

    fetch('hapus_penulis.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            tutupModal('modal-hapus-penulis');
            tampilkanAlert('alert-penulis', res.pesan, res.sukses ? 'success' : 'danger');
            if (res.sukses) muatPenulis();
        });
}

// ============================================================
//  ARTIKEL
// ============================================================
function muatArtikel() {
    fetch('ambil_artikel.php')
        .then(r => r.json())
        .then(data => {
            const tbody = document.getElementById('tbody-artikel');
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:#aaa">Belum ada data artikel.</td></tr>';
                return;
            }
            tbody.innerHTML = data.map(a => `
                <tr>
                    <td><img class="gambar-thumb" src="uploads_artikel/${esc(a.gambar)}" alt="gambar"></td>
                    <td>${esc(a.judul)}</td>
                    <td>${esc(a.nama_kategori)}</td>
                    <td>${esc(a.nama_depan)} ${esc(a.nama_belakang)}</td>
                    <td style="font-size:0.8rem">${esc(a.hari_tanggal)}</td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="bukaEditArtikel(${a.id})">Edit</button>
                        <button class="btn btn-danger btn-sm" onclick="konfirmasiHapusArtikel(${a.id},'${esc(a.judul)}')">Hapus</button>
                    </td>
                </tr>
            `).join('');
        });
}

function muatDropdownArtikel(selectPenulisId, selectKategoriId, idPenulisSelected, idKategoriSelected) {
    Promise.all([
        fetch('ambil_penulis.php').then(r => r.json()),
        fetch('ambil_kategori.php').then(r => r.json())
    ]).then(([penulisList, kategoriList]) => {
        const selP = document.getElementById(selectPenulisId);
        const selK = document.getElementById(selectKategoriId);

        selP.innerHTML = '<option value="">-- Pilih Penulis --</option>' +
            penulisList.map(p =>
                `<option value="${p.id}" ${p.id == idPenulisSelected ? 'selected' : ''}>
                    ${esc(p.nama_depan)} ${esc(p.nama_belakang)}
                </option>`
            ).join('');

        selK.innerHTML = '<option value="">-- Pilih Kategori --</option>' +
            kategoriList.map(k =>
                `<option value="${k.id}" ${k.id == idKategoriSelected ? 'selected' : ''}>
                    ${esc(k.nama_kategori)}
                </option>`
            ).join('');
    });
}

function bukaModalTambahArtikel() {
    document.getElementById('ta-judul').value         = '';
    document.getElementById('ta-isi').value           = '';
    document.getElementById('ta-gambar').value        = '';
    document.getElementById('ta-preview').innerHTML   = '';
    document.getElementById('alert-modal-tambah-artikel').classList.remove('show');
    muatDropdownArtikel('ta-penulis', 'ta-kategori', 0, 0);
    bukaModal('modal-tambah-artikel');
}

function simpanArtikel() {
    const fd = new FormData();
    fd.append('id_penulis',  document.getElementById('ta-penulis').value);
    fd.append('id_kategori', document.getElementById('ta-kategori').value);
    fd.append('judul',       document.getElementById('ta-judul').value);
    fd.append('isi',         document.getElementById('ta-isi').value);
    const gambarFile = document.getElementById('ta-gambar').files[0];
    if (gambarFile) fd.append('gambar', gambarFile);

    fetch('simpan_artikel.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            if (res.sukses) {
                tutupModal('modal-tambah-artikel');
                tampilkanAlert('alert-artikel', res.pesan, 'success');
                muatArtikel();
            } else {
                tampilkanAlert('alert-modal-tambah-artikel', res.pesan, 'danger');
            }
        });
}

function bukaEditArtikel(id) {
    document.getElementById('alert-modal-edit-artikel').classList.remove('show');
    document.getElementById('ea-gambar').value        = '';
    document.getElementById('ea-preview').innerHTML   = '';

    fetch('ambil_satu_artikel.php?id=' + id)
        .then(r => r.json())
        .then(res => {
            if (!res.sukses) { alert(res.pesan); return; }
            const d = res.data;
            document.getElementById('ea-id').value    = d.id;
            document.getElementById('ea-judul').value = d.judul;
            document.getElementById('ea-isi').value   = d.isi;
            document.getElementById('ea-preview').innerHTML =
                `<img src="uploads_artikel/${esc(d.gambar)}" alt="gambar"
                      style="width:60px;height:45px;object-fit:cover;border-radius:4px;border:1px solid #ddd">`;
            muatDropdownArtikel('ea-penulis', 'ea-kategori', d.id_penulis, d.id_kategori);
            bukaModal('modal-edit-artikel');
        });
}

function updateArtikel() {
    const fd = new FormData();
    fd.append('id',          document.getElementById('ea-id').value);
    fd.append('id_penulis',  document.getElementById('ea-penulis').value);
    fd.append('id_kategori', document.getElementById('ea-kategori').value);
    fd.append('judul',       document.getElementById('ea-judul').value);
    fd.append('isi',         document.getElementById('ea-isi').value);
    const gambarFile = document.getElementById('ea-gambar').files[0];
    if (gambarFile) fd.append('gambar', gambarFile);

    fetch('update_artikel.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            if (res.sukses) {
                tutupModal('modal-edit-artikel');
                tampilkanAlert('alert-artikel', res.pesan, 'success');
                muatArtikel();
            } else {
                tampilkanAlert('alert-modal-edit-artikel', res.pesan, 'danger');
            }
        });
}

function konfirmasiHapusArtikel(id, judul) {
    document.getElementById('hapus-artikel-id').value         = id;
    document.getElementById('hapus-artikel-judul').textContent = judul;
    bukaModal('modal-hapus-artikel');
}

function hapusArtikel() {
    const id = document.getElementById('hapus-artikel-id').value;
    const fd = new FormData();
    fd.append('id', id);

    fetch('hapus_artikel.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            tutupModal('modal-hapus-artikel');
            tampilkanAlert('alert-artikel', res.pesan, res.sukses ? 'success' : 'danger');
            if (res.sukses) muatArtikel();
        });
}

// ============================================================
//  KATEGORI
// ============================================================
function muatKategori() {
    fetch('ambil_kategori.php')
        .then(r => r.json())
        .then(data => {
            const tbody = document.getElementById('tbody-kategori');
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3" style="text-align:center;color:#aaa">Belum ada data kategori.</td></tr>';
                return;
            }
            tbody.innerHTML = data.map(k => `
                <tr>
                    <td>${esc(k.nama_kategori)}</td>
                    <td>${esc(k.keterangan || '-')}</td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="bukaEditKategori(${k.id})">Edit</button>
                        <button class="btn btn-danger btn-sm" onclick="konfirmasiHapusKategori(${k.id},'${esc(k.nama_kategori)}')">Hapus</button>
                    </td>
                </tr>
            `).join('');
        });
}

function bukaModalTambahKategori() {
    document.getElementById('tk-nama').value        = '';
    document.getElementById('tk-keterangan').value  = '';
    document.getElementById('alert-modal-tambah-kategori').classList.remove('show');
    bukaModal('modal-tambah-kategori');
}

function simpanKategori() {
    const fd = new FormData();
    fd.append('nama_kategori', document.getElementById('tk-nama').value);
    fd.append('keterangan',    document.getElementById('tk-keterangan').value);

    fetch('simpan_kategori.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            if (res.sukses) {
                tutupModal('modal-tambah-kategori');
                tampilkanAlert('alert-kategori', res.pesan, 'success');
                muatKategori();
            } else {
                tampilkanAlert('alert-modal-tambah-kategori', res.pesan, 'danger');
            }
        });
}

function bukaEditKategori(id) {
    document.getElementById('alert-modal-edit-kategori').classList.remove('show');

    fetch('ambil_satu_kategori.php?id=' + id)
        .then(r => r.json())
        .then(res => {
            if (!res.sukses) { alert(res.pesan); return; }
            const d = res.data;
            document.getElementById('ek-id').value          = d.id;
            document.getElementById('ek-nama').value        = d.nama_kategori;
            document.getElementById('ek-keterangan').value  = d.keterangan || '';
            bukaModal('modal-edit-kategori');
        });
}

function updateKategori() {
    const fd = new FormData();
    fd.append('id',            document.getElementById('ek-id').value);
    fd.append('nama_kategori', document.getElementById('ek-nama').value);
    fd.append('keterangan',    document.getElementById('ek-keterangan').value);

    fetch('update_kategori.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            if (res.sukses) {
                tutupModal('modal-edit-kategori');
                tampilkanAlert('alert-kategori', res.pesan, 'success');
                muatKategori();
            } else {
                tampilkanAlert('alert-modal-edit-kategori', res.pesan, 'danger');
            }
        });
}

function konfirmasiHapusKategori(id, nama) {
    document.getElementById('hapus-kategori-id').value         = id;
    document.getElementById('hapus-kategori-nama').textContent = nama;
    bukaModal('modal-hapus-kategori');
}

function hapusKategori() {
    const id = document.getElementById('hapus-kategori-id').value;
    const fd = new FormData();
    fd.append('id', id);

    fetch('hapus_kategori.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            tutupModal('modal-hapus-kategori');
            tampilkanAlert('alert-kategori', res.pesan, res.sukses ? 'success' : 'danger');
            if (res.sukses) muatKategori();
        });
}

// Load awal
muatPenulis();
</script>
</body>
</html>