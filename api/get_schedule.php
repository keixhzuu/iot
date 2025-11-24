<?php
header('Content-Type: application/json');
include '../config/config.php'; 

// 1. Hapus "WHERE status='aktif'" jika kolom status tidak ada
// Gunakan DISTINCT agar jika ada jam yang sama di log, tidak terambil dobel
$sql = "SELECT DISTINCT waktu FROM alarm_log ORDER BY waktu ASC";
$result = $conn->query($sql);

$jadwal = array();

while($row = $result->fetch_assoc()) {
    // $row['waktu'] isinya misal "07:30:00"
    
    // 2. Ubah string waktu menjadi Timestamp
    $timestamp = strtotime($row['waktu']);
    
    // 3. Pecah menjadi Jam dan Menit (Integer)
    // date('H') ambil jam 00-23, date('i') ambil menit 00-59
    $item = array(
        "jam" => (int)date('H', $timestamp),
        "menit" => (int)date('i', $timestamp)
    );
    
    $jadwal[] = $item;
}

// Output JSON akan menjadi seperti ini:
// [{"jam": 7, "menit": 0}, {"jam": 9, "menit": 30}]
echo json_encode($jadwal);
?>