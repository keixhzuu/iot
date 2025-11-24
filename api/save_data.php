<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';

$api    = $_POST['api'] ?? '';
$cahaya = $_POST['cahaya'] ?? '';
$device_id = $_POST['device_id'] ?? ''; // tambahkan kalau ESP32 kirim device_id

if (!$api || !$cahaya) {
    echo json_encode(['status' => 'error', 'message' => 'Missing parameters']);
    exit;
}

$stmt = $koneksi->prepare("INSERT INTO sensor_log (waktu, api, cahaya) VALUES (NOW(), ?, ?)");
$stmt->bind_param("ss", $api, $cahaya);
$ok = $stmt->execute();

if ($ok) {
    // ✅ Data sensor berhasil disimpan
    // Tambahkan logika auto-alarm di sini
    if ($api === 'kebakaran') {
        require_once __DIR__ . '/../logic/auto_alarm.php';
        auto_trigger_from_sensor($koneksi, $device_id);
    }

    echo json_encode(['status'=>'ok']);
} else {
    echo json_encode(['status'=>'error','message'=>$stmt->error]);
}
?>
