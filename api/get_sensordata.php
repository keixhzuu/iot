<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';

$result = mysqli_query($koneksi, "SELECT * FROM sensor_log ORDER BY id DESC LIMIT 1");
if ($result && mysqli_num_rows($result) > 0) {
    echo json_encode(['status'=>'ok','data'=>mysqli_fetch_assoc($result)]);
} else {
    echo json_encode(['status'=>'empty']);
}
?>
