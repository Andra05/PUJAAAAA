<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Formulir Nilai Mahasiswa</title>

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
<!-- Beranda Section -->
<div id="beranda" class="beranda-container">
  <div class="beranda-wrapper">

<!-- Header -->
<div class="beranda-header">
  <div>FORMULIR NILAI MAHASISWA</div>

  <div class="profile-info" onclick="togglePopup()">
    <img src="assets\img\user-icon.png" alt="User Icon" class="profile-icon" />
    <div class="profile-label"> P R O F I L </div>

    <!-- Dropdown Profil -->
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

  <div class="form-wrapper">
    <div class="form-box">
      <form id="form-nilai" novalidate>
      <!-- 1. Algoritma Pemrograman -->
      <label for="AP">1. Algoritma Pemrograman</label>
      <select id="AP" name="AP" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>

      <!-- 2. Algoritma Pemrograman Praktik -->
      <label for="APP">2. Algoritma Pemrograman Praktik</label>
      <select id="APP" name="APP" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>

      <!-- 3. Aljabar Linier -->
      <label for="AL">3. Aljabar Linier</label>
      <select id="AL" name="AL" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>

      <!-- 4. Arsitektur & Organisasi Komputer -->
      <label for="AOK">4. Arsitektur & Organisasi Komputer</label>
      <select id="AOK" name="AOK" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>

      <!-- 5. Basis Data Praktik -->
      <label for="BDP">5. Basis Data Praktik</label>
      <select id="BDP" name="BDP" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>

      <!-- 6. Basis data -->
      <label for="BD">6. Basis data</label>
      <select id="BD" name="BD" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>

      <!-- 7. Kalkulus 2 -->
      <label for="K2">7. Kalkulus 2</label>
      <select id="K2" name="K2" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>

      <!-- 8. Kecerdasan Buatan -->
      <label for="KB">8. Kecerdasan Buatan</label>
      <select id="KB" name="KB" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>

      <!-- 9. Matematika & Statistika Informatika -->
      <label for="MSI">9. Matematika & Statistika Informatika</label>
      <select id="MSI" name="MSI" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>

      <!-- 10. Matematika Diskrit -->
      <label for="MD">10. Matematika Diskrit</label>
      <select id="MD" name="MD" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>

      <!-- 11. Pemrograman Berorientasi Objek Praktik -->
      <label for="PBOP">11. Pemrograman Berorientasi Objek Praktik</label>
      <select id="PBOP" name="PBOP" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>

      <!-- 12. Pemrograman Web -->
      <label for="PW">12. Pemrograman Web</label>
      <select id="PW" name="PW" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>

      <!-- 13. Pemrograman Web Praktik -->
      <label for="PWP">13. Pemrograman Web Praktik</label>
      <select id="PWP" name="PWP" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>

      <!-- 14. Pengembangan Web dan Mobile -->
      <label for="PWM">14. Pengembangan Web dan Mobile</label>
      <select id="PWM" name="PWM" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>

      <!-- 15. Rekayasa Perangkat Lunak -->
      <label for="RPL">15. Rekayasa Perangkat Lunak</label>
      <select id="RPL" name="RPL" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>

      <!-- 16. Sistem Bilangan & Logika Informatika -->
      <label for="SBLI">16. Sistem Bilangan & Logika Informatika</label>
      <select id="SBLI" name="SBLI" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>

      <!-- 17. Sistem Operasi -->
      <label for="SO">17. Sistem Operasi</label>
      <select id="SO" name="SO" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>

      <!-- 18. Statistik & Probabilitas -->
      <label for="SP">18. Statistik & Probabilitas</label>
      <select id="SP" name="SP" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>

      <!-- 19. Struktur Data & Algoritma -->
      <label for="SDA">19. Struktur Data & Algoritma</label>
      <select id="SDA" name="SDA" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>

      <!-- 20. Struktur Data Praktik -->
      <label for="SDP">20. Struktur Data Praktik</label>
      <select id="SDP" name="SDP" required>
        <option value="">Pilih Nilai</option>
        <option value="A">A (Sangat Baik)</option>
        <option value="B">B (Baik)</option>
        <option value="C">C (Cukup)</option>
        <option value="D">D (Kurang)</option>
        <option value="E">E (Sangat Kurang)</option>
      </select>



        <div class="bottom-button">
          <button type="button" id="submit_data">SELESAI</button>
        </div>
      </form>

    </div>
  </div>

<!-- Vendor JS Files -->
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/php-email-form/validate.js"></script>
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

<!-- Main JS File -->
<script>
  // Tambahkan CSS untuk efek 'is-invalid'
  const style = document.createElement('style');
  style.textContent = `
    select.is-invalid {
      border-color: red !important;
      background-color: #ffe5e5;
    }
  `;
  document.head.appendChild(style);

  // Tambahkan event listener ke tombol
  document.getElementById('submit_data').addEventListener('click', function() {
    const form = document.getElementById('form-nilai');
    const button = this;
    const selects = form.querySelectorAll('select[id]');
    const hasil = {};
    let isValid = true;

    // --- 1. Validasi ---
    // Hapus error sebelumnya
    selects.forEach(sel => sel.classList.remove("is-invalid"));

    for (const sel of selects) {
      if (sel.value === "") {
        sel.classList.add("is-invalid");
        isValid = false;
      }
    }

    if (!isValid) {
      Swal.fire({
        icon: 'error',
        title: 'Formulir Tidak Lengkap',
        text: 'Harap isi semua nilai mata kuliah sebelum melanjutkan!',
      });
      // Fokus ke select pertama yang error
      form.querySelector('select.is-invalid').focus();
      return; // Hentikan fungsi jika tidak valid
    }

    // --- 2. Kumpulkan Data ---
    selects.forEach(sel => {
      const id = sel.id;
      const labelEl = document.querySelector(`label[for="${id}"]`);
      const labelTeks = labelEl ? labelEl.innerText.trim() : '';

      hasil[id] = {
        label: labelTeks,
        value: sel.value // Ini akan mengirim "A", "B", "C", dll.
      };
    });

    // --- 3. Kirim ke Backend ---
    button.disabled = true;
    button.innerHTML = 'MEMPROSES... <i class="bi bi-arrow-repeat spin"></i>';

    fetch('auth/save_data.php', { // Pastikan path ini benar
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify(hasil)
      })
      .then(response => {
        if (!response.ok) {
          // Tangani error HTTP seperti 404 atau 500
          throw new Error(`Server merespons dengan status: ${response.status}`);
        }
        return response.json(); // Ubah dari .text() menjadi .json()
      })
      .then(data => {
        // --- 4. Tampilkan Hasil ---
        button.disabled = false;
        button.innerHTML = 'SELESAI';

        console.log('Respons dari PHP:', data);

        // Pastikan 'data' berisi properti yang diharapkan dari Python
        if (data.recommendation) {
          Swal.fire({
            icon: 'success',
            title: 'Rekomendasi Diterima!',
            // Tampilkan hasil dari JSON
            html: `Selamat, rekomendasi peminatan untuk Anda adalah:
                   <br><br>
                   <strong style="font-size: 1.2rem;">${data.recommendation}</strong>
                   <br><br>
                   <div style="text-align: left; margin: 0 auto; width: 220px;">
                     Probabilitas (WEM): ${(data.probability_web * 100).toFixed(2)}%<br>
                     Probabilitas (SCR): ${(data.probability_scr * 100).toFixed(2)}%
                   </div>`,
            confirmButtonText: 'Luar Biasa!'
          });
        } else {
          // Jika JSON ada tapi tidak ada 'recommendation'
          throw new Error('Format respons tidak terduga dari server.');
        }
      })
      .catch(err => {
        // --- 5. Tangani Error (Jaringan atau Server) ---
        button.disabled = false;
        button.innerHTML = 'SELESAI';

        console.error('Gagal mengirim atau memproses:', err);
        Swal.fire({
          icon: 'error',
          title: 'Terjadi Kesalahan',
          text: `Gagal mendapatkan rekomendasi. Silakan coba lagi. (Pesan: ${err.message})`,
        });
      });
  });
</script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/php-email-form/validate.js"></script>
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

<script>
  // Fungsi untuk popup profil
  function togglePopup() {
    document.getElementById('profile-popup').classList.toggle('show');
  }
  window.addEventListener('click', e => {
    const info = document.querySelector('.profile-info');
    const pop = document.getElementById('profile-popup');
    // Pastikan elemen 'info' ada sebelum mengakses 'contains'
    if (info && !info.contains(e.target) && pop) {
      pop.classList.remove('show');
    }
  });

  // Fungsi untuk submenu sidebar
  function toggleSubmenu(el) {
    el.parentElement.classList.toggle('active');
  }
</script>

</body>
</html>

