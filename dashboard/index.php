<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
  <style>
    body {font-family: "Tiktok Sans", sans-serif; background:#000; color:white; padding:2rem 0;}
    .page-wrapper {max-width:800px; margin:auto; background:#212529; padding:2rem; border-radius:12px;}
    .toggle-big {position:relative; display:inline-block; width:80px; height:40px;}
    .toggle-big input {opacity:0; width:0; height:0;}
    .slider {position:absolute; cursor:pointer; top:0; left:0; right:0; bottom:0; background:#0b0b0b; transition:0.4s; outline:1.5px solid #ff7f96; border-radius:40px;}
    .slider:before {content:""; position:absolute; height:32px; width:32px; left:4px; bottom:4px; background:#fff; border-radius:50%; transition:0.4s;}
    input:checked + .slider {background:#ff7f96;}
    input:checked + .slider:before {transform:translateX(40px);}
    .modal-content {background:#1a1a1a; color:#f2f2f2;}
    .btn-close {filter:invert(1);}
  </style>
  <title>Dashboard IoT Bell</title>
</head>
<body>

<?php
// --- BAGIAN PHP DIPINDAH KE SINI (DI DALAM BODY, PALING ATAS) ---
require_once "../config/config.php";

// Inisialisasi variabel agar tidak error "Undefined"
$alarms = [];
$riwayat = [];
$message = "";

// Tambah alarm baru
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $jadwal_jam = $_POST["alarmTime"] ?? '';
    if (!empty($jadwal_jam)) {
        $waktu = date("Y-m-d H:i:s");
        $stmt = $koneksi->prepare("INSERT INTO alarm_log (waktu, jadwal_jam) VALUES (?, ?)");
        $stmt->bind_param("ss", $waktu, $jadwal_jam);
        $stmt->execute();
        $stmt->close();
        $message = "Alarm berhasil ditambahkan!";
    } else {
        $message = "Waktu alarm harus diisi.";
    }
}

// Ambil data alarm
$result = $koneksi->query("SELECT * FROM alarm_log ORDER BY id DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $alarms[] = $row;
    }
}

// Ambil data sensor log
$resultSensor = $koneksi->query("SELECT * FROM sensor_log ORDER BY id DESC LIMIT 20");
if ($resultSensor) {
    while ($row = $resultSensor->fetch_assoc()) {
        $riwayat[] = $row;
    }
}
// --- AKHIR BAGIAN PHP ---
?>

<div class="page-wrapper">
  <h1 class="text-center mb-4">Smart School Bell Dashboard</h1>

  <?php if (!empty($message)): ?>
    <div class="alert alert-info text-center"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <div class="row justify-content-start g-0">
    <div class="col-auto">
      <label class="toggle-big">
        <input type="checkbox" id="myToggle" />
        <span class="slider"></span>
      </label>
    </div>
    <div class="col-auto d-flex align-items-center" style="padding:0 16px">
      <p class="mb-0" id="alarmStatus">Alarm Kebakaran : OFF</p>
    </div>
  </div>

  <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
    <div id="toggleToast" class="toast align-items-center text-white bg-danger border-0" role="alert">
      <div class="d-flex">
        <div class="toast-body">Ada Kebakaran! Harap mengungsi segera!</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>
  </div>

  <br><br>

  <div class="d-flex justify-content-between align-items-center">
    <h3>Pengaturan Alarm</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#alarmModal" style="background:#ff7f96;border:#ff7f96">Tambah Alarm</button>
  </div>

  <table class="table table-dark mt-3">
    <thead><tr><th>ID</th><th>Waktu Input</th><th>Jadwal</th></tr></thead>
    <tbody>
      <?php foreach ($alarms as $a): ?>
        <tr>
          <td><?= $a["id"] ?></td>
          <td><?= $a["waktu"] ?></td>
          <td><?= $a["jadwal_jam"] ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($alarms)): ?>
        <tr><td colspan="3" class="text-center">Belum ada alarm</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div class="modal fade" id="alarmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h3 class="modal-title">Tambah Alarm</h3>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST">
          <div class="modal-body">
            <label class="form-label">Jam Alarm</label>
            <input type="time" class="form-control" name="alarmTime" required>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <br><br>

  <h3>Riwayat Sensor</h3>
  <table class="table table-dark">
    <thead><tr><th>ID</th><th>Waktu</th><th>Cahaya</th><th>Api</th></tr></thead>
    <tbody>
      <?php foreach ($riwayat as $r): ?>
        <tr>
          <td><?= $r["id"] ?></td>
          <td><?= $r["waktu"] ?></td>
          <td><?= ucfirst($r["cahaya"]) ?></td>
          <td><?= ucfirst($r["api"]) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($riwayat)): ?>
        <tr><td colspan="4" class="text-center">Belum ada data sensor</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<script>
const toggle = document.getElementById("myToggle");
const statusText = document.getElementById("alarmStatus");
const toastEl = document.getElementById("toggleToast");
const toast = new bootstrap.Toast(toastEl);
toggle.addEventListener("change", () => {
  statusText.textContent = toggle.checked ? "Alarm Kebakaran : ON" : "Alarm Kebakaran : OFF";
  toggle.checked ? toast.show() : toast.hide();
});
</script>
</body>
</html>