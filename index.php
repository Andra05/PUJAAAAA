<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Rekominasi</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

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

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Di bagian <head> -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />



</head>

<body>
  <div class="sidebar">
  <div class="sidebar-logo">
    <img src="assets/img/LOGO.png" alt="Logo" class="logo-icon">
  </div>

  <ul class="sidebar-menu">
    <?php include 'sidebar.php'; ?>
  </ul>
</div>

<!-- Konten utama -->
<main class="main-content">
  <!-- ... semua konten dari <main> sampai <footer> dipindahkan ke sini ... -->

  <!-- Beranda Section -->
  <div id="beranda" class="beranda-container">
    <div class="beranda-wrapper">

      <!-- Header -->
      <div class="beranda-header">
        <div>BERANDA</div>
        <div class="profile-info" onclick="togglePopup()">
          <img src="assets/img/user-icon.png" alt="User Icon" class="profile-icon" />
          <div class="profile-label"> P R O F I L </div>

          <!-- Dropdown Profil (di dalam profile-info) -->
          <div id="profile-popup" class="profile-dropdown">
            <div class="dropdown-header">PROFIL INFO</div>

            <?php if (isset($_SESSION['user'])): ?>
              <h4><?php echo htmlspecialchars($_SESSION['user']['username']); ?></h4>
              <p><?php echo htmlspecialchars($_SESSION['user']['email']); ?></p>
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

      <!-- Hero Section -->
      <section class="hero" id="hero">
        <div id="hero-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="assets/img/hero-carousel/hero-carousel-1.jpg" class="d-block w-100" alt="">
              <div class="hero-overlay"></div>
              <div class="hero-content">
                <h2>Sistem Rekomendasi Pemilihan Konsentrasi Mahasiswa</h2>
                <p>Solusi Tepat Menentukan Peminatan dengan Percaya Diri</p>
                    <!-- Changed href to rekomendasi.html, assuming this is the recommendations page after login -->
                     <a href="auth/login.php" class="btn-get-started" id="btn-get-started">Dapatkan Rekomendasi</a>
                    </div>
                  </div>

            <div class="carousel-item">
              <img src="assets/img/hero-carousel/hero-carousel-2.jpg" class="d-block w-100" alt="">
              <div class="hero-overlay"></div>
              <div class="hero-content">
                <h2>Kenali Pilihan Peminatan!</h2>
                <p>Temukan detail peminatan, termasuk mata kuliah, dan keunggulan masing-masing.</p>
                <a href="peminatan.php" class="btn-get-started">Kenali Peminatan</a>
              </div>
            </div>

            <div class="carousel-item">
              <img src="assets/img/hero-carousel/hero-carousel-3.jpg" class="d-block w-100" alt="">
              <div class="hero-overlay"></div>
              <div class="hero-content">
                <h2>Persiapkan Masa Depan</h2>
                <h2>dengan Prospek Kerja Menjanjikan</h2>
                <p></p>
                <a href="prospek.php" class="btn-get-started">Jelajahi Prospek Kerja</a>
              </div>
            </div>
          </div> <!-- akhir carousel-inner -->

          <!-- Custom Arrow Controls -->
          <button class="carousel-control-prev" type="button" data-bs-target="#hero-carousel" data-bs-slide="prev">
            <span><i class="fas fa-chevron-left fa-2x text-white"></i></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#hero-carousel" data-bs-slide="next">
            <span><i class="fas fa-chevron-right fa-2x text-white"></i></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div> <!-- akhir hero-carousel -->
      </section> <!-- akhir hero -->

      <!-- About Section -->


    <!-- Services Section -->
    <section id="services" class="services section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2><strong>Mengapa Sistem Ini Penting?</strong></h2>
        <p>Penjelasan singkat tentang tujuan dan manfaat sistem.</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="service-item  position-relative">
              <div class="icon">
                <i class="fas fa-exclamation-triangle"></i>
              </div>
                <h3>Tantangan Mahasiswa</h3>
              <p>Mahasiswa bingung menentukan minat sehingga ragu untuk mengambil keputusan.</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="fas fa-lightbulb"></i>
              </div>
                <h3>Solusi yang Ditawarkan Sistem</h3>
              <p>Sistem ini melakukan analisis nilai mahasiswa untuk memberikan rekomendasi yang objektif dan tepat sasaran.</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="fas fa-clipboard-check"></i>
              </div>
                <h3>Pengisian Formulir yang Mudah</h3>
              <p>Mahasiswa hanya perlu mengisi formulir nilai mahasiswa.</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="fas fa-cogs"></i>
              </div>
                <h3>Perhitungan dengan Metode AI</h3>
              <p>Menggunakan Cosine Similarity</p>
              <a href="#" class="stretched-link"></a>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="fas fa-list-alt"></i>
              </div>
                <h3>Hasil Rekomendasi yang Transparan</h3>
              <p>Menampilkan rekomendasi konsentrasi beserta nilai Cosine Similaritynya.</p>
              <a href="#" class="stretched-link"></a>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="fas fa-briefcase"></i>
              </div>
                <h3>Mendukung Perencanaan Karier</h3>
              <p>Dilengkapi dengan informasi konsentrasi berupa mata kuliah dan prospek kerja dimasing-masing konsentrasi.</p>
              <a href="#" class="stretched-link"></a>
            </div>
          </div><!-- End Service Item -->
                </div> <!-- akhir beranda-wrapper -->

        </div>

    </section><!-- /Services Section -->

    </div> <!-- akhir beranda-wrapper -->
  </div> <!-- akhir beranda-container -->

</main> <!-- akhir main-content -->

          
          <!---footer--->
          <footer id="footer" class="footer light-background">

            <div class="container footer-top">
              <div class="row gy-4">
                <div class="col-lg-4 col-md-6 footer-about">
                  <a href="index.html" class="logo d-flex align-items-center">
                    <span class="sitename">Rekominasi</span>
                  </a>
                  <div class="footer-contact pt-3">
                    <p>A108 Adam Street</p>
                    <p>New York, NY 535022</p>
                    <p class="mt-3"><strong>Phone:</strong> <span>+1 5589 55488 55</span></p>
                    <p><strong>Email:</strong> <span>info@example.com</span></p>
                  </div>
                  <div class="social-links d-flex mt-4">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                  </div>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                  <h4>Useful Links</h4>
                  <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">About us</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">Terms of service</a></li>
                    <li><a href="#">Privacy policy</a></li>
                  </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                  <h4>Our Services</h4>
                  <ul>
                    <li><a href="#">Web Design</a></li>
                    <li><a href="#">Web Development</a></li>
                    <li><a href="#">Product Management</a></li>
                    <li><a href="#">Marketing</a></li>
                    <li><a href="#">Graphic Design</a></li>
                  </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                  <h4>Hic solutasetp</h4>
                  <ul>
                    <li><a href="#">Molestiae accusamus iure</a></li>
                    <li><a href="#">Excepturi dignissimos</a></li>
                    <li><a href="#">Suscipit distinctio</a></li>
                    <li><a href="#">Dilecta</a></li>
                    <li><a href="#">Sit quas consectetur</a></li>
                  </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                  <h4>Nobis illum</h4>
                  <ul>
                    <li><a href="#">Ipsam</a></li>
                    <li><a href="#">Laudantium dolorum</a></li>
                    <li><a href="#">Dinera</a></li>
                    <li><a href="#">Trodelas</a></li>
                    <li><a href="#">Flexo</a></li>
                  </ul>
                </div>

              </div>
            </div>

            <div class="container copyright text-center mt-4">
              <p>© <span>Copyright</span> <strong class="px-1 sitename">Medilab</strong> <span>All Rights Reserved</span></p>
              <div class="credits">
                <!-- All the links in the footer should remain intact. -->
                <!-- You can delete the links only if you've purchased the pro version. -->
                <!-- Licensing information: https://bootstrapmade.com/license/ -->
                <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
                Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
              </div>
            </div>
                </footer>
      
      <!-- Scroll Top -->
       <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
       
       <!-- Preloader -->
        <script>
        window.addEventListener("load", () => {
        const preloader = document.getElementById('preloader');
        if (preloader) {
        preloader.remove();
        }
        });
        </script>
        
        <!-- Vendor JS Files -->
        <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="assets/vendor/php-email-form/validate.js"></script>
        <script src="assets/vendor/aos/aos.js"></script>
        <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
        <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
        <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

        <!-- Main JS File -->
        <script src="assets/js/main.js"></script>
        <!-- Sebelum </body> -->
        <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
        <!-- Swiper JS -->
        <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>

         <script>
         AOS.init();
         </script>

         </body>
         </html>