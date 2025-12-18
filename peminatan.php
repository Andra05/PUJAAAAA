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
  <div>INFORMASI KONSENTRASI</div>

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
<!-- Konten Informasi Konsentrasi -->
<div class="container-fluid mt-4 konsentrasi-page">
  <!-- Header dengan Filter -->
  <div class="header-filter-section mb-4">
    <h2 class="page-title mb-3">
      <i class="bi bi-info-circle-fill me-2"></i>INFORMASI KONSENTRASI
    </h2>
    <p class="page-subtitle mb-4">Pilih dan eksplorasi konsentrasi yang sesuai dengan minat dan karir Anda</p>
    
    <div class="filter-buttons-container">
      <div class="btn-group" role="group">
        <button type="button" class="btn filter-btn active" data-filter="all">Semua Konsentrasi</button>
        <button type="button" class="btn filter-btn" data-filter="web">Konsentrasi Web</button>
        <button type="button" class="btn filter-btn" data-filter="ai">Sistem Cerdas</button>
      </div>
    </div>
  </div>

  <!-- Cards Container -->
  <div class="row g-4 konsentrasi-cards-container">
    <!-- KONSENTRASI WEB -->
    <div class="col-lg-6 konsentrasi-card" data-category="web">
      <div class="card konsentrasi-card-item shadow-lg web-card h-100">
        <div class="card-header web-header">
          <div class="d-flex align-items-center">
            <div class="card-icon-container web-icon">
              <i class="bi bi-globe"></i>
            </div>
            <div class="ms-3">
              <h3 class="card-title mb-1">Konsentrasi Web</h3>
              <div class="card-subtitle">Frontend & Backend Development</div>
            </div>
          </div>
          <span class="card-badge web-badge">Rekomendasi</span>
        </div>
        
        <div class="card-body">
          <p class="card-description">
            Berfokus pada pengembangan aplikasi berbasis web baik dari sisi antarmuka (frontend) maupun sisi server (backend).
          </p>
          
          <div class="accordion accordion-custom" id="webAccordion">
            <!-- Mata Kuliah Inti -->
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#webMataKuliah">
                  <i class="bi bi-book me-2"></i>Mata Kuliah Inti
                </button>
              </h2>
              <div id="webMataKuliah" class="accordion-collapse collapse" data-bs-parent="#webAccordion">
                <div class="accordion-body">
                  <div class="list-container">
                    <div class="list-item">
                      <i class="bi bi-check-circle-fill text-primary me-2"></i>
                      <span>Pemrograman Web</span>
                    </div>
                    <div class="list-item">
                      <i class="bi bi-check-circle-fill text-primary me-2"></i>
                      <span>Framework Web</span>
                    </div>
                    <div class="list-item">
                      <i class="bi bi-check-circle-fill text-primary me-2"></i>
                      <span>Basis Data</span>
                    </div>
                    <div class="list-item">
                      <i class="bi bi-check-circle-fill text-primary me-2"></i>
                      <span>Keamanan Aplikasi Web</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Skill yang Dipelajari -->
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#webSkill">
                  <i class="bi bi-tools me-2"></i>Skill yang Dipelajari
                </button>
              </h2>
              <div id="webSkill" class="accordion-collapse collapse" data-bs-parent="#webAccordion">
                <div class="accordion-body">
                  <div class="skill-tags-container">
                    <span class="skill-tag web-tag">HTML</span>
                    <span class="skill-tag web-tag">CSS</span>
                    <span class="skill-tag web-tag">JavaScript</span>
                    <span class="skill-tag web-tag">PHP</span>
                    <span class="skill-tag web-tag">Laravel</span>
                    <span class="skill-tag web-tag">MySQL</span>
                    <span class="skill-tag web-tag">REST API</span>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Prospek Karir -->
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#webKarir">
                  <i class="bi bi-briefcase me-2"></i>Prospek Karir
                </button>
              </h2>
              <div id="webKarir" class="accordion-collapse collapse" data-bs-parent="#webAccordion">
                <div class="accordion-body">
                  <div class="list-container">
                    <div class="list-item">
                      <i class="bi bi-arrow-right-circle text-primary me-2"></i>
                      <span>Web Developer</span>
                    </div>
                    <div class="list-item">
                      <i class="bi bi-arrow-right-circle text-primary me-2"></i>
                      <span>Full Stack Developer</span>
                    </div>
                    <div class="list-item">
                      <i class="bi bi-arrow-right-circle text-primary me-2"></i>
                      <span>Frontend Developer</span>
                    </div>
                    <div class="list-item">
                      <i class="bi bi-arrow-right-circle text-primary me-2"></i>
                      <span>Backend Developer</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="card-footer web-footer">
          <button class="btn btn-web-expand" data-card="web">
            <i class="bi bi-chevron-down me-2"></i>Lihat Detail
          </button>
          <div class="rating-info">
            <div class="stars">
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-half"></i>
              <span class="ms-2">4.5</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- KONSENTRASI SISTEM CERDAS -->
    <div class="col-lg-6 konsentrasi-card" data-category="ai">
      <div class="card konsentrasi-card-item shadow-lg ai-card h-100">
        <div class="card-header ai-header">
          <div class="d-flex align-items-center">
            <div class="card-icon-container ai-icon">
              <i class="bi bi-cpu"></i>
            </div>
            <div class="ms-3">
              <h3 class="card-title mb-1">Konsentrasi Sistem Cerdas</h3>
              <div class="card-subtitle">AI & Data Science</div>
            </div>
          </div>
          <span class="card-badge ai-badge">Populer</span>
        </div>
        
        <div class="card-body">
          <p class="card-description">
            Berfokus pada pengolahan data, kecerdasan buatan, dan sistem pendukung keputusan untuk pengembangan solusi berbasis AI.
          </p>
          
          <div class="accordion accordion-custom" id="aiAccordion">
            <!-- Mata Kuliah Inti -->
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#aiMataKuliah">
                  <i class="bi bi-book me-2"></i>Mata Kuliah Inti
                </button>
              </h2>
              <div id="aiMataKuliah" class="accordion-collapse collapse" data-bs-parent="#aiAccordion">
                <div class="accordion-body">
                  <div class="list-container">
                    <div class="list-item">
                      <i class="bi bi-check-circle-fill text-success me-2"></i>
                      <span>Kecerdasan Buatan</span>
                    </div>
                    <div class="list-item">
                      <i class="bi bi-check-circle-fill text-success me-2"></i>
                      <span>Machine Learning</span>
                    </div>
                    <div class="list-item">
                      <i class="bi bi-check-circle-fill text-success me-2"></i>
                      <span>Data Mining</span>
                    </div>
                    <div class="list-item">
                      <i class="bi bi-check-circle-fill text-success me-2"></i>
                      <span>Sistem Pendukung Keputusan</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Skill yang Dipelajari -->
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#aiSkill">
                  <i class="bi bi-tools me-2"></i>Skill yang Dipelajari
                </button>
              </h2>
              <div id="aiSkill" class="accordion-collapse collapse" data-bs-parent="#aiAccordion">
                <div class="accordion-body">
                  <div class="skill-tags-container">
                    <span class="skill-tag ai-tag">Python</span>
                    <span class="skill-tag ai-tag">Machine Learning</span>
                    <span class="skill-tag ai-tag">Data Analysis</span>
                    <span class="skill-tag ai-tag">Algoritma AI</span>
                    <span class="skill-tag ai-tag">TensorFlow</span>
                    <span class="skill-tag ai-tag">Neural Networks</span>
                    <span class="skill-tag ai-tag">Data Visualization</span>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Prospek Karir -->
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#aiKarir">
                  <i class="bi bi-briefcase me-2"></i>Prospek Karir
                </button>
              </h2>
              <div id="aiKarir" class="accordion-collapse collapse" data-bs-parent="#aiAccordion">
                <div class="accordion-body">
                  <div class="list-container">
                    <div class="list-item">
                      <i class="bi bi-arrow-right-circle text-success me-2"></i>
                      <span>AI Engineer</span>
                    </div>
                    <div class="list-item">
                      <i class="bi bi-arrow-right-circle text-success me-2"></i>
                      <span>Data Scientist</span>
                    </div>
                    <div class="list-item">
                      <i class="bi bi-arrow-right-circle text-success me-2"></i>
                      <span>Machine Learning Engineer</span>
                    </div>
                    <div class="list-item">
                      <i class="bi bi-arrow-right-circle text-success me-2"></i>
                      <span>AI Researcher</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="card-footer ai-footer">
          <button class="btn btn-ai-expand" data-card="ai">
            <i class="bi bi-chevron-down me-2"></i>Lihat Detail
          </button>
          <div class="rating-info">
            <div class="stars">
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <span class="ms-2">5.0</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Quick Stats Section -->
  <div class="quick-stats-section mt-5">
    <h4 class="stats-title mb-4">
      <i class="bi bi-bar-chart me-2"></i>Statistik Konsentrasi
    </h4>
    <div class="row">
      <div class="col-md-3 col-6 mb-3">
        <div class="stat-card">
          <div class="stat-icon web-stat">
            <i class="bi bi-people"></i>
          </div>
          <div class="stat-content">
            <h5 class="stat-number">85%</h5>
            <p class="stat-label">Penyerapan Kerja Web</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-6 mb-3">
        <div class="stat-card">
          <div class="stat-icon ai-stat">
            <i class="bi bi-graph-up"></i>
          </div>
          <div class="stat-content">
            <h5 class="stat-number">92%</h5>
            <p class="stat-label">Penyerapan Kerja AI</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-6 mb-3">
        <div class="stat-card">
          <div class="stat-icon">
            <i class="bi bi-cash-coin"></i>
          </div>
          <div class="stat-content">
            <h5 class="stat-number">Rp 12-25jt</h5>
            <p class="stat-label">Gaji Awal Web Dev</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-6 mb-3">
        <div class="stat-card">
          <div class="stat-icon">
            <i class="bi bi-cash-stack"></i>
          </div>
          <div class="stat-content">
            <h5 class="stat-number">Rp 15-30jt</h5>
            <p class="stat-label">Gaji Awal AI Engineer</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Action Buttons -->
  <div class="action-buttons mt-5">
    <div class="d-flex justify-content-center gap-3">
      <button class="btn btn-action btn-consult">
        <i class="bi bi-chat-dots me-2"></i>Konsultasi Pilihan
      </button>
      <button class="btn btn-action btn-compare">
        <i class="bi bi-shuffle me-2"></i>Bandingkan Konsentrasi
      </button>
      <button class="btn btn-action btn-guide">
        <i class="bi bi-compass me-2"></i>Panduan Pemilihan
      </button>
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
    // Elemen-elemen utama
    const filterButtons = document.querySelectorAll('.filter-btn');
    const konsentrasiCards = document.querySelectorAll('.konsentrasi-card');
    const expandButtons = document.querySelectorAll('.btn-web-expand, .btn-ai-expand');
    const actionButtons = document.querySelectorAll('.btn-action');
    
    // Fungsi untuk filter konsentrasi
    function filterKonsentrasi(category) {
        konsentrasiCards.forEach(card => {
            if (category === 'all' || card.dataset.category === category) {
                card.style.display = 'block';
                
                // Animasi fade in
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100);
            } else {
                card.style.display = 'none';
            }
        });
    }
    
    // Event listener untuk filter buttons
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Hapus active class dari semua buttons
            filterButtons.forEach(btn => {
                btn.classList.remove('active');
                btn.style.transform = 'scale(1)';
            });
            
            // Tambah active class ke button yang diklik
            this.classList.add('active');
            
            // Efek visual pada button
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 150);
            
            // Filter berdasarkan kategori
            const filterCategory = this.getAttribute('data-filter');
            filterKonsentrasi(filterCategory);
            
            // Scroll ke cards setelah filter
            const cardsContainer = document.querySelector('.konsentrasi-cards-container');
            if (cardsContainer && filterCategory !== 'all') {
                cardsContainer.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Event listener untuk expand buttons
    expandButtons.forEach(button => {
        button.addEventListener('click', function() {
            const cardType = this.getAttribute('data-card');
            const card = this.closest('.konsentrasi-card-item');
            const accordionItems = card.querySelectorAll('.accordion-button');
            
            // Toggle semua accordion items
            let anyExpanded = false;
            accordionItems.forEach(item => {
                const collapseTarget = item.getAttribute('data-bs-target');
                const collapseElement = document.querySelector(collapseTarget);
                
                if (collapseElement.classList.contains('show')) {
                    anyExpanded = true;
                }
            });
            
            // Jika ada yang sudah expanded, collapse semua
            if (anyExpanded) {
                accordionItems.forEach(item => {
                    const collapseTarget = item.getAttribute('data-bs-target');
                    const collapseElement = document.querySelector(collapseTarget);
                    const bsCollapse = new bootstrap.Collapse(collapseElement, {
                        toggle: false
                    });
                    bsCollapse.hide();
                    item.classList.add('collapsed');
                });
                
                // Update button text
                this.innerHTML = '<i class="bi bi-chevron-down me-2"></i>Lihat Detail';
                this.style.transform = 'rotate(0deg)';
            } else {
                // Expand semua accordion
                accordionItems.forEach(item => {
                    const collapseTarget = item.getAttribute('data-bs-target');
                    const collapseElement = document.querySelector(collapseTarget);
                    const bsCollapse = new bootstrap.Collapse(collapseElement, {
                        toggle: true
                    });
                    item.classList.remove('collapsed');
                });
                
                // Update button text
                this.innerHTML = '<i class="bi bi-chevron-up me-2"></i>Tutup Detail';
                this.style.transform = 'rotate(180deg)';
                
                // Highlight card
                card.style.boxShadow = '0 0 0 3px ' + 
                    (cardType === 'web' ? 'rgba(67, 97, 238, 0.2)' : 'rgba(46, 196, 182, 0.2)');
                setTimeout(() => {
                    card.style.boxShadow = '';
                }, 2000);
            }
            
            // Animasi button
            this.style.transition = 'transform 0.3s ease';
            setTimeout(() => {
                this.style.transform = '';
            }, 300);
        });
    });
    
    // Event listener untuk action buttons
    actionButtons.forEach(button => {
        button.addEventListener('click', function() {
            const buttonType = this.classList.contains('btn-consult') ? 'consult' : 
                              this.classList.contains('btn-compare') ? 'compare' : 'guide';
            
            // Animasi button
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 150);
            
            // Aksi berdasarkan tipe button
            switch(buttonType) {
                case 'consult':
                    showNotification('Fitur konsultasi akan segera tersedia!');
                    break;
                case 'compare':
                    compareKonsentrasi();
                    break;
                case 'guide':
                    showNotification('Panduan pemilihan akan ditampilkan di sini.');
                    break;
            }
        });
    });
    
    // Fungsi untuk membandingkan konsentrasi
    function compareKonsentrasi() {
        const webCard = document.querySelector('.web-card');
        const aiCard = document.querySelector('.ai-card');
        
        // Animasi highlight
        webCard.style.animation = 'pulse 1s ease';
        aiCard.style.animation = 'pulse 1s ease';
        
        setTimeout(() => {
            webCard.style.animation = '';
            aiCard.style.animation = '';
        }, 1000);
        
        // Tampilkan perbandingan dalam alert (bisa diganti dengan modal)
        const comparisonData = `
            PERBANDINGAN KONSENTRASI:
            
            🎯 KONSENTRASI WEB:
            • Fokus: Frontend & Backend
            • Skill: HTML, CSS, JS, PHP, MySQL
            • Prospek: Web Developer, Full Stack
            • Rating: 4.5/5
            
            🤖 KONSENTRASI SISTEM CERDAS:
            • Fokus: AI & Data Science
            • Skill: Python, ML, Data Analysis
            • Prospek: AI Engineer, Data Scientist
            • Rating: 5.0/5
        `;
        
        // Buat modal perbandingan sederhana
        createComparisonModal();
    }
    
    // Fungsi untuk membuat modal perbandingan
    function createComparisonModal() {
        // Cek apakah modal sudah ada
        if (document.getElementById('comparisonModal')) return;
        
        const modalHTML = `
            <div class="modal fade" id="comparisonModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="bi bi-shuffle me-2"></i>Perbandingan Konsentrasi
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="comparison-card web-comparison">
                                        <h6>Konsentrasi Web</h6>
                                        <div class="comparison-item">
                                            <strong>Fokus:</strong> Frontend & Backend Development
                                        </div>
                                        <div class="comparison-item">
                                            <strong>Bahasa Utama:</strong> JavaScript, PHP
                                        </div>
                                        <div class="comparison-item">
                                            <strong>Prospek Kerja:</strong> Tinggi
                                        </div>
                                        <div class="comparison-item">
                                            <strong>Kompleksitas:</strong> Menengah
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="comparison-card ai-comparison">
                                        <h6>Konsentrasi Sistem Cerdas</h6>
                                        <div class="comparison-item">
                                            <strong>Fokus:</strong> AI & Data Science
                                        </div>
                                        <div class="comparison-item">
                                            <strong>Bahasa Utama:</strong> Python
                                        </div>
                                        <div class="comparison-item">
                                            <strong>Prospek Kerja:</strong> Sangat Tinggi
                                        </div>
                                        <div class="comparison-item">
                                            <strong>Kompleksitas:</strong> Tinggi
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Tambahkan modal ke body
        document.body.insertAdjacentHTML('beforeend', modalHTML);
        
        // Tampilkan modal
        const comparisonModal = new bootstrap.Modal(document.getElementById('comparisonModal'));
        comparisonModal.show();
        
        // Tambah styling untuk modal
        addModalStyles();
    }
    
    // Fungsi untuk menambah styling modal
    function addModalStyles() {
        const style = document.createElement('style');
        style.innerHTML = `
            .comparison-card {
                padding: 20px;
                border-radius: 10px;
                margin-bottom: 15px;
            }
            
            .web-comparison {
                background: rgba(67, 97, 238, 0.05);
                border-left: 4px solid #4361ee;
            }
            
            .ai-comparison {
                background: rgba(46, 196, 182, 0.05);
                border-left: 4px solid #2ec4b6;
            }
            
            .comparison-item {
                padding: 8px 0;
                border-bottom: 1px solid rgba(0,0,0,0.05);
            }
            
            .comparison-item:last-child {
                border-bottom: none;
            }
            
            @keyframes pulse {
                0% { transform: scale(1); }
                50% { transform: scale(1.02); }
                100% { transform: scale(1); }
            }
        `;
        document.head.appendChild(style);
    }
    
    // Fungsi untuk menampilkan notifikasi
    function showNotification(message) {
        // Cek apakah notifikasi sudah ada
        if (document.querySelector('.custom-notification')) return;
        
        const notification = document.createElement('div');
        notification.className = 'custom-notification';
        notification.innerHTML = `
            <div class="notification-content">
                <i class="bi bi-info-circle me-2"></i>
                <span>${message}</span>
            </div>
        `;
        
        // Styling untuk notifikasi
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            z-index: 1050;
            border-left: 4px solid #4361ee;
            animation: slideIn 0.3s ease;
        `;
        
        document.body.appendChild(notification);
        
        // Hapus notifikasi setelah 3 detik
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }, 3000);
        
        // Tambah keyframes untuk animasi
        const style = document.createElement('style');
        style.innerHTML = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            
            @keyframes slideOut {
                from { transform: translateX(0); opacity: 1; }
                to { transform: translateX(100%); opacity: 0; }
            }
        `;
        document.head.appendChild(style);
    }
    
    // Animasi hover untuk skill tags
    const skillTags = document.querySelectorAll('.skill-tag');
    skillTags.forEach(tag => {
        tag.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px)';
        });
        
        tag.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Animasi untuk stat cards
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            const icon = this.querySelector('.stat-icon');
            icon.style.transform = 'scale(1.1) rotate(5deg)';
            icon.style.transition = 'transform 0.3s ease';
        });
        
        card.addEventListener('mouseleave', function() {
            const icon = this.querySelector('.stat-icon');
            icon.style.transform = 'scale(1) rotate(0)';
        });
    });
    
    console.log('Konsentrasi page initialized successfully!');
});
</script>
</body>
</html>