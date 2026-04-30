<?php
/**
 * ============================================================
 * File: simpan_penulis.php
 * Deskripsi: Menyimpan data penulis baru ke database.
 * Method: POST (FormData dengan file upload)
 * Response: JSON status operasi
 * ============================================================
 */

header('Content-Type: application/json');
require_once 'koneksi.php';

// Pastikan method adalah POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method tidak diizinkan."]);
    exit;
}

// ============================================================
// Validasi Input
// ============================================================
$nama_depan    = trim($_POST['nama_depan'] ?? '');
$nama_belakang = trim($_POST['nama_belakang'] ?? '');
$user_name     = trim($_POST['user_name'] ?? '');
$password      = trim($_POST['password'] ?? '');

// Validasi field wajib
if (empty($nama_depan) || empty($nama_belakang) || empty($user_name) || empty($password)) {
    http_response_code(400);
    echo json_encode([
        "status"  => "error",
        "message" => "Semua field wajib diisi (nama depan, nama belakang, username, password)."
    ]);
    exit;
}

// Validasi panjang password minimal 6 karakter
if (strlen($password) < 6) {
    http_response_code(400);
    echo json_encode([
        "status"  => "error",
        "message" => "Password minimal 6 karakter."
    ]);
    exit;
}

// Cek apakah username sudah ada
$cek = $koneksi->prepare("SELECT id FROM penulis WHERE user_name = ?");
$cek->bind_param("s", $user_name);
$cek->execute();
if ($cek->get_result()->num_rows > 0) {
    http_response_code(409);
    echo json_encode([
        "status"  => "error",
        "message" => "Username '$user_name' sudah digunakan."
    ]);
    $cek->close();
    exit;
}
$cek->close();

// ============================================================
// Upload Foto (Opsional)
// ============================================================
$nama_foto = null;

if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $file_type = $_FILES['foto']['type'];
    $file_size = $_FILES['foto']['size'];
    $max_size  = 2 * 1024 * 1024; // 2MB

    // Validasi tipe file
    if (!in_array($file_type, $allowed_types)) {
        http_response_code(400);
        echo json_encode([
            "status"  => "error",
            "message" => "Tipe file tidak diizinkan. Gunakan JPG, PNG, GIF, atau WebP."
        ]);
        exit;
    }

    // Validasi ukuran file
    if ($file_size > $max_size) {
        http_response_code(400);
        echo json_encode([
            "status"  => "error",
            "message" => "Ukuran file maksimal 2MB."
        ]);
        exit;
    }

    // Buat nama file unik
    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $nama_foto = 'penulis_' . time() . '_' . uniqid() . '.' . $ext;
    $upload_dir = 'uploads_penulis/';

    // Buat folder jika belum ada
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // Pindahkan file yang diupload
    if (!move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $nama_foto)) {
        http_response_code(500);
        echo json_encode([
            "status"  => "error",
            "message" => "Gagal mengupload foto."
        ]);
        exit;
    }
}

// ============================================================
// Simpan ke Database
// ============================================================
// Hash password menggunakan bcrypt
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

$stmt = $koneksi->prepare("INSERT INTO penulis (nama_depan, nama_belakang, user_name, password, foto) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nama_depan, $nama_belakang, $user_name, $hashed_password, $nama_foto);

if ($stmt->execute()) {
    echo json_encode([
        "status"  => "success",
        "message" => "Penulis berhasil ditambahkan.",
        "id"      => $stmt->insert_id
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status"  => "error",
        "message" => "Gagal menyimpan penulis: " . $stmt->error
    ]);
}

$stmt->close();
$koneksi->close();
