<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';

// Ambil parameter
$device_id = $_GET['device_id'] ?? '';
$api_key   = $_GET['api_key'] ?? '';

// Validasi parameter dasar
if (empty($device_id) || empty($api_key)) {
    echo json_encode(['status' => 'error', 'message' => 'Missing parameters']);
    exit;
}

// Validasi API Key
if ($api_key !== $API_KEY_SERVER) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid API key']);
    exit;
}

// Amankan input dari SQL injection
$device_id_safe = mysqli_real_escape_string($koneksi, $device_id);

// Ambil command dengan status pending
$sql = "
    SELECT id, command, payload
    FROM commands
    WHERE device_id = '$device_id_safe'
    AND status = 'pending'
    ORDER BY created_at ASC
    LIMIT 1
";
$result = mysqli_query($koneksi, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $cmd = mysqli_fetch_assoc($result);

    // Kirim perintah ke perangkat
    echo json_encode([
        'status' => 'ok',
        'command_id' => $cmd['id'],
        'command' => $cmd['command'],
        'payload' => $cmd['payload']
    ]);

    // Update status menjadi "sent"
    $update = $koneksi->prepare("UPDATE commands SET status='sent', sent_at=NOW() WHERE id=?");
    $update->bind_param("i", $cmd['id']);
    $update->execute();

} else {
    echo json_encode(['status' => 'empty']);
}
?>
