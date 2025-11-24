<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';

$jadwal = $_POST['jadwal'] ?? '';

if (!$jadwal) {
    echo json_encode(['status'=>'error','message'=>'Missing jadwal']);
    exit;
}

$stmt = $koneksi->prepare("INSERT INTO alarm_log (waktu, jadwal) VALUES (NOW(), ?)");
$stmt->bind_param("s", $jadwal);
$ok = $stmt->execute();

if ($ok) echo json_encode(['status'=>'ok']);
else echo json_encode(['status'=>'error','message'=>$stmt->error]);
?>
