<?php
// logic/control_alarm.php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/alarm_utils.php';

$api_key   = $_POST['api_key'] ?? '';
$device_id = $_POST['device_id'] ?? '';
$action    = strtoupper(trim($_POST['action'] ?? ''));

if ($api_key !== $API_KEY_SERVER) {
    echo json_encode(['status'=>'error','message'=>'Invalid API key']);
    exit;
}

if ($action === 'ON') {
    trigger_alarm($koneksi, $device_id, 'manual:ON');
    echo json_encode(['status'=>'ok','message'=>'Alarm dihidupkan']);
} elseif ($action === 'OFF') {
    clear_alarm($koneksi, $device_id, 'manual:OFF');
    echo json_encode(['status'=>'ok','message'=>'Alarm dimatikan']);
} else {
    echo json_encode(['status'=>'error','message'=>'Invalid action (use ON/OFF)']);
}
?>
