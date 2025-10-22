<?php include '../../layouts/header.php'; ?>
<?php include '../../layouts/navbar.php'; ?>
<?php include '../../layouts/sidebar.php'; ?>

<?php
$anxScore = $_GET['anxietas_score'] ?? 0;
$depScore = $_GET['depresi_score'] ?? 0;
$statusAnx = $_GET['status_anxietas'] ?? '-';
$statusDep = $_GET['status_depresi'] ?? '-';
$saran = $_GET['saran'] ?? '';
?>

<!-- Kontainer Utama -->
<div id="content" class="justify-center items-center bg-gradient-to-br from-indigo-100 via-white to-pink-100 px-8 md:px-8 py-10 pt-24 transition-all duration-500">

  <div class="bg-white/90 mx-auto backdrop-blur-lg rounded-3xl shadow-2xl max-w-4xl p-10 border border-gray-200 animate-fadeIn">
    <!-- Header -->
    <div class="text-center mb-10">
      <div class="flex justify-center mb-4">
        <div class="bg-gradient-to-r from-indigo-500 to-pink-400 p-4 rounded-full shadow-lg">
          <i class="fa-solid fa-brain text-white text-3xl"></i>
        </div>
      </div>
      <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">Hasil Skrining</h1>
      <p class="text-gray-500 mt-3">Berikut hasil analisis dari skrining yang telah kamu isi.</p>
    </div>

    <!-- Card Hasil -->
    <div class="bg-gradient-to-r from-indigo-50 to-pink-50 p-8 rounded-2xl shadow-inner border border-gray-100">
      <div class="space-y-4">
        <p class="text-lg flex items-center">
          <i class="fa-solid fa-face-flushed text-indigo-500 mr-2 text-xl"></i>
          <span class="font-semibold text-indigo-600">Anxietas:</span>&nbsp;
          <?= htmlspecialchars($statusAnx) ?>
          <span class="ml-2 text-gray-500">(Skor: <?= htmlspecialchars($anxScore) ?>)</span>
        </p>

        <p class="text-lg flex items-center">
          <i class="fa-solid fa-face-frown text-pink-500 mr-2 text-xl"></i>
          <span class="font-semibold text-pink-600">Depresi:</span>&nbsp;
          <?= htmlspecialchars($statusDep) ?>
          <span class="ml-2 text-gray-500">(Skor: <?= htmlspecialchars($depScore) ?>)</span>
        </p>

        <div class="bg-white/70 p-5 rounded-xl text-gray-700 leading-relaxed border border-gray-100 shadow-sm">
          <i class="fa-solid fa-lightbulb text-yellow-400 mr-2"></i>
          <?= nl2br(htmlspecialchars($saran)) ?>
        </div>
      </div>
    </div>

    <!-- Tombol Aksi -->
    <div class="mt-10 flex flex-wrap justify-center items-center gap-4 text-center">
      <!-- Tombol Ulangi Skrining -->
      <a href="skrining.php"
        class="flex items-center justify-center bg-gradient-to-r from-blue-500 to-indigo-500 
         text-white py-3 px-6 rounded-xl font-semibold shadow-md 
         hover:scale-105 hover:shadow-lg transition transform active:scale-95 gap-2 
         min-w-[140px]">
        <i class="fa-solid fa-rotate-right"></i>
        <span>Ulangi</span>
      </a>

      <!-- Tombol Lihat Detail -->
      <form id="formDetail" action="hasil_screening.php" method="POST" class="flex items-center justify-center">
        <input type="hidden" name="anxietas_score" value="<?= htmlspecialchars($anxScore) ?>">
        <input type="hidden" name="depresi_score" value="<?= htmlspecialchars($depScore) ?>">
        <input type="hidden" name="status_anxietas" value="<?= htmlspecialchars($statusAnx) ?>">
        <input type="hidden" name="status_depresi" value="<?= htmlspecialchars($statusDep) ?>">
        <input type="hidden" name="saran" value="<?= htmlspecialchars($saran) ?>">

        <button type="submit" id="btnDetail"
          class="flex items-center justify-center bg-gradient-to-r from-teal-500 to-green-500 
          text-white py-3 px-6 rounded-xl font-semibold shadow-md 
          hover:scale-105 hover:shadow-lg transition transform active:scale-95 gap-2 
          min-w-[140px]">
          <i class="fa-solid fa-arrow-right"></i>
          <span>Proses Skrining</span>
        </button>
      </form>
    </div>
  </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay"
  class="hidden fixed inset-0 bg-white/80 backdrop-blur-sm flex flex-col justify-center items-center z-50 transition-opacity duration-300">
  <div class="w-16 h-16 border-4 border-t-transparent border-indigo-500 rounded-full animate-spin"></div>
  <p class="mt-6 text-gray-700 font-semibold text-lg flex items-center gap-2 animate-pulse">
    <i class="fa-solid fa-spinner fa-spin text-indigo-500"></i>
    Memproses data...
  </p>
</div>

<?php include '../../layouts/footer.php'; ?>

<script>
  // Loading animasi
  document.getElementById("formDetail").addEventListener("submit", function(e) {
    e.preventDefault();
    const overlay = document.getElementById("loadingOverlay");
    overlay.classList.remove("hidden");

    // Delay simulasi loading (1.5 detik)
    setTimeout(() => {
      this.submit();
    }, 1500);
  });

  // Sidebar toggle dan responsif
  function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    const content = document.getElementById("content");
    const homeBtn = document.getElementById("homeBtn");

    sidebar.classList.toggle("-ml-64");
    if (!sidebar.classList.contains("-ml-64")) {
      content.classList.add("ml-64");
      if (homeBtn) homeBtn.classList.add("ml-64");
    } else {
      content.classList.remove("ml-64");
      if (homeBtn) homeBtn.classList.remove("ml-64");
    }
  }

  function handleResponsiveSidebar() {
    const sidebar = document.getElementById("sidebar");
    const content = document.getElementById("content");
    const homeBtn = document.getElementById("homeBtn");

    if (window.innerWidth < 768) {
      sidebar.classList.add("-ml-64");
      content.classList.remove("ml-64");
      if (homeBtn) homeBtn.classList.remove("ml-64");
    } else {
      sidebar.classList.remove("-ml-64");
      content.classList.add("ml-64");
      if (homeBtn) homeBtn.classList.add("ml-64");
    }
  }

  window.addEventListener("load", handleResponsiveSidebar);
  window.addEventListener("resize", handleResponsiveSidebar);
</script>