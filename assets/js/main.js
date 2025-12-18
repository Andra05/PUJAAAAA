(function () {
  "use strict";

  document.addEventListener("DOMContentLoaded", () => {
    const menuLinks = document.querySelectorAll(".menu-link");

    function setActiveMenu() {
      const currentHash = window.location.hash;
      const currentPath = window.location.pathname.split("/").pop();

      menuLinks.forEach((link) => {
        link.classList.remove("active");

        const href = link.getAttribute("href");

        // Anchor
        if (currentHash && href === currentHash) {
          link.classList.add("active");
        }

        // Page PHP
        if (!currentHash && href === currentPath) {
          link.classList.add("active");
        }
      });
    }

    setActiveMenu();

    // Profile popup toggle
    document
      .querySelector(".profile-info")
      ?.addEventListener("click", function () {
        const popup = document.getElementById("profile-popup");
        popup.style.display =
          popup.style.display === "block" ? "none" : "block";
      });

    window.addEventListener("click", function (e) {
      const popup = document.getElementById("profile-popup");
      const profileInfo = document.querySelector(".profile-info");
      if (!profileInfo?.contains(e.target)) {
        popup.style.display = "none";
      }
    });

    // Cek login sebelum ke rekomendasi
    // Cek login sebelum ke rekomendasi
    const btn = document.getElementById("btn-get-started");

    if (btn) {
      console.log("✅ Tombol ditemukan.");

      btn.addEventListener("click", function (e) {
        e.preventDefault();
        console.log("🔁 Tombol diklik, mulai fetch...");

        fetch("auth/check_login.php")
          .then((res) => {
            console.log("📥 Response diterima");
            return res.text();
          })
          .then((data) => {
            console.log("📦 Data dari server:", data);
            if (data.trim() === "true") {
              window.location.href = "formminat.php";
            } else {
              alert("Silakan login terlebih dahulu.");
              window.location.href = "auth/login.php";
            }
          })
          .catch((err) => {
            console.error("❌ Fetch error:", err);
          });
      });
    } else {
      console.error("❌ Tombol #btn-get-started tidak ditemukan.");
    }

    document.querySelectorAll(".init-swiper").forEach((swiperEl) => {
      const configScript = swiperEl.querySelector("script.swiper-config");
      if (!configScript) return;
      const config = JSON.parse(configScript.textContent);
      new Swiper(swiperEl, config);
    });
  }); // END DOMContentLoaded
})(); // END IIFE
