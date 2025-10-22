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

$status = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $userCtrl->updateData($_POST);
    $status = "success";
  } catch (Exception $e) {
    $status = "error";
  }
}
?>

<!-- MAIN CONTENT -->
<main id="main" class="flex-1 transition-all duration-500 bg-gradient-to-br from-indigo-50 via-white to-blue-50 min-h-screen mt-16 p-4 md:p-10 md:ml-64">

  <!-- HEADER -->
  <div class="text-center mb-10">
    <div class="flex justify-center items-center mb-4">
      <i class="fas fa-user-edit text-green-500 rounded-full p-4 bg-green-100 text-3xl"></i>
    </div>
    <h2 class="text-3xl md:text-4xl font-extrabold text-green-600 tracking-tight mb-2">
      Edit Data Screening Pengguna
    </h2>
    <p class="text-gray-500 text-sm">Perbarui data pengguna dan hasil screening dengan teliti.</p>
    <div class="mt-4 w-24 h-1 bg-green-400 mx-auto rounded-full"></div>
  </div>

  <!-- FORM -->
  <div class="bg-white shadow-2xl rounded-2xl p-8 max-w-4xl mx-auto transition hover:shadow-3xl">
    <form method="POST" class="space-y-6">
      <input type="hidden" name="id_user" value="<?= htmlspecialchars($data['id_user']) ?>">
      <input type="hidden" name="id_hasil" value="<?= htmlspecialchars($id) ?>">

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">
            <i class="fas fa-user text-green-500 mr-2"></i>Nama Lengkap
          </label>
          <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" 
            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-400" required>
        </div>

        <div>
          <label class="block font-semibold text-gray-700 mb-1">
            <i class="fas fa-child text-green-500 mr-2"></i>Umur
          </label>
          <input type="number" name="umur" value="<?= htmlspecialchars($data['umur']) ?>" 
            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500" required>
        </div>

        <div>
          <label class="block font-semibold text-gray-700 mb-1">
            <i class="fas fa-venus-mars text-green-500 mr-2"></i>Jenis Kelamin
          </label>
          <select name="jenis_kelamin" 
            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500">
            <option value="Laki-laki" <?= $data['jenis_kelamin'] === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
            <option value="Perempuan" <?= $data['jenis_kelamin'] === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
          </select>
        </div>

        <div>
          <label class="block font-semibold text-gray-700 mb-1">
            <i class="fas fa-school text-green-500 mr-2"></i>Sekolah
          </label>
          <input type="text" name="sekolah" value="<?= htmlspecialchars($data['sekolah']) ?>" 
            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500">
        </div>

        <div>
          <label class="block font-semibold text-gray-700 mb-1">
            <i class="fas fa-chalkboard text-green-500 mr-2"></i>Kelas
          </label>
          <input type="text" name="kelas" value="<?= htmlspecialchars($data['kelas']) ?>" 
            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500">
        </div>

        <div>
          <label class="block font-semibold text-gray-700 mb-1">
            <i class="fas fa-brain text-green-500 mr-2"></i>Skor Anxietas
          </label>
          <input type="text" name="skor_anxietas" value="<?= htmlspecialchars($data['skor_anxietas']) ?>" 
            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500">
        </div>

        <div>
          <label class="block font-semibold text-gray-700 mb-1">
            <i class="fas fa-heartbeat text-green-500 mr-2"></i>Skor Depresi
          </label>
          <input type="text" name="skor_depresi" value="<?= htmlspecialchars($data['skor_depresi']) ?>" 
            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500">
        </div>
      </div>

      <div>
        <label class="block font-semibold text-gray-700 mb-1">
          <i class="fas fa-comment-medical text-green-500 mr-2"></i>Saran
        </label>
        <textarea name="saran" rows="4" 
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500"><?= htmlspecialchars($data['saran']) ?></textarea>
      </div>

      <div class="flex justify-end space-x-3 mt-6">
        <a href="manage_user.php" class="bg-yellow-400 hover:scale-105 text-white px-5 py-2 rounded-lg transition">
          <i class="fas fa-times mr-2"></i>Batal
        </a>
        <button type="submit" class="bg-gradient-to-r from-teal-500 to-green-500 hover:scale-105 text-white px-5 py-2 rounded-lg transition">
          <i class="fas fa-save mr-2"></i>Simpan Perubahan
        </button>
      </div>
    </form>
  </div>

  <!-- Footer -->
  <?php include "../../../layouts/footer.php"; ?>
</main>

<!-- MODAL NOTIFIKASI -->
<?php if ($status): ?>
<div id="modal-notif" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50 animate-fadeIn">
  <div class="bg-white rounded-2xl shadow-2xl p-8 text-center max-w-md mx-auto transform transition-all scale-100">
    <?php if ($status === "success"): ?>
      <i class="fas fa-check-circle text-green-500 text-5xl mb-3"></i>
      <h3 class="text-lg font-semibold text-gray-700 mb-2">Berhasil!</h3>
      <p class="text-gray-500 mb-5">Data pengguna berhasil diperbarui.</p>
      <button onclick="closeModal()" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg transition">
        <i class="fas fa-times mr-2"></i>Tutup
      </button>
    <?php else: ?>
      <i class="fas fa-times-circle text-red-500 text-5xl mb-3"></i>
      <h3 class="text-lg font-semibold text-gray-700 mb-2">Gagal!</h3>
      <p class="text-gray-500 mb-5">Terjadi kesalahan saat memperbarui data.</p>
      <button onclick="closeModal()" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg transition">
        <i class="fas fa-times mr-2"></i>Tutup
      </button>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>

<script>
function closeModal() {
  const modal = document.getElementById('modal-notif');
  modal.classList.add('opacity-0', 'scale-90');
  setTimeout(() => modal.style.display = 'none', 200);
}

// Fungsi untuk toggle sidebar
  function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    const content = document.getElementById("main");
    const homeBtn = document.getElementById("homeBtn");

    sidebar.classList.toggle("-ml-64");

    // Sidebar terbuka
    if (!sidebar.classList.contains("-ml-64")) {
      content.classList.remove("mx-auto");
      content.classList.add("ml-64");
      if (homeBtn) homeBtn.classList.add("ml-64");Btn
    } else {
      // Sidebar tertutup
      content.classList.remove("ml-64");
      content.classList.add("mx-auto");
      if (homeBtn) homeBtn.classList.remove("ml-64");
    }
  }

  function handleResponsiveSidebar() {
    const sidebar = document.getElementById("sidebar");
    const content = document.getElementById("main");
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

