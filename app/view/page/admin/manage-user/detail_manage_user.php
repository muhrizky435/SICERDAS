<?php
session_start();
require_once "../../../../controllers/UserController.php";
include "../../../layouts/header.php";
include "../../../layouts/sidebar.php";
include "../../../layouts/navbar.php";

$id = $_GET['id'] ?? null;
if (!$id) {
  echo "<div class='text-center text-red-500 mt-10'>ID tidak ditemukan!</div>";
  exit;
}

$userCtrl = new UserController();
$data = $userCtrl->getDetail($id);
?>

<!-- Content -->
<main id="main"
  class="flex-1 transition-all duration-500 bg-gradient-to-br from-indigo-50 via-white to-blue-50 min-h-screen mt-16 p-4 md:p-10 md:ml-64">

  <!-- Header -->
  <div class="text-center mb-10">
    <div class="flex justify-center items-center mb-4">
      <i class="fas fa-user text-green-500 rounded-full p-4 bg-green-100 text-3xl shadow-sm"></i>
    </div>
    <h2 class="text-3xl md:text-4xl font-extrabold text-green-600 tracking-tight mb-2">
      Detail Data Screening Pengguna
    </h2>
    <p class="text-gray-500 text-sm">Informasi lengkap pengguna dan hasil screening</p>
    <div class="mt-4 w-24 h-1 bg-green-400 mx-auto rounded-full"></div>
  </div>

  <!-- Card Data -->
  <div class="bg-white shadow-xl rounded-2xl p-8 max-w-5xl mx-auto border border-gray-200 backdrop-blur-md">

    <!-- Data User -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-700 text-base">
      <div class="flex items-center">
        <i class="fas fa-user text-green-500 w-6"></i>
        <span class="ml-2"><strong>Nama:</strong> <?= htmlspecialchars($data['nama']) ?></span>
      </div>
      <div class="flex items-center">
        <i class="fas fa-child text-green-500 w-6"></i>
        <span class="ml-2"><strong>Umur:</strong> <?= htmlspecialchars($data['umur']) ?> tahun</span>
      </div>
      <div class="flex items-center">
        <i class="fas fa-venus-mars text-green-500 w-6"></i>
        <span class="ml-2"><strong>Jenis Kelamin:</strong> <?= htmlspecialchars($data['jenis_kelamin']) ?></span>
      </div>
      <div class="flex items-center">
        <i class="fas fa-school text-green-500 w-6"></i>
        <span class="ml-2"><strong>Sekolah:</strong> <?= htmlspecialchars($data['sekolah']) ?></span>
      </div>
      <div class="flex items-center">
        <i class="fas fa-chalkboard text-green-500 w-6"></i>
        <span class="ml-2"><strong>Kelas:</strong> <?= htmlspecialchars($data['kelas']) ?></span>
      </div>
      <div class="flex items-center">
        <i class="fas fa-calendar-alt text-green-500 w-6"></i>
        <span class="ml-2"><strong>Tanggal Screening:</strong> <?= htmlspecialchars($data['tanggal']) ?></span>
      </div>
    </div>

    <!-- Hasil Screening -->
    <div class="mt-10 border-t border-gray-200 pt-6">
      <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center gap-2">
        🧠 <span>Hasil Screening</span>
      </h3>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div
          class="bg-blue-50 border border-blue-100 rounded-xl p-4 shadow-sm hover:shadow-md transition-transform hover:scale-[1.02]">
          <strong>Skor Anxietas:</strong>
          <p class="mt-1 text-blue-700 text-lg font-semibold"><?= htmlspecialchars($data['skor_anxietas']) ?></p>
        </div>
        <div
          class="bg-purple-50 border border-purple-100 rounded-xl p-4 shadow-sm hover:shadow-md transition-transform hover:scale-[1.02]">
          <strong>Skor Depresi:</strong>
          <p class="mt-1 text-purple-700 text-lg font-semibold"><?= htmlspecialchars($data['skor_depresi']) ?></p>
        </div>
      </div>

      <div class="mt-6">
        <strong class="block mb-2 text-gray-800">Saran:</strong>
        <div class="bg-gray-50 border border-gray-200 p-4 rounded-lg text-gray-700 leading-relaxed">
          <?= nl2br(htmlspecialchars($data['saran'])) ?>
        </div>
      </div>
    </div>

    <!-- Tombol Aksi -->
    <div class="flex justify-end mt-10 space-x-3">
      <a href="manage_user.php"
        class="bg-yellow-400 hover:bg-yellow-500 text-white px-5 py-2.5 rounded-lg transition-transform duration-300 shadow-md hover:scale-105 flex items-center gap-2">
        <i class="fas fa-arrow-left"></i> Kembali
      </a>
      <a href="edit_manage_user.php?id=<?= htmlspecialchars($id) ?>"
        class="bg-gradient-to-r from-teal-500 to-green-500 hover:from-teal-600 hover:to-green-600 text-white px-5 py-2.5 rounded-lg transition-transform duration-300 shadow-md hover:scale-105 flex items-center gap-2">
        <i class="fas fa-edit"></i> Edit Data
      </a>
    </div>
  </div>

  <!-- Footer -->
  <?php include "../../../layouts/footer.php"; ?>
</main>

<!-- Script: Toggle Sidebar Otomatis -->
<script>
document.addEventListener("DOMContentLoaded", () => {
  const sidebar = document.getElementById("sidebar");
  const main = document.getElementById("main");
  const homeBtn = document.getElementById("homeBtn");

  function adjustSidebar() {
    if (window.innerWidth < 768) {
      sidebar.classList.add("-ml-64");
      main.classList.remove("ml-64");
      main.classList.add("mx-auto");
      if (homeBtn) homeBtn.classList.remove("ml-64");
    } else {
      sidebar.classList.remove("-ml-64");
      main.classList.add("ml-64");
      main.classList.remove("mx-auto");
      if (homeBtn) homeBtn.classList.add("ml-64");
    }
  }

  adjustSidebar();
  window.addEventListener("resize", adjustSidebar);
});
</script>
