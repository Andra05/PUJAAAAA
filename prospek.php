<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Konsentrasi</title>

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts (dipakai saja yang perlu) -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- Vendor CSS -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS -->
  <link href="assets/css/main.css" rel="stylesheet">
  <link href="assets/css/form.css" rel="stylesheet">
</head>

<body>
<div class="layout-wrapper">

<!-- Sidebar -->
<div class="sidebar">
  <div class="sidebar-logo">
    <img src="assets/img/LOGO.png" alt="Logo" class="logo-icon">
  </div>

  <ul class="sidebar-menu">
    <?php include 'sidebar.php'; ?>
  </ul>
</div>

<main>
<div class="beranda-container">
  <div class="beranda-wrapper">

<!-- Header -->
<div class="beranda-header">
  <div>PROSPEK KERJA</div>

  <div class="profile-info" onclick="togglePopup()">
    <img src="assets/img/user-icon.png" alt="User Icon" class="profile-icon">
    <div class="profile-label">PROFIL</div>

    <div id="profile-popup" class="profile-dropdown">
      <div class="dropdown-header">PROFIL INFO</div>

      <?php if (isset($_SESSION['user'])): ?>
        <h4><?= htmlspecialchars($_SESSION['user']['username']); ?></h4>
        <p><?= htmlspecialchars($_SESSION['user']['email']); ?></p>
        <hr>
        <a href="auth/logout.php" class="logout-link">KELUAR</a>
      <?php else: ?>
        <p>Anda belum login.</p>
        <hr>
        <a href="auth/login.php" class="logout-link">LOGIN</a>
      <?php endif; ?>
    </div>
  </div>
</div>
<!-- Konten Prospek Kerja -->
<div class="container-fluid mt-4 prospek-page">
  <!-- Header Section -->
  <div class="prospek-header mb-5">
    <h2 class="prospek-title mb-3">
      <i class="bi bi-briefcase-fill me-2"></i>PROSPEK KERJA
    </h2>
    <p class="prospek-subtitle mb-4">
      Eksplorasi peluang karir dan potensi penghasilan dari setiap konsentrasi
    </p>
    
    <!-- Filter Tabs -->
    <div class="prospek-tabs">
      <div class="nav nav-pills justify-content-center" id="prospekTab" role="tablist">
        <button class="nav-link active" id="all-tab" data-bs-toggle="pill" data-bs-target="#all" type="button">
          <i class="bi bi-grid me-2"></i>Semua Profesi
        </button>
        <button class="nav-link" id="web-tab" data-bs-toggle="pill" data-bs-target="#web" type="button">
          <i class="bi bi-globe me-2"></i>Konsentrasi Web
        </button>
        <button class="nav-link" id="ai-tab" data-bs-toggle="pill" data-bs-target="#ai" type="button">
          <i class="bi bi-cpu me-2"></i>Sistem Cerdas
        </button>
        <button class="nav-link" id="compare-tab" data-bs-toggle="pill" data-bs-target="#compare" type="button">
          <i class="bi bi-shuffle me-2"></i>Perbandingan
        </button>
      </div>
    </div>
  </div>

  <!-- Tab Content -->
  <div class="tab-content" id="prospekTabContent">
    <!-- Tab Semua Profesi -->
    <div class="tab-pane fade show active" id="all" role="tabpanel">
      <div class="row g-4 prospek-cards-container">
        <!-- Web Developer -->
        <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="prospek-card web-card">
            <div class="prospek-card-header">
              <div class="prospek-icon web-icon">
                <i class="bi bi-code-slash"></i>
              </div>
              <div class="prospek-title-container">
                <h4>Web Developer</h4>
                <div class="prospek-badge web-badge">Web</div>
              </div>
            </div>
            <div class="prospek-card-body">
              <p class="prospek-description">
                Merancang, mengembangkan, dan memelihara aplikasi web dengan pengelolaan tampilan, logika sistem, dan basis data.
              </p>
              <div class="prospek-details">
                <div class="prospek-detail-item">
                  <i class="bi bi-cash-coin"></i>
                  <div>
                    <small>Gaji Per Bulan</small>
                    <h6>Rp 8 - 25 Juta</h6>
                  </div>
                </div>
                <div class="prospek-detail-item">
                  <i class="bi bi-graph-up"></i>
                  <div>
                    <small>Permintaan Pasar</small>
                    <h6>Tinggi</h6>
                  </div>
                </div>
                <div class="prospek-detail-item">
                  <i class="bi bi-star"></i>
                  <div>
                    <small>Tingkat Kesulitan</small>
                    <h6>Menengah</h6>
                  </div>
                </div>
              </div>
            </div>
            <div class="prospek-card-footer">
              <button class="btn btn-web-detail" data-job="web-developer">
                <i class="bi bi-info-circle me-2"></i>Detail Profesi
              </button>
            </div>
          </div>
        </div>

        <!-- Frontend Developer -->
        <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="prospek-card web-card">
            <div class="prospek-card-header">
              <div class="prospek-icon web-icon">
                <i class="bi bi-palette"></i>
              </div>
              <div class="prospek-title-container">
                <h4>Frontend Developer</h4>
                <div class="prospek-badge web-badge">Web</div>
              </div>
            </div>
            <div class="prospek-card-body">
              <p class="prospek-description">
                Membuat antarmuka pengguna yang interaktif, responsif, dan menarik dengan HTML, CSS, dan JavaScript.
              </p>
              <div class="prospek-details">
                <div class="prospek-detail-item">
                  <i class="bi bi-cash-coin"></i>
                  <div>
                    <small>Gaji Per Bulan</small>
                    <h6>Rp 7 - 20 Juta</h6>
                  </div>
                </div>
                <div class="prospek-detail-item">
                  <i class="bi bi-graph-up"></i>
                  <div>
                    <small>Permintaan Pasar</small>
                    <h6>Sangat Tinggi</h6>
                  </div>
                </div>
                <div class="prospek-detail-item">
                  <i class="bi bi-star"></i>
                  <div>
                    <small>Tingkat Kesulitan</small>
                    <h6>Menengah</h6>
                  </div>
                </div>
              </div>
            </div>
            <div class="prospek-card-footer">
              <button class="btn btn-web-detail" data-job="frontend-developer">
                <i class="bi bi-info-circle me-2"></i>Detail Profesi
              </button>
            </div>
          </div>
        </div>

        <!-- Backend Developer -->
        <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
          <div class="prospek-card web-card">
            <div class="prospek-card-header">
              <div class="prospek-icon web-icon">
                <i class="bi bi-server"></i>
              </div>
              <div class="prospek-title-container">
                <h4>Backend Developer</h4>
                <div class="prospek-badge web-badge">Web</div>
              </div>
            </div>
            <div class="prospek-card-body">
              <p class="prospek-description">
                Mengelola server, membuat API, keamanan sistem, dan logika bisnis aplikasi.
              </p>
              <div class="prospek-details">
                <div class="prospek-detail-item">
                  <i class="bi bi-cash-coin"></i>
                  <div>
                    <small>Gaji Per Bulan</small>
                    <h6>Rp 9 - 22 Juta</h6>
                  </div>
                </div>
                <div class="prospek-detail-item">
                  <i class="bi bi-graph-up"></i>
                  <div>
                    <small>Permintaan Pasar</small>
                    <h6>Tinggi</h6>
                  </div>
                </div>
                <div class="prospek-detail-item">
                  <i class="bi bi-star"></i>
                  <div>
                    <small>Tingkat Kesulitan</small>
                    <h6>Tinggi</h6>
                  </div>
                </div>
              </div>
            </div>
            <div class="prospek-card-footer">
              <button class="btn btn-web-detail" data-job="backend-developer">
                <i class="bi bi-info-circle me-2"></i>Detail Profesi
              </button>
            </div>
          </div>
        </div>

        <!-- Full Stack Developer -->
        <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
          <div class="prospek-card web-card">
            <div class="prospek-card-header">
              <div class="prospek-icon web-icon">
                <i class="bi bi-layers"></i>
              </div>
              <div class="prospek-title-container">
                <h4>Full Stack Developer</h4>
                <div class="prospek-badge web-badge">Web</div>
              </div>
            </div>
            <div class="prospek-card-body">
              <p class="prospek-description">
                Menguasai pengembangan frontend dan backend secara menyeluruh dalam satu aplikasi.
              </p>
              <div class="prospek-details">
                <div class="prospek-detail-item">
                  <i class="bi bi-cash-coin"></i>
                  <div>
                    <small>Gaji Per Bulan</small>
                    <h6>Rp 12 - 30 Juta</h6>
                  </div>
                </div>
                <div class="prospek-detail-item">
                  <i class="bi bi-graph-up"></i>
                  <div>
                    <small>Permintaan Pasar</small>
                    <h6>Tinggi</h6>
                  </div>
                </div>
                <div class="prospek-detail-item">
                  <i class="bi bi-star"></i>
                  <div>
                    <small>Tingkat Kesulitan</small>
                    <h6>Sangat Tinggi</h6>
                  </div>
                </div>
              </div>
            </div>
            <div class="prospek-card-footer">
              <button class="btn btn-web-detail" data-job="fullstack-developer">
                <i class="bi bi-info-circle me-2"></i>Detail Profesi
              </button>
            </div>
          </div>
        </div>

        <!-- Data Analyst -->
        <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="prospek-card ai-card">
            <div class="prospek-card-header">
              <div class="prospek-icon ai-icon">
                <i class="bi bi-bar-chart"></i>
              </div>
              <div class="prospek-title-container">
                <h4>Data Analyst</h4>
                <div class="prospek-badge ai-badge">AI</div>
              </div>
            </div>
            <div class="prospek-card-body">
              <p class="prospek-description">
                Mengolah dan menganalisis data untuk menghasilkan informasi sebagai dasar pengambilan keputusan.
              </p>
              <div class="prospek-details">
                <div class="prospek-detail-item">
                  <i class="bi bi-cash-coin"></i>
                  <div>
                    <small>Gaji Per Bulan</small>
                    <h6>Rp 8 - 18 Juta</h6>
                  </div>
                </div>
                <div class="prospek-detail-item">
                  <i class="bi bi-graph-up"></i>
                  <div>
                    <small>Permintaan Pasar</small>
                    <h6>Tinggi</h6>
                  </div>
                </div>
                <div class="prospek-detail-item">
                  <i class="bi bi-star"></i>
                  <div>
                    <small>Tingkat Kesulitan</small>
                    <h6>Menengah</h6>
                  </div>
                </div>
              </div>
            </div>
            <div class="prospek-card-footer">
              <button class="btn btn-ai-detail" data-job="data-analyst">
                <i class="bi bi-info-circle me-2"></i>Detail Profesi
              </button>
            </div>
          </div>
        </div>

        <!-- Data Scientist -->
        <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="prospek-card ai-card">
            <div class="prospek-card-header">
              <div class="prospek-icon ai-icon">
                <i class="bi bi-diagram-3"></i>
              </div>
              <div class="prospek-title-container">
                <h4>Data Scientist</h4>
                <div class="prospek-badge ai-badge">AI</div>
              </div>
            </div>
            <div class="prospek-card-body">
              <p class="prospek-description">
                Analisis data lanjutan dan pembuatan model prediktif menggunakan metode statistik dan machine learning.
              </p>
              <div class="prospek-details">
                <div class="prospek-detail-item">
                  <i class="bi bi-cash-coin"></i>
                  <div>
                    <small>Gaji Per Bulan</small>
                    <h6>Rp 15 - 35 Juta</h6>
                  </div>
                </div>
                <div class="prospek-detail-item">
                  <i class="bi bi-graph-up"></i>
                  <div>
                    <small>Permintaan Pasar</small>
                    <h6>Sangat Tinggi</h6>
                  </div>
                </div>
                <div class="prospek-detail-item">
                  <i class="bi bi-star"></i>
                  <div>
                    <small>Tingkat Kesulitan</small>
                    <h6>Tinggi</h6>
                  </div>
                </div>
              </div>
            </div>
            <div class="prospek-card-footer">
              <button class="btn btn-ai-detail" data-job="data-scientist">
                <i class="bi bi-info-circle me-2"></i>Detail Profesi
              </button>
            </div>
          </div>
        </div>

        <!-- Machine Learning Engineer -->
        <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
          <div class="prospek-card ai-card">
            <div class="prospek-card-header">
              <div class="prospek-icon ai-icon">
                <i class="bi bi-robot"></i>
              </div>
              <div class="prospek-title-container">
                <h4>ML Engineer</h4>
                <div class="prospek-badge ai-badge">AI</div>
              </div>
            </div>
            <div class="prospek-card-body">
              <p class="prospek-description">
                Mengembangkan dan mengimplementasikan model machine learning ke dalam sistem aplikasi.
              </p>
              <div class="prospek-details">
                <div class="prospek-detail-item">
                  <i class="bi bi-cash-coin"></i>
                  <div>
                    <small>Gaji Per Bulan</small>
                    <h6>Rp 18 - 40 Juta</h6>
                  </div>
                </div>
                <div class="prospek-detail-item">
                  <i class="bi bi-graph-up"></i>
                  <div>
                    <small>Permintaan Pasar</small>
                    <h6>Tinggi</h6>
                  </div>
                </div>
                <div class="prospek-detail-item">
                  <i class="bi bi-star"></i>
                  <div>
                    <small>Tingkat Kesulitan</small>
                    <h6>Sangat Tinggi</h6>
                  </div>
                </div>
              </div>
            </div>
            <div class="prospek-card-footer">
              <button class="btn btn-ai-detail" data-job="ml-engineer">
                <i class="bi bi-info-circle me-2"></i>Detail Profesi
              </button>
            </div>
          </div>
        </div>

        <!-- AI Engineer -->
        <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
          <div class="prospek-card ai-card">
            <div class="prospek-card-header">
              <div class="prospek-icon ai-icon">
                <i class="bi bi-cpu"></i>
              </div>
              <div class="prospek-title-container">
                <h4>AI Engineer</h4>
                <div class="prospek-badge ai-badge">AI</div>
              </div>
            </div>
            <div class="prospek-card-body">
              <p class="prospek-description">
                Membangun sistem berbasis kecerdasan buatan seperti sistem rekomendasi dan sistem pendukung keputusan.
              </p>
              <div class="prospek-details">
                <div class="prospek-detail-item">
                  <i class="bi bi-cash-coin"></i>
                  <div>
                    <small>Gaji Per Bulan</small>
                    <h6>Rp 20 - 45 Juta</h6>
                  </div>
                </div>
                <div class="prospek-detail-item">
                  <i class="bi bi-graph-up"></i>
                  <div>
                    <small>Permintaan Pasar</small>
                    <h6>Sangat Tinggi</h6>
                  </div>
                </div>
                <div class="prospek-detail-item">
                  <i class="bi bi-star"></i>
                  <div>
                    <small>Tingkat Kesulitan</small>
                    <h6>Sangat Tinggi</h6>
                  </div>
                </div>
              </div>
            </div>
            <div class="prospek-card-footer">
              <button class="btn btn-ai-detail" data-job="ai-engineer">
                <i class="bi bi-info-circle me-2"></i>Detail Profesi
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab Konsentrasi Web -->
    <div class="tab-pane fade" id="web" role="tabpanel">
      <div class="web-prospek-content">
        <div class="web-intro-section mb-5">
          <div class="row align-items-center">
            <div class="col-lg-8">
              <h3 class="mb-3">Prospek Karir: Konsentrasi Web</h3>
              <p class="mb-4">
                Industri teknologi web terus berkembang pesat dengan permintaan yang tinggi untuk berbagai spesialisasi.
                Lulusan konsentrasi web memiliki peluang karir yang luas di berbagai sektor industri.
              </p>
              <div class="web-stats">
                <div class="stat-item">
                  <h4>85%</h4>
                  <p>Penyerapan Kerja</p>
                </div>
                <div class="stat-item">
                  <h4>Rp 8-30jt</h4>
                  <p>Range Gaji Bulanan</p>
                </div>
                <div class="stat-item">
                  <h4>5000+</h4>
                  <p>Lowongan Aktif</p>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="web-chart-container">
                <div class="chart-circle">
                  <div class="chart-progress web-progress"></div>
                  <div class="chart-text">
                    <span>85%</span>
                    <small>Employability</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Web Prospek Cards (hanya web) -->
        <div class="row g-4">
          <!-- Kartu web saja (4 kartu pertama) -->
        </div>
      </div>
    </div>

    <!-- Tab Sistem Cerdas -->
    <div class="tab-pane fade" id="ai" role="tabpanel">
      <div class="ai-prospek-content">
        <div class="ai-intro-section mb-5">
          <div class="row align-items-center">
            <div class="col-lg-8">
              <h3 class="mb-3">Prospek Karir: Sistem Cerdas</h3>
              <p class="mb-4">
                Era transformasi digital meningkatkan permintaan untuk profesional AI dan data science.
                Lulusan sistem cerdas memiliki kompetensi untuk berbagai peran strategis di industri 4.0.
              </p>
              <div class="ai-stats">
                <div class="stat-item">
                  <h4>92%</h4>
                  <p>Penyerapan Kerja</p>
                </div>
                <div class="stat-item">
                  <h4>Rp 15-45jt</h4>
                  <p>Range Gaji Bulanan</p>
                </div>
                <div class="stat-item">
                  <h4>3000+</h4>
                  <p>Lowongan Aktif</p>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="ai-chart-container">
                <div class="chart-circle">
                  <div class="chart-progress ai-progress"></div>
                  <div class="chart-text">
                    <span>92%</span>
                    <small>Employability</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- AI Prospek Cards (hanya AI) -->
        <div class="row g-4">
          <!-- Kartu AI saja (4 kartu terakhir) -->
        </div>
      </div>
    </div>

    <!-- Tab Perbandingan -->
    <div class="tab-pane fade" id="compare" role="tabpanel">
      <div class="comparison-section">
        <h3 class="text-center mb-5">
          <i class="bi bi-shuffle me-2"></i>Perbandingan Prospek Karir
        </h3>
        
        <div class="comparison-table-container">
          <table class="table comparison-table">
            <thead>
              <tr>
                <th scope="col">Aspek</th>
                <th scope="col" class="text-center web-col">Web Development</th>
                <th scope="col" class="text-center ai-col">Sistem Cerdas</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Gaji Rata-rata (Junior)</td>
                <td class="text-center web-col">Rp 8 - 12 Juta</td>
                <td class="text-center ai-col">Rp 12 - 18 Juta</td>
              </tr>
              <tr>
                <td>Gaji Rata-rata (Senior)</td>
                <td class="text-center web-col">Rp 20 - 30 Juta</td>
                <td class="text-center ai-col">Rp 25 - 45 Juta</td>
              </tr>
              <tr>
                <td>Permintaan Pasar</td>
                <td class="text-center web-col">Tinggi</td>
                <td class="text-center ai-col">Sangat Tinggi</td>
              </tr>
              <tr>
                <td>Tingkat Kompetisi</td>
                <td class="text-center web-col">Sedang-Tinggi</td>
                <td class="text-center ai-col">Tinggi</td>
              </tr>
              <tr>
                <td>Kurva Belajar</td>
                <td class="text-center web-col">Relatif Cepat</td>
                <td class="text-center ai-col">Cukup Panjang</td>
              </tr>
              <tr>
                <td>Potensi Remote Work</td>
                <td class="text-center web-col">Tinggi</td>
                <td class="text-center ai-col">Sedang</td>
              </tr>
              <tr>
                <td>Industri yang Membutuhkan</td>
                <td class="text-center web-col">Semua Industri</td>
                <td class="text-center ai-col">Tech, Finance, Healthcare</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="comparison-chart mt-5">
          <div class="row">
            <div class="col-md-6">
              <div class="chart-container">
                <h5 class="chart-title">Tren Permintaan Pasar</h5>
                <div class="chart-bar">
                  <div class="chart-bar-item">
                    <div class="bar-label">Web</div>
                    <div class="bar-container">
                      <div class="bar web-bar" style="width: 85%"></div>
                      <span class="bar-value">85%</span>
                    </div>
                  </div>
                  <div class="chart-bar-item">
                    <div class="bar-label">AI</div>
                    <div class="bar-container">
                      <div class="bar ai-bar" style="width: 92%"></div>
                      <span class="bar-value">92%</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="chart-container">
                <h5 class="chart-title">Potensi Kenaikan Gaji (3 Tahun)</h5>
                <div class="chart-bar">
                  <div class="chart-bar-item">
                    <div class="bar-label">Web</div>
                    <div class="bar-container">
                      <div class="bar web-bar" style="width: 75%"></div>
                      <span class="bar-value">+75%</span>
                    </div>
                  </div>
                  <div class="chart-bar-item">
                    <div class="bar-label">AI</div>
                    <div class="bar-container">
                      <div class="bar ai-bar" style="width: 120%"></div>
                      <span class="bar-value">+120%</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Call to Action -->
  <div class="cta-section mt-5">
    <div class="cta-card">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <h4 class="cta-title">Masih Bingung Memilih Karir?</h4>
          <p class="cta-text">
            Ikuti tes minat bakat kami untuk mendapatkan rekomendasi karir yang sesuai dengan kepribadian dan kemampuan Anda.
          </p>
        </div>
        <div class="col-lg-4 text-end">
          <button class="btn btn-cta" id="takeTestBtn">
            <i class="bi bi-clipboard-check me-2"></i>Ikuti Tes Minat
          </button>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
</div>
</div>
</main>
</div>

<!-- Vendor JS -->
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

<script>
  AOS.init();
</script>
<script>
// Inisialisasi ketika halaman selesai dimuat
document.addEventListener('DOMContentLoaded', function() {
    console.log('Prospek Kerja page initialized!');
    
    // Initialize AOS (jika belum)
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });
    }
    
    // Elements
    const detailButtons = document.querySelectorAll('.btn-web-detail, .btn-ai-detail');
    const navLinks = document.querySelectorAll('.nav-link');
    const takeTestBtn = document.getElementById('takeTestBtn');
    
    // Detail button click handler
    detailButtons.forEach(button => {
        button.addEventListener('click', function() {
            const jobType = this.getAttribute('data-job');
            const card = this.closest('.prospek-card');
            
            // Animation effect
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 150);
            
            // Show job details modal or info
            showJobDetails(jobType, card);
        });
    });
    
    // Tab navigation animation
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            // Reset all tabs
            navLinks.forEach(l => {
                l.classList.remove('active');
                l.style.transform = 'scale(1)';
            });
            
            // Activate clicked tab
            this.classList.add('active');
            
            // Animation effect
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 150);
            
            // Smooth scroll to content
            const tabContent = document.getElementById(this.getAttribute('aria-controls'));
            if (tabContent) {
                tabContent.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Take test button handler
    if (takeTestBtn) {
        takeTestBtn.addEventListener('click', function() {
            // Animation
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 150);
            
            // Show notification or redirect
            showNotification('Tes minat bakat akan segera dimulai. Persiapkan diri Anda!');
            
            // Simulate redirect after 2 seconds
            setTimeout(() => {
                // window.location.href = 'tes-minat.php'; // Uncomment jika ada halaman tes
                console.log('Redirecting to test page...');
            }, 2000);
        });
    }
    
    // Hover effects for cards
    const prospekCards = document.querySelectorAll('.prospek-card');
    prospekCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            const icon = this.querySelector('.prospek-icon');
            if (icon) {
                icon.style.transform = 'scale(1.1) rotate(5deg)';
                icon.style.transition = 'transform 0.3s ease';
            }
        });
        
        card.addEventListener('mouseleave', function() {
            const icon = this.querySelector('.prospek-icon');
            if (icon) {
                icon.style.transform = 'scale(1) rotate(0)';
            }
        });
    });
    
    // Function to show job details
    function showJobDetails(jobType, cardElement) {
        // Data untuk setiap profesi
        const jobDetails = {
            'web-developer': {
                title: 'Web Developer',
                description: 'Spesialis dalam pengembangan aplikasi web full-stack dengan penguasaan frontend dan backend.',
                skills: ['HTML/CSS', 'JavaScript', 'PHP/Laravel', 'MySQL', 'Git', 'REST API'],
                demand: 'Tinggi',
                salary: 'Rp 8-25 juta',
                growth: 'Stabil dengan tren positif'
            },
            'frontend-developer': {
                title: 'Frontend Developer',
                description: 'Fokus pada pembuatan antarmuka pengguna yang menarik dan responsif.',
                skills: ['HTML5', 'CSS3', 'JavaScript', 'React/Vue', 'Responsive Design', 'UI/UX'],
                demand: 'Sangat Tinggi',
                salary: 'Rp 7-20 juta',
                growth: 'Cepat dengan banyak framework baru'
            },
            'backend-developer': {
                title: 'Backend Developer',
                description: 'Ahli dalam pengelolaan server, database, dan logika bisnis aplikasi.',
                skills: ['PHP/Node.js', 'Database Design', 'API Development', 'Security', 'Server Management'],
                demand: 'Tinggi',
                salary: 'Rp 9-22 juta',
                growth: 'Konstan dengan fokus kecepatan dan keamanan'
            },
            'fullstack-developer': {
                title: 'Full Stack Developer',
                description: 'Menguasai seluruh aspek pengembangan web dari frontend hingga backend.',
                skills: ['Full Stack Framework', 'DevOps', 'System Design', 'Database', 'Cloud Services'],
                demand: 'Tinggi',
                salary: 'Rp 12-30 juta',
                growth: 'Sangat cepat dengan kebutuhan multi-skills'
            },
            'data-analyst': {
                title: 'Data Analyst',
                description: 'Spesialis dalam analisis data untuk pengambilan keputusan bisnis.',
                skills: ['Excel', 'SQL', 'Python/R', 'Data Visualization', 'Statistics'],
                demand: 'Tinggi',
                salary: 'Rp 8-18 juta',
                growth: 'Cepat dengan big data trend'
            },
            'data-scientist': {
                title: 'Data Scientist',
                description: 'Mengembangkan model prediktif dan machine learning untuk analisis data lanjutan.',
                skills: ['Python', 'Machine Learning', 'Statistics', 'Deep Learning', 'Big Data'],
                demand: 'Sangat Tinggi',
                salary: 'Rp 15-35 juta',
                growth: 'Eksponensial dengan AI adoption'
            },
            'ml-engineer': {
                title: 'Machine Learning Engineer',
                description: 'Mengimplementasikan model machine learning ke dalam sistem produksi.',
                skills: ['TensorFlow/PyTorch', 'MLOps', 'Model Deployment', 'Cloud AI Services'],
                demand: 'Tinggi',
                salary: 'Rp 18-40 juta',
                growth: 'Sangat cepat dengan otomatisasi'
            },
            'ai-engineer': {
                title: 'AI Engineer',
                description: 'Membangun sistem kecerdasan buatan untuk berbagai aplikasi industri.',
                skills: ['AI Algorithms', 'Neural Networks', 'NLP/CV', 'AI System Design'],
                demand: 'Sangat Tinggi',
                salary: 'Rp 20-45 juta',
                growth: 'Revolusioner dengan AI integration'
            }
        };
        
        const jobData = jobDetails[jobType];
        if (!jobData) return;
        
        // Create modal
        createJobDetailModal(jobData);
        
        // Highlight card
        cardElement.style.boxShadow = '0 0 0 3px rgba(0,0,0,0.1)';
        setTimeout(() => {
            cardElement.style.boxShadow = '';
        }, 2000);
    }
    
    // Function to create job detail modal
    function createJobDetailModal(jobData) {
        // Remove existing modal if any
        const existingModal = document.getElementById('jobDetailModal');
        if (existingModal) existingModal.remove();
        
        // Modal HTML
        const modalHTML = `
            <div class="modal fade" id="jobDetailModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="bi bi-info-circle me-2"></i>Detail Profesi: ${jobData.title}
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Deskripsi</h6>
                                    <p>${jobData.description}</p>
                                    
                                    <h6 class="mt-4">Keterampilan Utama</h6>
                                    <div class="skill-tags-modal">
                                        ${jobData.skills.map(skill => `<span class="skill-tag-modal">${skill}</span>`).join('')}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6>Statistik Karir</h6>
                                    <div class="job-stats">
                                        <div class="job-stat-item">
                                            <i class="bi bi-graph-up"></i>
                                            <div>
                                                <small>Permintaan</small>
                                                <h6>${jobData.demand}</h6>
                                            </div>
                                        </div>
                                        <div class="job-stat-item">
                                            <i class="bi bi-cash-coin"></i>
                                            <div>
                                                <small>Gaji Bulanan</small>
                                                <h6>${jobData.salary}</h6>
                                            </div>
                                        </div>
                                        <div class="job-stat-item">
                                            <i class="bi bi-rocket"></i>
                                            <div>
                                                <small>Pertumbuhan</small>
                                                <h6>${jobData.growth}</h6>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <h6 class="mt-4">Rekomendasi</h6>
                                    <div class="recommendation">
                                        <p>Untuk memulai karir sebagai ${jobData.title}, disarankan untuk:</p>
                                        <ul>
                                            <li>Kuasaiframework dan tools terkait</li>
                                            <li>Bangun portofolio proyek nyata</li>
                                            <li>Ikuti perkembangan teknologi terbaru</li>
                                            <li>Bergabung dengan komunitas profesional</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            <button type="button" class="btn btn-primary" id="saveJobBtn">
                                <i class="bi bi-bookmark me-2"></i>Simpan Profesi
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Add modal to body
        document.body.insertAdjacentHTML('beforeend', modalHTML);
        
        // Add modal styles
        const modalStyles = document.createElement('style');
        modalStyles.innerHTML = `
            .skill-tags-modal {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                margin-top: 10px;
            }
            
            .skill-tag-modal {
                background: #e9ecef;
                color: #495057;
                padding: 5px 12px;
                border-radius: 15px;
                font-size: 0.85rem;
            }
            
            .job-stats {
                margin-top: 15px;
            }
            
            .job-stat-item {
                display: flex;
                align-items: center;
                padding: 10px 0;
                border-bottom: 1px solid #dee2e6;
            }
            
            .job-stat-item:last-child {
                border-bottom: none;
            }
            
            .job-stat-item i {
                font-size: 1.5rem;
                margin-right: 15px;
                color: #4361ee;
                width: 30px;
            }
            
            .job-stat-item small {
                color: #6c757d;
                font-size: 0.8rem;
            }
            
            .job-stat-item h6 {
                margin: 0;
                color: #2c3e50;
            }
            
            .recommendation ul {
                padding-left: 20px;
                margin-top: 10px;
            }
            
            .recommendation li {
                margin-bottom: 5px;
                color: #495057;
            }
        `;
        document.head.appendChild(modalStyles);
        
        // Show modal
        const jobModal = new bootstrap.Modal(document.getElementById('jobDetailModal'));
        jobModal.show();
        
        // Save job button handler
        document.getElementById('saveJobBtn')?.addEventListener('click', function() {
            showNotification(`Profesi ${jobData.title} telah disimpan ke favorit Anda!`);
            jobModal.hide();
        });
    }
    
    // Function to show notification
    function showNotification(message) {
        // Remove existing notification
        const existingNotif = document.querySelector('.custom-notification');
        if (existingNotif) existingNotif.remove();
        
        const notification = document.createElement('div');
        notification.className = 'custom-notification';
        notification.innerHTML = `
            <div class="notification-content">
                <i class="bi bi-check-circle me-2"></i>
                <span>${message}</span>
            </div>
        `;
        
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 1060;
            animation: slideIn 0.3s ease;
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
    
    // Add animations for progress bars
    setTimeout(() => {
        const bars = document.querySelectorAll('.bar');
        bars.forEach(bar => {
            bar.style.transition = 'width 1.5s ease-in-out';
        });
    }, 500);
    
    // Add keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('jobDetailModal');
            if (modal) {
                const bsModal = bootstrap.Modal.getInstance(modal);
                if (bsModal) bsModal.hide();
            }
        }
    });
});
</script>
</body>
</html>