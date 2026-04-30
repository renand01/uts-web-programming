<?php
/**
 * ============================================================
 * File: koneksi.php
 * Deskripsi: File konfigurasi koneksi ke database MySQL.
 * Database: db_blog
 * ============================================================
 */

// Konfigurasi database
$host   = "localhost";
$user   = "root";
$pass   = "mimin";
$dbname = "db_blog";

// Membuat koneksi ke MySQL menggunakan MySQLi
$koneksi = new mysqli($host, $user, $pass, $dbname);

// Cek apakah koneksi berhasil
if ($koneksi->connect_error) {
    // Kirim response JSON jika koneksi gagal
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode([
        "status"  => "error",
        "message" => "Koneksi database gagal: " . $koneksi->connect_error
    ]);
    exit;
}

// Set charset ke UTF-8 untuk mendukung karakter Indonesia
$koneksi->set_charset("utf8mb4");
