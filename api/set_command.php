<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';

$api_key   = $_POST['api_key'] ?? '';
$device_id = $_POST['device_id'] ?? '';
$command   = $_POST['command'] ?? ''; // ON / OFF

if ($api_key !== $API_KEY_SERVER) {
    echo json_encode(['status'=>'error','message'=>'Invalid API key']);
    exit;
}

if (!$device_id || !$command) {
    echo json_encode(['status'=>'error','message'=>'Missing parameters']);
    exit;
}

// Simpan command ke tabel commands
$stmt = $koneksi->prepare("INSERT INTO commands (device_id, command, status, created_at) VALUES (?, ?, 'pending', NOW())");
$stmt->bind_param("ss", $device_id, $command);
$ok = $stmt->execute();

if ($ok) echo json_encode(['status'=>'ok','message'=>'Command stored']);
else echo json_encode(['status'=>'error','message'=>$stmt->error]);
?>
