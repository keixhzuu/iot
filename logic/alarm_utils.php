<?php
// logic/alarm_utils.php
require_once __DIR__ . '/../config/config.php';

function trigger_alarm($koneksi, $device_id, $jadwal = 'manual:ON') {
    $stmt = $koneksi->prepare("INSERT INTO alarm_log (waktu, jadwal) VALUES (NOW(), ?)");
    $stmt->bind_param("s", $jadwal);
    $stmt->execute();
    $stmt->close();

    if (!empty($device_id)) {
        $cmd = 'ON';
        $pstmt = $koneksi->prepare("INSERT INTO commands (device_id, command, status, created_at) VALUES (?, ?, 'pending', NOW())");
        $pstmt->bind_param("ss", $device_id, $cmd);
        $pstmt->execute();
        $pstmt->close();
    }
}

function clear_alarm($koneksi, $device_id, $jadwal = 'manual:OFF') {
    $stmt = $koneksi->prepare("INSERT INTO alarm_log (waktu, jadwal) VALUES (NOW(), ?)");
    $stmt->bind_param("s", $jadwal);
    $stmt->execute();
    $stmt->close();

    if (!empty($device_id)) {
        $cmd = 'OFF';
        $pstmt = $koneksi->prepare("INSERT INTO commands (device_id, command, status, created_at) VALUES (?, ?, 'pending', NOW())");
        $pstmt->bind_param("ss", $device_id, $cmd);
        $pstmt->execute();
        $pstmt->close();
    }
}
?>
