/**
 * ============================================================
 * BlogCMS - JavaScript (Bootstrap 5 + Fetch API)
 * CRUD asynchronous tanpa reload halaman
 * ============================================================
 */

// ============================================================
// UTILITY
// ============================================================

function showToast(message, type = 'success') {
    Swal.fire({
        title: type === 'success' ? 'Berhasil' : 'Gagal',
        text: message,
        icon: type === 'success' ? 'success' : 'error',
        confirmButtonText: 'OK',
        confirmButtonColor: type === 'success' ? '#28a745' : '#dc3545'
    });
}

function showModal(id) {
    new bootstrap.Modal(document.getElementById(id)).show();
}

function hideModal(id) {
    const m = bootstrap.Modal.getInstance(document.getElementById(id));
    if (m) m.hide();
}

function switchTab(tab) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('d-none'));
    document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
    document.getElementById('content-' + tab).classList.remove('d-none');
    document.getElementById('nav-' + tab).classList.add('active');
    if (tab === 'penulis') loadPenulis();
    else if (tab === 'kategori') loadKategori();
    else if (tab === 'artikel') loadArtikel();
}

function formatTanggal(dateStr) {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) +
        ' ' + d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
}

function esc(str) {
    if (!str) return '';
    const d = document.createElement('div');
    d.textContent = str;
    return d.innerHTML;
}

function truncate(str, len = 60) {
    if (!str) return '';
    return str.length > len ? str.substring(0, len) + '...' : str;
}

// ============================================================
// MODUL PENULIS
// ============================================================

async function loadPenulis() {
    const container = document.getElementById('tabel-penulis');
    try {
        const res = await fetch('ambil_penulis.php');
        const json = await res.json();
        if (json.status !== 'success' || !json.data.length) {
            container.innerHTML = `<div class="empty-state"><i class="fas fa-users"></i><p>Belum ada data penulis.</p></div>`;
            return;
        }
        let html = `<table class="table">
            <thead><tr><th>Foto</th><th>Nama Lengkap</th><th>Username</th><th>Password</th><th>Tanggal</th><th>Aksi</th></tr></thead><tbody>`;
        json.data.forEach(p => {
            const foto = p.foto
                ? `<img src="uploads_penulis/${p.foto}" class="rounded-circle" style="width:36px;height:36px;object-fit:cover;">`
                : `<img src="assets/default-avatar.jpg" class="rounded-circle" style="width:36px;height:36px;object-fit:cover;">`;
            html += `<tr>
                <td>${foto}</td>
                <td class="fw-medium">${esc(p.nama_depan)} ${esc(p.nama_belakang)}</td>
                <td>${esc(p.user_name)}</td>
                <td class="text-muted"><span title="Enkripsi Bcrypt" style="font-family: monospace;">${p.password ? p.password.substring(0, 15) + '...' : '********'}</span></td>
                <td class="text-muted">${formatTanggal(p.created_at)}</td>
                <td style="white-space:nowrap;">
                    <button onclick="editPenulis(${p.id})" class="btn btn-sm btn-success me-1"><i class="fas fa-edit me-1"></i>Edit</button>
                    <button onclick="konfirmasiHapus('penulis', ${p.id}, '${esc(p.nama_depan)}')" class="btn btn-sm btn-danger"><i class="fas fa-trash me-1"></i>Hapus</button>
                </td>
            </tr>`;
        });
        html += '</tbody></table>';
        container.innerHTML = html;
    } catch (err) {
        container.innerHTML = `<div class="empty-state text-danger"><i class="fas fa-exclamation-triangle"></i><p>${err.message}</p></div>`;
    }
}

function resetFormPenulis() {
    document.getElementById('form-penulis').reset();
    document.getElementById('penulis-id').value = '';
    document.getElementById('modal-penulis-title').textContent = 'Tambah Penulis';
    document.getElementById('btn-submit-penulis').textContent = 'Simpan Data';
    document.getElementById('penulis-password').required = true;
    
    // Set labels for Add Mode
    document.getElementById('label-password-penulis').textContent = 'Password';
    document.getElementById('label-foto-penulis').textContent = 'Foto Profil';
    
    document.getElementById('penulis-foto-preview').classList.add('d-none');
}

async function submitPenulis(e) {
    e.preventDefault();
    const id = document.getElementById('penulis-id').value;
    const formData = new FormData(document.getElementById('form-penulis'));
    const url = id ? 'update_penulis.php' : 'simpan_penulis.php';

    if (!formData.get('nama_depan').trim() || !formData.get('nama_belakang').trim() || !formData.get('user_name').trim()) {
        showToast('Semua field wajib harus diisi!', 'error'); return;
    }
    if (!id && formData.get('password').trim().length < 6) {
        showToast('Password minimal 6 karakter!', 'error'); return;
    }

    const btn = document.getElementById('btn-submit-penulis');
    const origText = btn.textContent;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Menyimpan...';

    try {
        const res = await fetch(url, { method: 'POST', body: formData });
        const json = await res.json();
        if (json.status === 'success') {
            showToast(json.message); hideModal('modal-penulis'); loadPenulis();
        } else { showToast(json.message, 'error'); }
    } catch (err) { showToast('Error: ' + err.message, 'error'); }
    finally { btn.disabled = false; btn.textContent = origText; }
}

async function editPenulis(id) {
    try {
        const res = await fetch('ambil_satu_penulis.php?id=' + id);
        const json = await res.json();
        if (json.status !== 'success') { showToast(json.message, 'error'); return; }
        const p = json.data;
        document.getElementById('penulis-id').value = p.id;
        document.getElementById('penulis-nama-depan').value = p.nama_depan;
        document.getElementById('penulis-nama-belakang').value = p.nama_belakang;
        document.getElementById('penulis-username').value = p.user_name;
        document.getElementById('penulis-password').value = '';
        document.getElementById('penulis-password').required = false;
        
        // Set labels for Edit Mode
        document.getElementById('label-password-penulis').textContent = 'Password Baru (kosongkan jika tidak diganti)';
        document.getElementById('label-foto-penulis').textContent = 'Foto Profil (kosongkan jika tidak diganti)';
        
        document.getElementById('modal-penulis-title').textContent = 'Edit Penulis';
        document.getElementById('btn-submit-penulis').textContent = 'Simpan Perubahan';
        const preview = document.getElementById('penulis-foto-preview');
        if (p.foto) { preview.classList.remove('d-none'); preview.querySelector('img').src = 'uploads_penulis/' + p.foto; }
        else { preview.classList.add('d-none'); }
        showModal('modal-penulis');
    } catch (err) { showToast('Gagal memuat: ' + err.message, 'error'); }
}

// ============================================================
// MODUL KATEGORI
// ============================================================

async function loadKategori() {
    const container = document.getElementById('tabel-kategori');
    try {
        const res = await fetch('ambil_kategori.php');
        const json = await res.json();
        if (json.status !== 'success' || !json.data.length) {
            container.innerHTML = `<div class="empty-state"><i class="fas fa-tags"></i><p>Belum ada data kategori.</p></div>`;
            return;
        }
        let html = `<table class="table">
            <thead><tr><th>Nama Kategori</th><th>Keterangan</th><th>Aksi</th></tr></thead><tbody>`;
        json.data.forEach(k => {
            html += `<tr>
                <td><span class="badge-kategori">${esc(k.nama_kategori)}</span></td>
                <td class="text-muted">${esc(k.keterangan || '-')}</td>
                <td style="white-space:nowrap;">
                    <button onclick="editKategori(${k.id})" class="btn btn-sm btn-success me-1"><i class="fas fa-edit me-1"></i>Edit</button>
                    <button onclick="konfirmasiHapus('kategori', ${k.id}, '${esc(k.nama_kategori)}')" class="btn btn-sm btn-danger"><i class="fas fa-trash me-1"></i>Hapus</button>
                </td>
            </tr>`;
        });
        html += '</tbody></table>';
        container.innerHTML = html;
    } catch (err) {
        container.innerHTML = `<div class="empty-state text-danger"><i class="fas fa-exclamation-triangle"></i><p>${err.message}</p></div>`;
    }
}

function resetFormKategori() {
    document.getElementById('form-kategori').reset();
    document.getElementById('kategori-id').value = '';
    document.getElementById('modal-kategori-title').textContent = 'Tambah Kategori';
    document.getElementById('btn-submit-kategori').textContent = 'Simpan Data';
}

async function submitKategori(e) {
    e.preventDefault();
    const id = document.getElementById('kategori-id').value;
    const nama = document.getElementById('kategori-nama').value.trim();
    const keterangan = document.getElementById('kategori-keterangan').value.trim();
    if (!nama) { showToast('Nama kategori wajib diisi!', 'error'); return; }

    const url = id ? 'update_kategori.php' : 'simpan_kategori.php';
    const body = { nama_kategori: nama, keterangan: keterangan };
    if (id) body.id = parseInt(id);

    const btn = document.getElementById('btn-submit-kategori');
    const origText = btn.textContent;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Menyimpan...';

    try {
        const res = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body)
        });
        const json = await res.json();
        if (json.status === 'success') {
            showToast(json.message); hideModal('modal-kategori'); loadKategori();
        } else { showToast(json.message, 'error'); }
    } catch (err) { showToast('Error: ' + err.message, 'error'); }
    finally { btn.disabled = false; btn.textContent = origText; }
}

async function editKategori(id) {
    try {
        const res = await fetch('ambil_satu_kategori.php?id=' + id);
        const json = await res.json();
        if (json.status !== 'success') { showToast(json.message, 'error'); return; }
        document.getElementById('kategori-id').value = json.data.id;
        document.getElementById('kategori-nama').value = json.data.nama_kategori;
        document.getElementById('kategori-keterangan').value = json.data.keterangan || '';
        document.getElementById('modal-kategori-title').textContent = 'Edit Kategori';
        document.getElementById('btn-submit-kategori').textContent = 'Simpan Perubahan';
        showModal('modal-kategori');
    } catch (err) { showToast('Gagal memuat: ' + err.message, 'error'); }
}

// ============================================================
// MODUL ARTIKEL
// ============================================================

async function loadDropdowns() {
    try {
        const [rP, rK] = await Promise.all([fetch('ambil_penulis.php'), fetch('ambil_kategori.php')]);
        const jP = await rP.json();
        const jK = await rK.json();

        const selP = document.getElementById('artikel-penulis');
        selP.innerHTML = '<option value="">-- Pilih Penulis --</option>';
        if (jP.status === 'success') jP.data.forEach(p => {
            selP.innerHTML += `<option value="${p.id}">${esc(p.nama_depan)} ${esc(p.nama_belakang)}</option>`;
        });

        const selK = document.getElementById('artikel-kategori');
        selK.innerHTML = '<option value="">-- Pilih Kategori --</option>';
        if (jK.status === 'success') jK.data.forEach(k => {
            selK.innerHTML += `<option value="${k.id}">${esc(k.nama_kategori)}</option>`;
        });
    } catch (err) { console.error('Gagal memuat dropdown:', err); }
}

async function loadArtikel() {
    const container = document.getElementById('tabel-artikel');
    try {
        const res = await fetch('ambil_artikel.php');
        const json = await res.json();
        if (json.status !== 'success' || !json.data.length) {
            container.innerHTML = `<div class="empty-state"><i class="fas fa-newspaper"></i><p>Belum ada data artikel.</p></div>`;
            return;
        }
        let html = `<table class="table">
            <thead><tr><th>Gambar</th><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Tanggal</th><th>Aksi</th></tr></thead><tbody>`;
        json.data.forEach(a => {
            const gambar = a.gambar
                ? `<img src="uploads_artikel/${a.gambar}" class="img-thumb">`
                : `<div class="img-placeholder"><i class="fas fa-image"></i></div>`;
            html += `<tr>
                <td>${gambar}</td>
                <td class="fw-medium">${esc(truncate(a.judul, 40))}</td>
                <td><span class="badge-kategori">${esc(a.nama_kategori || '-')}</span></td>
                <td>${esc(a.nama_penulis || '-')}</td>
                <td class="text-muted" style="white-space:nowrap;">${formatTanggal(a.tanggal_publikasi)}</td>
                <td style="white-space:nowrap;">
                    <button onclick="editArtikel(${a.id})" class="btn btn-sm btn-success me-1"><i class="fas fa-edit me-1"></i>Edit</button>
                    <button onclick="konfirmasiHapus('artikel', ${a.id}, '${esc(truncate(a.judul, 25))}')" class="btn btn-sm btn-danger"><i class="fas fa-trash me-1"></i>Hapus</button>
                </td>
            </tr>`;
        });
        html += '</tbody></table>';
        container.innerHTML = html;
    } catch (err) {
        container.innerHTML = `<div class="empty-state text-danger"><i class="fas fa-exclamation-triangle"></i><p>${err.message}</p></div>`;
    }
}

function resetFormArtikel() {
    document.getElementById('form-artikel').reset();
    document.getElementById('artikel-id').value = '';
    document.getElementById('modal-artikel-title').textContent = 'Tambah Artikel';
    document.getElementById('btn-submit-artikel').textContent = 'Simpan Data';
    document.getElementById('label-gambar').textContent = 'Gambar';
    document.getElementById('artikel-gambar-preview').classList.add('d-none');
    const now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    document.getElementById('artikel-tanggal').value = now.toISOString().slice(0, 16);
    loadDropdowns();
}

async function submitArtikel(e) {
    e.preventDefault();
    const id = document.getElementById('artikel-id').value;
    const formData = new FormData(document.getElementById('form-artikel'));
    const url = id ? 'update_artikel.php' : 'simpan_artikel.php';

    if (!formData.get('id_penulis') || !formData.get('id_kategori') || !formData.get('judul').trim() || !formData.get('isi').trim()) {
        showToast('Semua field wajib harus diisi!', 'error'); return;
    }

    const btn = document.getElementById('btn-submit-artikel');
    const origText = btn.textContent;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Menyimpan...';

    try {
        const res = await fetch(url, { method: 'POST', body: formData });
        const json = await res.json();
        if (json.status === 'success') {
            showToast(json.message); hideModal('modal-artikel'); loadArtikel();
        } else { showToast(json.message, 'error'); }
    } catch (err) { showToast('Error: ' + err.message, 'error'); }
    finally { btn.disabled = false; btn.textContent = origText; }
}

async function editArtikel(id) {
    await loadDropdowns();
    try {
        const res = await fetch('ambil_satu_artikel.php?id=' + id);
        const json = await res.json();
        if (json.status !== 'success') { showToast(json.message, 'error'); return; }
        const a = json.data;
        document.getElementById('artikel-id').value = a.id;
        document.getElementById('artikel-penulis').value = a.id_penulis;
        document.getElementById('artikel-kategori').value = a.id_kategori;
        document.getElementById('artikel-judul').value = a.judul;
        document.getElementById('artikel-isi').value = a.isi;
        if (a.tanggal_publikasi) {
            const d = new Date(a.tanggal_publikasi);
            d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
            document.getElementById('artikel-tanggal').value = d.toISOString().slice(0, 16);
        }
        document.getElementById('modal-artikel-title').textContent = 'Edit Artikel';
        document.getElementById('btn-submit-artikel').textContent = 'Simpan Perubahan';
        document.getElementById('label-gambar').textContent = 'Gambar (kosongkan jika tidak diganti)';
        const preview = document.getElementById('artikel-gambar-preview');
        if (a.gambar) { preview.classList.remove('d-none'); preview.querySelector('img').src = 'uploads_artikel/' + a.gambar; }
        else { preview.classList.add('d-none'); }
        showModal('modal-artikel');
    } catch (err) { showToast('Gagal memuat: ' + err.message, 'error'); }
}

// ============================================================
// HAPUS (UNIVERSAL)
// ============================================================

function konfirmasiHapus(tipe, id, nama) {
    document.getElementById('hapus-message').textContent = 'Data yang dihapus tidak dapat dikembalikan.';
    document.getElementById('btn-konfirmasi-hapus').onclick = () => {
        if (tipe === 'penulis') hapusData('hapus_penulis.php', id, 'penulis');
        else if (tipe === 'kategori') hapusData('hapus_kategori.php', id, 'kategori');
        else if (tipe === 'artikel') hapusData('hapus_artikel.php', id, 'artikel');
    };
    showModal('modal-hapus');
}

async function hapusData(url, id, tipe) {
    try {
        const res = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        });
        const json = await res.json();
        if (json.status === 'success') {
            showToast(json.message); hideModal('modal-hapus');
            if (tipe === 'penulis') loadPenulis();
            else if (tipe === 'kategori') loadKategori();
            else if (tipe === 'artikel') loadArtikel();
        } else { showToast(json.message, 'error'); }
    } catch (err) { showToast('Gagal menghapus: ' + err.message, 'error'); }
}

// ============================================================
// FILE PREVIEW
// ============================================================

document.getElementById('penulis-foto').addEventListener('change', function(e) {
    const preview = document.getElementById('penulis-foto-preview');
    if (e.target.files && e.target.files[0]) {
        const reader = new FileReader();
        reader.onload = ev => { preview.classList.remove('d-none'); preview.querySelector('img').src = ev.target.result; };
        reader.readAsDataURL(e.target.files[0]);
    }
});

document.getElementById('artikel-gambar').addEventListener('change', function(e) {
    const preview = document.getElementById('artikel-gambar-preview');
    if (e.target.files && e.target.files[0]) {
        const reader = new FileReader();
        reader.onload = ev => { preview.classList.remove('d-none'); preview.querySelector('img').src = ev.target.result; };
        reader.readAsDataURL(e.target.files[0]);
    }
});

// ============================================================
// INIT
// ============================================================
document.addEventListener('DOMContentLoaded', () => { loadPenulis(); });
