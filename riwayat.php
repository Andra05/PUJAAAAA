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
    $json = json_decode(trim($r['hasil_json']), true);

    if (json_last_error() === JSON_ERROR_NONE) {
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
    // UBAH HEADER TABEL
    fputcsv($out, ['Tanggal', 'Probabilitas WEM', 'Probabilitas SCR', 'Rekomendasi', 'Fitur (key:value)'], ';');

    foreach ($rows as $row) {
        $fit = [];
        if (isset($row['used_features']) && is_array($row['used_features'])) {
             foreach ($row['used_features'] as $k => $v) $fit[] = "$k:$v";
        }
       
        // UBAH KEY YANG DIAMBIL (DENGAN FALLBACK)
        fputcsv(
            $out,
            [
                $row['tanggal'],
                $row['probability_web'] ?? $row['similarity_web'] ?? 'N/A', // <-- DIUBAH
                $row['probability_scr'] ?? $row['similarity_scr'] ?? 'N/A', // <-- DIUBAH
                $row['recommendation'] ?? 'N/A',
                implode(' | ', $fit)
            ],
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
  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Righteous&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">


  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/form.css">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Di bagian <head> -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <style>
    .sidebar .submenu {
      display: none;
      padding-left: 30px;
      list-style: none;
      background-color: #f8f9fa;
    }
    .sidebar .menu-item.active > .submenu {
      display: block;
    }
    .sidebar .menu-title .toggle-icon {
      transition: transform 0.3s ease;
      position: absolute;
      right: 15px;
      top: 12px;
    }
    .sidebar .menu-item.active .toggle-icon {
      transform: rotate(90deg);
    }
    .sidebar .menu-title {
      position: relative;
      cursor: pointer;
    }
    /* Style untuk popup profil agar berfungsi */
    .profile-dropdown{
      display: none;
      position: absolute;
      right: 0;
      top: 110%; /* Sesuaikan jika perlu */
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 6px;
      min-width: 220px;
      z-index: 1000;
      padding: 1rem;
      box-shadow: 0 4px 16px rgba(0,0,0,.08);
    }
    .profile-dropdown.show{
      display: block;
    }
  </style>
  </head>

</head>
<body>

<!-- ==== SIDEBAR ==== -->
<div class="sidebar">
  <div class="sidebar-logo">
    <img src="assets/img/LOGO.png" alt="Logo" class="logo-icon">
  </div>

  <ul class="sidebar-menu">
    <?php include 'sidebar.php'; ?>
  </ul>
</div>

<!-- ==== MAIN ==== -->
<main>
  <!-- Beranda Section -->
  <section id="beranda" class="beranda-container">
    <div class="beranda-wrapper">

      <!-- Header -->
      <header class="beranda-header d-flex justify-content-between align-items-center p-3 bg-white border-bottom">
        <div class="fw-semibold">RIWAYAT</div>

        <div class="profile-info position-relative" onclick="togglePopup()">
          <img src="assets/img/user-icon.png" alt="User" width="36">
          <span class="ms-1">PROFIL</span>

          <div id="profile-popup" class="profile-dropdown">
            <div class="dropdown-header fw-bold mb-2">PROFIL INFO</div>
            <h6 class="mb-1"><?= htmlspecialchars($_SESSION['user']['username']) ?></h6>
            <p class="mb-2"><?= htmlspecialchars($email) ?></p>
            <hr class="my-2">
            <a href="auth/logout.php" class="logout-link">KELUAR</a>
          </div>
        </div>
      </header>

      <!-- Kartu Hasil Terbaru -->
      <?php if ($latest): ?>
        <section class="container mt-4">
          <div class="card shadow-sm mb-4">

            <div class="card-header bg-primary text-white">
              Hasil Prediksi Terbaru (<?= htmlspecialchars($latest['tanggal']) ?>)
            </div>

            <div class="card-body">
              <h5 class="card-title">
                Rekomendasi:
                <span class="badge bg-success fs-6">
                  <?= htmlspecialchars($latest['recommendation']) ?>
                </span>
              </h5>

              <p class="mb-1">
                Probabilitas WEM:
                <strong>
                  <?= number_format(($latest['probability_web'] ?? $latest['similarity_web'] ?? 0) * 100, 2) ?>%
                </strong>
              </p>

              <p class="mb-3">
                Probabilitas SCR:
                <strong>
                  <?= number_format(($latest['probability_scr'] ?? $latest['similarity_scr'] ?? 0) * 100, 2) ?>%
                </strong>
              </p>

              <button
                class="btn btn-outline-secondary btn-sm"
                data-bs-toggle="collapse"
                data-bs-target="#fitur-terpakai">
                Lihat Fitur Terpakai
              </button>

              <div class="collapse mt-3" id="fitur-terpakai">
                <ul class="mb-0">
                  <?php if (!empty($latest['used_features']) && is_array($latest['used_features'])): ?>
                    <?php foreach ($latest['used_features'] as $k => $v): ?>
                      <li><?= htmlspecialchars($k) ?>: <strong><?= htmlspecialchars($v) ?></strong></li>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <li>Data fitur tidak tersedia.</li>
                  <?php endif; ?>
                </ul>
              </div>
            </div>
          </div>
        </section>
      <?php endif; ?>

      <!-- Riwayat Tabel -->
      <section class="container my-4">
        <a href="?download=all" class="btn btn-success mb-3">
          <i class="bi bi-download me-1"></i> Unduh Seluruh CSV
        </a>

        <?php if (empty($rows)): ?>
          <div class="alert alert-warning">
            Belum ada riwayat rekomendasi.
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-bordered align-middle">
              <thead class="table-light">
                <tr>
                  <th>Tanggal</th>
                  <th>Prob WEM</th>
                  <th>Prob SCR</th>
                  <th>Rekomendasi</th>
                  <th>Fitur Digunakan & Unduh</th>
                </tr>
              </thead>

              <tbody>
                <?php foreach ($rows as $row): ?>
                  <tr>
                    <td><?= htmlspecialchars($row['tanggal']) ?></td>

                    <td>
                      <?= number_format((float)($row['probability_web'] ?? 0) * 100, 2) ?>%
                    </td>

                    <td>
                      <?= number_format((float)($row['probability_scr'] ?? 0) * 100, 2) ?>%
                    </td>

                    <td>
                      <span class="badge bg-info">
                        <?= htmlspecialchars($row['recommendation']) ?>
                      </span>
                    </td>

                    <td>
                      <ul class="mb-2">
                        <?php if (!empty($row['used_features']) && is_array($row['used_features'])): ?>
                          <?php foreach ($row['used_features'] as $k => $v): ?>
                            <li><?= htmlspecialchars($k) ?>: <strong><?= htmlspecialchars($v) ?></strong></li>
                          <?php endforeach; ?>
                        <?php else: ?>
                          <li>Data fitur tidak tersedia.</li>
                        <?php endif; ?>
                      </ul>

                      <a
                        href="auth/download_individual.php?tanggal=<?= urlencode($row['tanggal']) ?>"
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
      </section>

    </div><!-- /.beranda-wrapper -->
  </section>
</main>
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
