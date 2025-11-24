<?php
// logic/auto_alarm.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/alarm_utils.php';

function auto_trigger_from_sensor($koneksi, $device_id = '') {
    trigger_alarm($koneksi, $device_id, 'sensor:kebakaran');
}
?>
