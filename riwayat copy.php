<?php
session_start();

// Pastikan user login
if (!isset($_SESSION['user']['email'])) {
    header('Location: auth/login.php');
    exit;
}
$email = $_SESSION['user']['email'];

/* ── Koneksi DB ───────────────────────────── */
$mysqli = new mysqli('localhost', 'root', '', 'db_login');
if ($mysqli->connect_errno) {
    die('Koneksi DB gagal: ' . $mysqli->connect_error);
}

/* ── Ambil riwayat user ───────────────────── */
$stmt = $mysqli->prepare(
    'SELECT tanggal, hasil_json
     FROM hasil_rekomendasi
     WHERE email = ?
     ORDER BY tanggal DESC'
);
$stmt or die($mysqli->error);
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();

$rows = [];
while ($r = $res->fetch_assoc()) {
    $json = json_decode($r['hasil_json'], true);
    if ($json) {
        $json['tanggal'] = $r['tanggal'];
        $rows[] = $json;
    }
}
$stmt->close();

/* ── Download seluruh CSV ─────────────────── */
if (isset($_GET['download']) && $_GET['download'] === 'all') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=riwayat_rekomendasi.csv');

    $out = fopen('php://output', 'w');
    fputcsv($out, ['Tanggal', 'Similarity WEM', 'Similarity SCR', 'Rekomendasi', 'Fitur (key:value)'], ';');

    foreach ($rows as $row) {
        $fit = [];
        foreach ($row['used_features'] as $k => $v) $fit[] = "$k:$v";
        fputcsv(
            $out,
            [$row['tanggal'], $row['similarity_web'], $row['similarity_scr'], $row['recommendation'], implode(' | ', $fit)],
            ';'
        );
    }
    fclose($out);
    exit;
}

$latest = $rows[0] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Riwayat Rekomendasi</title>
  <link href="assets/img/favicon.png" rel="icon">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">
  <style>
    body{font-family:'Poppins',sans-serif}
    .sidebar{width:250px;position:fixed;top:0;bottom:0;left:0;background:#fff;border-right:1px solid #ddd;overflow-y:auto}
    .sidebar .menu-item.active>.menu-link{background:#0d6efd;color:#fff}
    .beranda-wrapper{padding-left:250px;min-height:100vh;background:#f8f9fa}
    .profile-dropdown{display:none;position:absolute;right:0;top:110%;background:#fff;border:1px solid #ddd;border-radius:6px;min-width:220px;z-index:1000;padding:1rem;box-shadow:0 4px 16px rgba(0,0,0,.08)}
    .profile-dropdown.show{display:block}
    .profile-info{cursor:pointer;position:relative}
    .logout-link{color:#dc3545;text-decoration:none}
    .logout-link:hover{text-decoration:underline}
  </style>
</head>
<body>

<!-- ==== SIDEBAR ==== -->
<div class="sidebar">
  <div class="sidebar-logo">
    <img src="assets/img/LOGO.png" alt="Logo" class="logo-icon">
  </div>

  <ul class="sidebar-menu">
    <li><a href="index.php" class="menu-link"><i class="bi bi-house-door me-3"></i>BERANDA</a></li>


    <li class="menu-item active">
      <div class="menu-title" onclick="toggleSubmenu(this)">
        <span><i class="bi bi-clipboard-check me-3"></i>PENGISIAN FORMULIR</span>
        <i class="bi bi-chevron-right toggle-icon me-2"></i>
      </div>
      <ul class="submenu">
        <li class="submenu-item"><a href="formminat.php">FORMULIR MINAT</a></li>
        <li class="submenu-item"><a href="formnilai.php">FORMULIR NILAI</a></li>
      </ul>
    </li>


    <li class="menu-item">
      <a class="menu-link" href="#riwayat rekomendasi">
        <i class="bi bi-clock-history me-3"></i>RIWAYAT REKOMENDASI
      </a>
    </li>
  </ul>
</div>


<!-- ==== MAIN ==== -->
<div class="beranda-wrapper">
  <!-- Header -->
  <div class="beranda-header d-flex justify-content-between align-items-center p-3 bg-white border-bottom">
    <div>RIWAYAT</div>
    <div class="profile-info" onclick="togglePopup()">
      <img src="assets/img/user-icon.png" alt="user" width="36">
      <span class="ms-1">PROFIL</span>
      <div id="profile-popup" class="profile-dropdown">
        <div class="dropdown-header fw-bold mb-2">PROFIL INFO</div>
        <h6 class="mb-1"><?= htmlspecialchars($_SESSION['user']['username']) ?></h6>
        <p class="mb-2"><?= htmlspecialchars($email) ?></p>
        <hr class="my-2"><a href="auth/logout.php" class="logout-link">KELUAR</a>
      </div>
    </div>
  </div>

  <!-- Kartu hasil terbaru -->
  <?php if ($latest): ?>
  <div class="container mt-4">
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-primary text-white">
        Hasil Prediksi Terbaru (<?= htmlspecialchars($latest['tanggal']) ?>)
      </div>
      <div class="card-body">
        <h5 class="card-title">Rekomendasi:
          <span class="badge bg-success fs-6"><?= htmlspecialchars($latest['recommendation']) ?></span></h5>
        <p class="mb-1">Similarity WEM:
          <strong><?= htmlspecialchars($latest['similarity_web']) ?></strong></p>
        <p class="mb-3">Similarity SCR:
          <strong><?= htmlspecialchars($latest['similarity_scr']) ?></strong></p>

        <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#fitur">
          Lihat Fitur Terpakai
        </button>
        <div class="collapse mt-3" id="fitur">
          <ul class="mb-0">
            <?php foreach ($latest['used_features'] as $k => $v): ?>
              <li><?= htmlspecialchars($k) ?>: <strong><?= htmlspecialchars($v) ?></strong></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Riwayat Tabel -->
  <div class="container my-4">
    <a href="?download=all" class="btn btn-success mb-3"><i class="bi bi-download me-1"></i>Unduh Seluruh CSV</a>

    <?php if (empty($rows)): ?>
      <div class="alert alert-warning">Belum ada riwayat rekomendasi.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-bordered align-middle">
          <thead class="table-light">
            <tr>
              <th>Tanggal</th>
              <th>Sim WEM</th>
              <th>Sim SCR</th>
              <th>Rekomendasi</th>
              <th>Fitur Digunakan & Unduh</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $row): ?>
              <tr>
                <td><?= htmlspecialchars($row['tanggal']) ?></td>
                <td><?= htmlspecialchars($row['similarity_web']) ?></td>
                <td><?= htmlspecialchars($row['similarity_scr']) ?></td>
                <td><span class="badge bg-info"><?= htmlspecialchars($row['recommendation']) ?></span></td>
                <td>
                  <ul class="mb-2">
                    <?php foreach ($row['used_features'] as $k => $v): ?>
                      <li><?= htmlspecialchars($k) ?>: <strong><?= htmlspecialchars($v) ?></strong></li>
                    <?php endforeach; ?>
                  </ul>
                  <a href="auth/download_individual.php?tanggal=<?= urlencode($row['tanggal']) ?>"
                     class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-download"></i> Unduh Baris
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div><!-- /beranda-wrapper -->

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
function togglePopup(){document.getElementById('profile-popup').classList.toggle('show');}
window.addEventListener('click',e=>{
  const info=document.querySelector('.profile-info');
  const pop=document.getElementById('profile-popup');
  if(!info.contains(e.target)){pop.classList.remove('show');}
});
function toggleSubmenu(el){el.parentElement.classList.toggle('active');}
</script>
</body>
</html>
