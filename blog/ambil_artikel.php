<?php

header('Content-Type: application/json');
require_once 'koneksi.php';

$query = "SELECT 
            a.id, 
            a.id_penulis, 
            a.id_kategori, 
            a.judul, 
            a.isi, 
            a.gambar, 
            a.tanggal_publikasi,
            CONCAT(p.nama_depan, ' ', p.nama_belakang) AS nama_penulis,
            k.nama_kategori
          FROM artikel a
          LEFT JOIN penulis p ON a.id_penulis = p.id
          LEFT JOIN kategori k ON a.id_kategori = k.id
          ORDER BY a.id DESC";

$result = $koneksi->query($query);

if (!$result) {
    http_response_code(500);
    echo json_encode([
        "status"  => "error",
        "message" => "Gagal mengambil data artikel: " . $koneksi->error
    ]);
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    "status" => "success",
    "data"   => $data
]);

$koneksi->close();
