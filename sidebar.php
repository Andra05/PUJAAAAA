
    <li><a href="/test/#beranda" class="menu-link"><i class="bi bi-house-door me-3"></i>BERANDA</a></li>
    <li><a href="/test/#services" class="menu-link"><i class="bi bi-info-circle me-3"></i>TENTANG</a></li>

    <li class="menu-heading">
      <div class="heading-line">
        <div class="line"></div>
        <span class="menu-title">REKOMENDASI PEMINATAN</span>
      </div>
    </li>

    <li class="menu-item">
      <a class="menu-link <?= basename($_SERVER['PHP_SELF']) == 'formminat.php' ? 'active' : '' ?>" href="formminat.php" id="btn-get-started">
        <i class="bi bi-clipboard-check me-3"></i>PENGISIAN FORMULIR
      </a>
    </li>

    <li class="menu-item">
      <a class="menu-link <?= basename($_SERVER['PHP_SELF']) == 'riwayat.php' ? 'active' : '' ?>" href="riwayat.php" id="btn-get-started">
        <i class="bi bi-clock-history me-3"></i>RIWAYAT REKOMENDASI
      </a>
    </li>

<li class="menu-heading">
  <div class="heading-line">
    <div class="line"></div>
    <span class="menu-title">KONSENTRASI & KARIER</span>
  </div>
</li>

<li class="menu-item">
  <a class="menu-link <?= basename($_SERVER['PHP_SELF']) == 'peminatan.php' ? 'active' : '' ?>" href="peminatan.php">
    <span><i class="bi bi-lightbulb me-3"></i>KONSENTRASI</span>
  </a>
</li>

<li class="menu-item">
  <a class="menu-link <?= basename($_SERVER['PHP_SELF']) == 'prospek.php' ? 'active' : '' ?>" href="prospek.php">
    <span><i class="bi bi-briefcase me-3"></i>PROSPEK KERJA</span>
  </a>
</li>

    <li class="menu-heading">
      <div class="heading-line">
        <div class="line"></div>
        <span class="menu-title">PUSAT BANTUAN</span>
      </div>
    </li>

    <li class="menu-item">
      <a href="#footer" class="menu-link">
        <i class="bi bi-telephone me-3"></i>KONTAK KAMI
      </a>
    </li>