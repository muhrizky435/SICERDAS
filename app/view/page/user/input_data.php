<?php
session_start();
$errorMessage = $_SESSION['error_message'] ?? null;
unset($_SESSION['error_message']);

if (!isset($_SESSION['id_user'])) {
  header("Location: ../../auth/login.php");
  exit;
}
?>



<?php include "../../layouts/header.php"; ?>
<?php include "../../layouts/navbar.php"; ?>
<?php include "../../layouts/sidebar.php"; ?>

<main id="main" class="flex-1 main-bg flex flex-col transition-all duration-500">
  <div id="formContainer" class="max-w-5xl ml-8 mr-8 md:mr-8 md:ml-72 bg-white/95 backdrop-blur-lg rounded-2xl shadow-2xl p-10 mt-28 mb-10 border border-gray-100 transition-all duration-500 animate-fadeUp">

    <!-- Judul -->
    <div class="text-center mb-8">
      <h2 class="text-3xl font-bold text-gray-800">
        <span class="bg-clip-text text-transparent bg-gradient-to-r from-teal-500 to-green-500">
          Input Data Anak
        </span>
      </h2>
      <p class="text-sm text-gray-500 mt-2">Lengkapi data anak sebelum melakukan screening</p>
    </div>

    <!-- Form -->
    <form action="../../../controllers/UserController.php" method="POST" class="space-y-6">

      <!-- Nama -->
      <div>
        <label class="block text-gray-700 font-semibold mb-1">Nama Lengkap</label>
        <div class="flex items-center border border-gray-300 rounded-xl shadow-sm focus-within:ring-2 focus-within:ring-teal-400 transition">
          <span class="px-3 text-teal-500"><i class="fas fa-user"></i></span>
          <input type="text" name="nama" placeholder="Masukkan nama lengkap anak" required
            class="w-full p-3 border-0 rounded-r-xl focus:outline-none">
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Umur -->
        <div>
          <label class="block text-gray-700 font-semibold mb-1">Umur</label>
          <div class="flex items-center border border-gray-300 rounded-xl shadow-sm focus-within:ring-2 focus-within:ring-teal-400 transition">
            <span class="px-3 text-teal-500"><i class="fas fa-child"></i></span>
            <input type="number" name="umur" placeholder="Masukkan umur anak" required
              class="w-full p-3 border-0 rounded-r-xl focus:outline-none">
          </div>
        </div>

        <!-- Jenis Kelamin -->
        <div>
          <label class="block text-gray-700 font-semibold mb-1">Jenis Kelamin</label>
          <div class="flex items-center border border-gray-300 rounded-xl shadow-sm focus-within:ring-2 focus-within:ring-teal-400 transition">
            <span class="px-3 text-teal-500"><i class="fas fa-venus-mars"></i></span>
            <select name="jenis_kelamin" required
              class="w-full p-3 border-0 rounded-r-xl focus:outline-none">
              <option value="" disabled selected>-- Pilih Jenis Kelamin --</option>
              <option value="Laki-laki">Laki-laki</option>
              <option value="Perempuan">Perempuan</option>
            </select>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Sekolah -->
        <div>
          <label class="block text-gray-700 font-semibold mb-1">Sekolah</label>
          <div class="flex items-center border border-gray-300 rounded-xl shadow-sm focus-within:ring-2 focus-within:ring-teal-400 transition">
            <span class="px-3 text-teal-500"><i class="fas fa-school"></i></span>
            <input type="text" name="sekolah" placeholder="Nama sekolah anak" required
              class="w-full p-3 border-0 rounded-r-xl focus:outline-none">
          </div>
        </div>

        <!-- Kelas -->
        <div>
          <label class="block text-gray-700 font-semibold mb-1">Kelas</label>
          <div class="flex items-center border border-gray-300 rounded-xl shadow-sm focus-within:ring-2 focus-within:ring-teal-400 transition">
            <span class="px-3 text-teal-500"><i class="fas fa-book-open"></i></span>
            <input type="text" name="kelas" placeholder="Contoh: 5A / 6B" required
              class="w-full p-3 border-0 rounded-r-xl focus:outline-none">
          </div>
        </div>
      </div>

      <!-- No HP -->
      <div>
        <label class="block text-gray-700 font-semibold mb-1">Nomor HP</label>
        <div class="flex items-center border border-gray-300 rounded-xl shadow-sm focus-within:ring-2 focus-within:ring-teal-400 transition">
          <span class="px-3 text-teal-500"><i class="fas fa-phone"></i></span>
          <input type="text" name="no_hp" placeholder="08xxxxxxxxxx" required
            class="w-full p-3 border-0 rounded-r-xl focus:outline-none">
        </div>
      </div>

      <!-- Alamat -->
      <div>
        <label class="block text-gray-700 font-semibold mb-1">Alamat Lengkap</label>
        <div class="flex items-start border border-gray-300 rounded-xl shadow-sm focus-within:ring-2 focus-within:ring-teal-400 transition">
          <span class="px-3 py-3 text-teal-500"><i class="fas fa-map-marker-alt"></i></span>
          <textarea name="alamat" rows="3" placeholder="Masukkan alamat lengkap anak..." required
            class="w-full p-3 border-0 rounded-r-xl focus:outline-none resize-none"></textarea>
        </div>
      </div>

      <!-- Tombol -->
      <div class="text-center pt-4">
        <button type="submit" name="simpan_data"
          class="bg-gradient-to-r from-teal-500 to-green-500 text-white font-semibold px-8 py-3 rounded-xl shadow-md hover:shadow-xl hover:scale-105 transition transform">
          <i class="fas fa-paper-plane mr-2"></i> Simpan & Lanjut Screening
        </button>
      </div>
    </form>
  </div>

  <!-- Modal Error -->
  <?php if ($errorMessage): ?>
    <div id="errorModal" class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white p-6 rounded-xl shadow-lg max-w-md w-full text-center">
        <h2 class="text-xl font-bold text-red-600 mb-3">Peringatan!</h2>
        <p class="text-gray-700 mb-5"><?= $errorMessage ?></p>
        <div class="flex justify-center gap-2">
          <button onclick="closeModal()" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">Tutup</button>
          <a href="input_data.php" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">Kembali ke Form</a>
        </div>
      </div>
    </div>
  <?php endif; ?>
</main>

<!-- script toggle -->
<script>
  let sidebarVisible = true;

  function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    const formContainer = document.getElementById("formContainer");
    const homeBtn = document.getElementById("homeBtn");

    sidebar.classList.toggle("-ml-64");

    if (!sidebar.classList.contains("-ml-64")) {
      // Sidebar terbuka
      formContainer.classList.remove("mr-8", "ml-8");
      formContainer.classList.add("md:mr-8", "md:ml-72");
      if (homeBtn) homeBtn.classList.add("ml-64");
      sidebarVisible = true;
    } else {
      // Sidebar tertutup
      formContainer.classList.remove("md:mr-8", "md:ml-72");
      formContainer.classList.add("mr-8", "ml-8");
      if (homeBtn) homeBtn.classList.remove("ml-64");
      sidebarVisible = false;
    }
  }

  function handleResponsiveSidebar() {
    const sidebar = document.getElementById("sidebar");
    const formContainer = document.getElementById("formContainer");
    const homeBtn = document.getElementById("homeBtn");

    if (window.innerWidth < 768) {
      // Mode mobile → sidebar tertutup
      sidebar.classList.add("-ml-64");
      formContainer.classList.remove("md:mr-8", "md:ml-72");
      formContainer.classList.add("mr-8", "ml-8");
      if (homeBtn) homeBtn.classList.remove("ml-64");
      sidebarVisible = false;
    } else {
      // Mode desktop → sidebar terbuka
      sidebar.classList.remove("-ml-64");
      formContainer.classList.remove("mr-8", "ml-8");
      formContainer.classList.add("md:mr-8", "md:ml-72");
      if (homeBtn) homeBtn.classList.add("ml-64");
      sidebarVisible = true;
    }
  }

  // Tutup modal error
  function closeModal() {
    document.getElementById("errorModal").classList.add("hidden");
  }

  // Jalankan saat halaman pertama kali dimuat
  window.addEventListener("load", handleResponsiveSidebar);

  // Jalankan saat ukuran layar berubah
  window.addEventListener("resize", handleResponsiveSidebar);
</script>


<?php include "../../layouts/footer.php"; ?>