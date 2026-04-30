<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Blog (CMS)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<!-- ============================================================ -->
<!-- TOP NAVBAR -->
<!-- ============================================================ -->
<nav class="top-navbar">
    <div class="navbar-brand">
        <div class="navbar-icon"><i class="fas fa-pen-nib"></i></div>
        <div>
            <div class="navbar-title">Sistem Manajemen Blog (CMS)</div>
            <div class="navbar-subtitle">Blog Keren</div>
        </div>
    </div>
</nav>

<!-- ============================================================ -->
<!-- WRAPPER: SIDEBAR + CONTENT -->
<!-- ============================================================ -->
<div class="page-wrapper">
    <!-- SIDEBAR (White Card) -->
    <aside class="sidebar-card">
        <div class="menu-label">MENU UTAMA</div>
        <nav class="sidebar-nav">
            <a href="#" onclick="switchTab('penulis'); return false;" id="nav-penulis" class="nav-item active">
                <i class="fas fa-user nav-icon"></i> Kelola Penulis
            </a>
            <a href="#" onclick="switchTab('artikel'); return false;" id="nav-artikel" class="nav-item">
                <i class="fas fa-file-alt nav-icon"></i> Kelola Artikel
            </a>
            <a href="#" onclick="switchTab('kategori'); return false;" id="nav-kategori" class="nav-item">
                <i class="fas fa-folder nav-icon"></i> Kelola Kategori
            </a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- ========== HALAMAN PENULIS ========== -->
        <div id="content-penulis" class="tab-content">
            <div class="content-header">
                <h2 class="page-title">Data Penulis</h2>
                <button onclick="showModal('modal-penulis'); resetFormPenulis()" class="btn btn-success btn-sm">
                    <i class="fas fa-plus me-1"></i> Tambah Penulis
                </button>
            </div>
            <div class="card">
                <div class="card-body p-0">
                    <div id="tabel-penulis" class="table-responsive">
                        <div class="text-center text-muted py-5"><i class="fas fa-spinner fa-spin me-2"></i>Memuat data...</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========== HALAMAN ARTIKEL ========== -->
        <div id="content-artikel" class="tab-content d-none">
            <div class="content-header">
                <h2 class="page-title">Data Artikel</h2>
                <button onclick="showModal('modal-artikel'); resetFormArtikel()" class="btn btn-success btn-sm">
                    <i class="fas fa-plus me-1"></i> Tambah Artikel
                </button>
            </div>
            <div class="card">
                <div class="card-body p-0">
                    <div id="tabel-artikel" class="table-responsive">
                        <div class="text-center text-muted py-5"><i class="fas fa-spinner fa-spin me-2"></i>Memuat data...</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========== HALAMAN KATEGORI ========== -->
        <div id="content-kategori" class="tab-content d-none">
            <div class="content-header">
                <h2 class="page-title">Data Kategori Artikel</h2>
                <button onclick="showModal('modal-kategori'); resetFormKategori()" class="btn btn-success btn-sm">
                    <i class="fas fa-plus me-1"></i> Tambah Kategori
                </button>
            </div>
            <div class="card">
                <div class="card-body p-0">
                    <div id="tabel-kategori" class="table-responsive">
                        <div class="text-center text-muted py-5"><i class="fas fa-spinner fa-spin me-2"></i>Memuat data...</div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- ============================================================ -->
<!-- MODAL: PENULIS -->
<!-- ============================================================ -->
<div class="modal fade" id="modal-penulis" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark" id="modal-penulis-title">Tambah Penulis</h5>
            </div>
            <form id="form-penulis" onsubmit="submitPenulis(event)" enctype="multipart/form-data">
                <div class="modal-body px-4">
                    <hr class="mt-0 mb-4" style="opacity: 0.1;">
                    <input type="hidden" id="penulis-id" name="id">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted fw-semibold small mb-1">Nama Depan</label>
                            <input type="text" id="penulis-nama-depan" name="nama_depan" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted fw-semibold small mb-1">Nama Belakang</label>
                            <input type="text" id="penulis-nama-belakang" name="nama_belakang" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold small mb-1">Username</label>
                        <input type="text" id="penulis-username" name="user_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold small mb-1" id="label-password-penulis">Password</label>
                        <input type="password" id="penulis-password" name="password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold small mb-1" id="label-foto-penulis">Foto Profil</label>
                        <input type="file" id="penulis-foto" name="foto" accept="image/*" class="form-control">
                        <div id="penulis-foto-preview" class="mt-2 d-none">
                            <img src="" alt="Preview" class="rounded-circle" style="width:50px;height:50px;object-fit:cover;">
                        </div>
                    </div>
                    <hr class="mb-0 mt-4" style="opacity: 0.1;">
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4 pt-2">
                    <button type="button" class="btn btn-secondary text-white px-4" style="background-color: #a3a3a3; border-color: #a3a3a3; font-weight: 600;" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btn-submit-penulis" class="btn btn-success px-4" style="background-color: #4ade80; border-color: #4ade80; font-weight: 600;">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL: KATEGORI -->
<!-- ============================================================ -->
<div class="modal fade" id="modal-kategori" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-kategori-title">Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-kategori" onsubmit="submitKategori(event)">
                <div class="modal-body">
                    <input type="hidden" id="kategori-id" name="id">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" id="kategori-nama" name="nama_kategori" class="form-control" placeholder="Masukkan nama kategori" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <input type="text" id="kategori-keterangan" name="keterangan" class="form-control" placeholder="Deskripsi singkat kategori">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btn-submit-kategori" class="btn btn-success">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL: ARTIKEL -->
<!-- ============================================================ -->
<div class="modal fade" id="modal-artikel" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-artikel-title">Tambah Artikel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-artikel" onsubmit="submitArtikel(event)" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" id="artikel-id" name="id">
                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" id="artikel-judul" name="judul" class="form-control" placeholder="Judul artikel..." required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Penulis</label>
                            <select id="artikel-penulis" name="id_penulis" class="form-select" required>
                                <option value="">-- Pilih Penulis --</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <select id="artikel-kategori" name="id_kategori" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Isi Artikel</label>
                        <textarea id="artikel-isi" name="isi" class="form-control" rows="4" placeholder="Tulis isi artikel di sini..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" id="label-gambar">Gambar</label>
                        <input type="file" id="artikel-gambar" name="gambar" accept="image/*" class="form-control">
                        <div id="artikel-gambar-preview" class="mt-2 d-none">
                            <img src="" alt="Preview" class="rounded" style="max-height:100px;object-fit:cover;">
                        </div>
                    </div>
                    <input type="hidden" id="artikel-tanggal" name="tanggal_publikasi">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btn-submit-artikel" class="btn btn-success">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL: KONFIRMASI HAPUS -->
<!-- ============================================================ -->
<div class="modal fade" id="modal-hapus" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content text-center">
            <div class="modal-body py-4">
                <div class="hapus-icon-circle mx-auto mb-3">
                    <i class="fas fa-trash-alt"></i>
                </div>
                <h5 class="fw-bold mb-2">Hapus data ini?</h5>
                <p id="hapus-message" class="text-muted small mb-4">Data yang dihapus tidak dapat dikembalikan.</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button id="btn-konfirmasi-hapus" class="btn btn-danger">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- TOAST -->
<div id="toast-container" class="position-fixed top-0 end-0 p-3" style="z-index:9999;"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/app.js"></script>
</body>
</html>
