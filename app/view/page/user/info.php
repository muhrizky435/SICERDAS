<?php
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: ../../auth/login.php");
  exit;
}

include "../../layouts/header.php";
include "../../layouts/sidebar.php";
include "../../layouts/navbar.php";
?>

<div id="content" class="min-h-screen bg-gradient-to-br from-gray-50 to-green-50 px-5 md:px-10 pt-28 lg:ml-64 transition-all duration-300">

  <!-- HERO SECTION -->
  <section class="max-w-6xl text-center bg-white/80 backdrop-blur-xl border border-gray-200 rounded-2xl shadow-lg p-10 mb-12 mx-6 md:mx-0">
    <div class="flex flex-col items-center justify-center space-y-4">
      <div class="inline-block mb-3 px-4 py-1 rounded-full font-extrabold text-white text-2xl shadow-md 
                bg-gradient-to-r from-teal-500 to-green-500"
        style="max-width: fit-content;">
        SICERDAS
      </div>
      <!-- <img src="../../../assets/img/logo.png" alt="Logo SICERDAS" class="w-28 h-28 rounded-full shadow-md bg-white p-2"> -->
      <p class="text-gray-600 text-lg font-semibold">Sistem Deteksi Dini Depresi & Kecemasan Anak-anak</p>
      <p class="text-gray-500 max-w-2xl mx-auto">
        Aplikasi ini membantu guru, orang tua, dan tenaga kesehatan melakukan deteksi dini terhadap tingkat depresi dan kecemasan anak-anak secara cepat dan akurat.
      </p>
    </div>
  </section>

  <!-- FITUR SECTION -->
  <section class="max-w-6xl mb-12 mx-6 md:mx-0">
    <h2 class="text-2xl font-extrabold text-gray-800 mb-8 text-center flex items-center justify-center gap-2">
      <i class="fa-solid fa-star text-yellow-500 text-3xl animate-pulse"></i>
      <span>Fitur Unggulan SICERDAS</span>
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <div class="p-6 bg-white rounded-xl shadow-md hover:shadow-lg transition transform hover:-translate-y-1 border-t-4 border-blue-500 text-center">
        <i class="fa-solid fa-user-check text-blue-500 text-3xl mb-3"></i>
        <h3 class="font-semibold text-gray-800">Screening Psikologis</h3>
        <p class="text-sm text-gray-600 mt-2">Deteksi dini tingkat depresi dan kecemasan berdasarkan kuesioner psikometrik.</p>
      </div>

      <div class="p-6 bg-white rounded-xl shadow-md hover:shadow-lg transition transform hover:-translate-y-1 border-t-4 border-green-500 text-center">
        <i class="fa-solid fa-chart-line text-green-500 text-3xl mb-3"></i>
        <h3 class="font-semibold text-gray-800">Analisis Hasil</h3>
        <p class="text-sm text-gray-600 mt-2">Menampilkan hasil screening dalam bentuk grafik visual dan rekomendasi lanjutan.</p>
      </div>

      <div class="p-6 bg-white rounded-xl shadow-md hover:shadow-lg transition transform hover:-translate-y-1 border-t-4 border-yellow-500 text-center">
        <i class="fa-solid fa-lock text-yellow-500 text-3xl mb-3"></i>
        <h3 class="font-semibold text-gray-800">Keamanan Data</h3>
        <p class="text-sm text-gray-600 mt-2">Data tersimpan dengan enkripsi dan hanya dapat diakses oleh pengguna terotorisasi.</p>
      </div>

      <div class="p-6 bg-white rounded-xl shadow-md hover:shadow-lg transition transform hover:-translate-y-1 border-t-4 border-purple-500 text-center">
        <i class="fa-solid fa-laptop-medical text-purple-500 text-3xl mb-3"></i>
        <h3 class="font-semibold text-gray-800">Manajemen Pengguna</h3>
        <p class="text-sm text-gray-600 mt-2">Admin dapat mengatur akun, data hasil screening, dan laporan dengan mudah.</p>
      </div>
    </div>
  </section>

  <!-- DETAIL INFO -->
  <section class="max-w-6xl bg-white/90 backdrop-blur-lg p-8 rounded-2xl shadow-md mx-6 md:mx-0">
    <h2 class="text-2xl font-bold text-gray-800 mb-4 text-center">
      <i class="fa-solid fa-circle-info text-blue-600 mr-2"></i> Tentang SICERDAS
    </h2>
    <p class="text-gray-600 leading-relaxed text-justify">
      <strong>SICERDAS (Sistem Deteksi Dini Depresi dan Kecemasan Anak-anak)</strong> dikembangkan untuk membantu tenaga pendidik dan profesional kesehatan mental
      dalam mengidentifikasi risiko psikologis anak-anak secara cepat dan akurat.
      Dengan tampilan antarmuka yang ramah pengguna dan hasil analisis yang mudah dipahami,
      SICERDAS berkomitmen mendukung upaya peningkatan kesehatan mental sejak usia dini.
    </p>

    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="bg-blue-50 border border-blue-100 rounded-xl p-5">
        <h3 class="font-semibold text-blue-700 mb-2 flex items-center"><i class="fa-solid fa-code mr-2"></i> Informasi Sistem</h3>
        <ul class="text-sm text-gray-600 space-y-1">
          <li>Versi Aplikasi: <strong>1.0.0</strong></li>
          <li>Framework: PHP Native + TailwindCSS</li>
          <li>Database: MySQL</li>
          <li>Developer: Tim SICERDAS</li>
        </ul>
      </div>

      <div class="bg-green-50 border border-green-100 rounded-xl p-5">
        <h3 class="font-semibold text-green-700 mb-2 flex items-center"><i class="fa-solid fa-envelope mr-2"></i> Kontak Developer</h3>
        <ul class="text-sm text-gray-600 space-y-1">
          <li><i class="fa-solid fa-envelope text-green-600 mr-2"></i> <a href="mailto:sicerdas.support@gmail.com" class="hover:underline">sicerdas.support@gmail.com</a></li>
          <li><i class="fa-brands fa-github text-green-600 mr-2"></i> <a href="https://github.com/sicerdas" target="_blank" class="hover:underline">github.com/sicerdas</a></li>
        </ul>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <?php include "../../layouts/footer.php"; ?>

</div>

<!-- Script js Toggle Sidebar -->
<script>
  function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    const content = document.getElementById("content");
    const homeBtn = document.getElementById("homeBtn");

    sidebar.classList.toggle("-ml-64");

    // Sidebar terbuka
    if (!sidebar.classList.contains("-ml-64")) {
      content.classList.remove("mx-auto");
      content.classList.add("ml-64");
      if (homeBtn) homeBtn.classList.add("ml-64");
    } else {
      // Sidebar tertutup
      content.classList.remove("ml-64");
      content.classList.add("mx-auto");
      if (homeBtn) homeBtn.classList.remove("ml-64");
    }
  }

  function handleResponsiveSidebar() {
    const sidebar = document.getElementById("sidebar");
    const content = document.getElementById("content");
    const homeBtn = document.getElementById("homeBtn");

    if (window.innerWidth < 768) {
      // Mode mobile → sidebar tertutup
      sidebar.classList.add("-ml-64");
      content.classList.remove("ml-64");
      content.classList.add("mx-auto");
      if (homeBtn) homeBtn.classList.remove("ml-64");
    } else {
      // Mode desktop → sidebar terbuka otomatis
      sidebar.classList.remove("-ml-64");
      content.classList.remove("mx-auto");
      content.classList.add("ml-64");
      if (homeBtn) homeBtn.classList.add("ml-64");
    }
  }

  // Jalankan saat pertama kali halaman dimuat
  window.addEventListener("load", handleResponsiveSidebar);

  // Jalankan setiap kali ukuran layar berubah
  window.addEventListener("resize", handleResponsiveSidebar);
</script>