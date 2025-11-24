<?php
// header('Content-Type: application/json');

// Konfigurasi database
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'iot_bell'; // Ganti sesuai nama database kamu

// Kunci API — harus sama dengan yang digunakan di ESP32
$API_KEY_SERVER = 'S3cretAPIKeyReplaceThis'; // Ganti dengan yang kuat

// Koneksi ke database
$koneksi = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);

// Cek koneksi
if (!$koneksi) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed: ' . mysqli_connect_error()]);
    exit;
}
?>
