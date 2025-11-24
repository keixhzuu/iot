<?php
header('Content-Type: application/json');
require_once '../config/config.php'; // Pastikan path koneksi benar

// 1. Ambil data waktu dari tabel (gunakan DISTINCT agar tidak dobel)
// Sesuaikan nama tabel dengan database kamu (misal: alarm_log atau jadwal_bel)
$sql = "SELECT DISTINCT waktu FROM alarm_log WHERE status='aktif' ORDER BY waktu ASC";
$result = $koneksi->query($sql);

$jadwal = array();

if ($result) {
    while($row = $result->fetch_assoc()) {
        // Format di database: "07:30:00" (String)
        // Kita harus pecah jadi Jam dan Menit (Integer) untuk ESP32
        
        $timeString = $row['waktu'];
        $timestamp = strtotime($timeString); // Ubah string ke waktu komputer
        
        $item = array(
            "jam" => (int)date('H', $timestamp),   // Ambil jam (contoh: 7)
            "menit" => (int)date('i', $timestamp)  // Ambil menit (contoh: 30)
        );
        
        $jadwal[] = $item;
    }
}

// Output JSON ke ESP32: [{"jam":7, "menit":0}, {"jam":12, "menit":30}]
echo json_encode($jadwal);
?>