<?php
/**
 * ============================================================
 * File: update_penulis.php
 * Deskripsi: Mengupdate data penulis berdasarkan ID.
 * Method: POST (FormData dengan file upload opsional)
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
$id            = intval($_POST['id'] ?? 0);
$nama_depan    = trim($_POST['nama_depan'] ?? '');
$nama_belakang = trim($_POST['nama_belakang'] ?? '');
$user_name     = trim($_POST['user_name'] ?? '');
$password      = trim($_POST['password'] ?? '');

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "ID penulis tidak valid."]);
    exit;
}

if (empty($nama_depan) || empty($nama_belakang) || empty($user_name)) {
    http_response_code(400);
    echo json_encode([
        "status"  => "error",
        "message" => "Nama depan, nama belakang, dan username wajib diisi."
    ]);
    exit;
}

// Cek apakah penulis ada
$cek = $koneksi->prepare("SELECT id, foto FROM penulis WHERE id = ?");
$cek->bind_param("i", $id);
$cek->execute();
$result = $cek->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Penulis tidak ditemukan."]);
    $cek->close();
    exit;
}

$penulis_lama = $result->fetch_assoc();
$cek->close();

// Cek apakah username sudah dipakai oleh penulis lain
$cek2 = $koneksi->prepare("SELECT id FROM penulis WHERE user_name = ? AND id != ?");
$cek2->bind_param("si", $user_name, $id);
$cek2->execute();
if ($cek2->get_result()->num_rows > 0) {
    http_response_code(409);
    echo json_encode(["status" => "error", "message" => "Username sudah digunakan oleh penulis lain."]);
    $cek2->close();
    exit;
}
$cek2->close();

// ============================================================
// Upload Foto Baru (Jika Ada)
// ============================================================
$nama_foto = $penulis_lama['foto']; // Gunakan foto lama sebagai default

if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $file_type = $_FILES['foto']['type'];
    $file_size = $_FILES['foto']['size'];
    $max_size  = 2 * 1024 * 1024; // 2MB

    if (!in_array($file_type, $allowed_types)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Tipe file tidak diizinkan."]);
        exit;
    }

    if ($file_size > $max_size) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Ukuran file maksimal 2MB."]);
        exit;
    }

    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $nama_foto = 'penulis_' . time() . '_' . uniqid() . '.' . $ext;
    $upload_dir = 'uploads_penulis/';

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    if (!move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $nama_foto)) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Gagal mengupload foto."]);
        exit;
    }

    // Hapus foto lama jika ada
    if (!empty($penulis_lama['foto']) && file_exists($upload_dir . $penulis_lama['foto'])) {
        unlink($upload_dir . $penulis_lama['foto']);
    }
}

// ============================================================
// Update Database
// ============================================================
if (!empty($password)) {
    // Update dengan password baru
    if (strlen($password) < 6) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Password minimal 6 karakter."]);
        exit;
    }
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $koneksi->prepare("UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=?, password=?, foto=? WHERE id=?");
    $stmt->bind_param("sssssi", $nama_depan, $nama_belakang, $user_name, $hashed_password, $nama_foto, $id);
} else {
    // Update tanpa mengubah password
    $stmt = $koneksi->prepare("UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=?, foto=? WHERE id=?");
    $stmt->bind_param("ssssi", $nama_depan, $nama_belakang, $user_name, $nama_foto, $id);
}

if ($stmt->execute()) {
    echo json_encode([
        "status"  => "success",
        "message" => "Data penulis berhasil diperbarui."
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status"  => "error",
        "message" => "Gagal memperbarui data: " . $stmt->error
    ]);
}

$stmt->close();
$koneksi->close();
