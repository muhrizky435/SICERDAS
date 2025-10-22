<?php
session_start();
require_once "../../../../config/koneksi.php";
include "../../../layouts/header.php";
include "../../../layouts/sidebar.php";
include "../../../layouts/navbar.php";

class UserManagement extends Koneksi
{
  public function getAllScreening()
  {
    $sql = "SELECT du.nama, du.umur, du.jenis_kelamin, du.sekolah, 
                 hs.skor_anxietas, hs.skor_depresi, hs.saran, hs.tanggal, hs.id_hasil
          FROM data_user du
          JOIN (
              SELECT id_hasil, id_user, skor_anxietas, skor_depresi, saran, tanggal
              FROM hasil_screening
              WHERE (id_user, tanggal) IN (
                  SELECT id_user, MAX(tanggal)
                  FROM hasil_screening
                  GROUP BY id_user
              )
          ) hs ON du.id_user = hs.id_user
          ORDER BY hs.tanggal DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
}

$userM = new UserManagement();
$data = $userM->getAllScreening();
?>

<!-- MAIN CONTENT -->
<main id="main"
  class="flex-1 flex flex-col transition-all duration-500 min-w-0 
         bg-gradient-to-br from-indigo-50 via-white to-pink-50 min-h-screen mt-16 p-4 md:p-10 md:ml-64">

  <!-- Header -->
  <div class="text-center mb-10 animate-fadeIn">
    <h1 class="text-3xl md:text-4xl font-extrabold text-green-500 mb-2 tracking-tight">
      Manajemen Data Screening Pengguna
    </h1>
    <p class="text-gray-500 text-sm md:text-base">Pantau hasil screening dan kelola data pengguna dengan mudah.</p>
  </div>

  <!-- Table Wrapper -->
  <div class="w-full max-w-7xl mx-auto bg-white/80 backdrop-blur-xl rounded-2xl shadow-2xl border border-gray-100 p-6 animate-fadeIn">

    <!-- Table Title -->
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-lg md:text-xl font-semibold text-gray-700 flex items-center gap-2">
        <i class="fa-solid fa-database text-teal-500"></i> Data Screening
      </h2>
      <div class="text-sm text-gray-500">Total Data: <span class="font-semibold"><?= count($data) ?></span></div>
    </div>

    <!-- Responsive Table -->
    <div class="overflow-auto rounded-xl">
      <table class="w-full border-collapse text-sm text-left text-gray-700">
        <thead class="bg-gradient-to-r from-teal-500 to-green-500 text-white text-xs md:text-sm uppercase tracking-wider">
          <tr>
            <th class="px-4 py-3 md:px-6 md:py-4">No</th>
            <th class="px-4 py-3 md:px-6 md:py-4">Nama</th>
            <th class="px-4 py-3 md:px-6 md:py-4">Umur</th>
            <th class="px-4 py-3 md:px-6 md:py-4 text-center">Jenis Kelamin</th>
            <th class="px-4 py-3 md:px-6 md:py-4">Sekolah</th>
            <th class="px-4 py-3 md:px-6 md:py-4 text-center">Skor Anxietas</th>
            <th class="px-4 py-3 md:px-6 md:py-4 text-center">Skor Depresi</th>
            <th class="px-4 py-3 md:px-6 md:py-4">Tanggal</th>
            <th class="px-4 py-3 md:px-6 md:py-4 text-center">Aksi</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-100 bg-white/60">
          <?php if ($data): $no = 1;
            foreach ($data as $row): ?>
              <tr class="hover:bg-teal-50 transition-all duration-300">
                <td class="px-4 py-3 md:px-6 md:py-4 font-semibold"><?= $no++ ?></td>
                <td class="px-4 py-3 md:px-6 md:py-4"><?= htmlspecialchars($row['nama']) ?></td>
                <td class="px-4 py-3 md:px-6 md:py-4"><?= htmlspecialchars($row['umur']) ?> th</td>
                <td class="px-4 py-3 md:px-6 md:py-4"><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
                <td class="px-4 py-3 md:px-6 md:py-4"><?= htmlspecialchars($row['sekolah']) ?></td>
                <td class="px-4 py-3 md:px-6 md:py-4 text-center text-indigo-600 font-semibold">
                  <?= htmlspecialchars($row['skor_anxietas']) ?>
                </td>
                <td class="px-4 py-3 md:px-6 md:py-4 text-center text-pink-600 font-semibold">
                  <?= htmlspecialchars($row['skor_depresi']) ?>
                </td>
                <td class="px-4 py-3 md:px-6 md:py-4"><?= date("d M Y", strtotime($row['tanggal'])) ?></td>

                <!-- Tombol Aksi (titik tiga) -->
                <td class="px-4 py-3 md:px-6 md:py-4 text-center relative">
                  <button onclick="toggleMenu(<?= $row['id_hasil'] ?>)"
                    class="text-gray-600 hover:text-teal-600 transition">
                    <i class="fa-solid fa-ellipsis-vertical text-xl"></i>
                  </button>

                  <!-- Dropdown menu -->
                  <div id="menu-<?= $row['id_hasil'] ?>"
                    class="hidden absolute right-0 mt-2 w-40 bg-white border border-gray-100 rounded-lg shadow-xl z-20">

                    <!-- Detail -->
                    <a href="detail_manage_user.php?id=<?= $row['id_hasil'] ?>"
                      class="block px-4 py-2 text-gray-700 hover:bg-teal-50 flex items-center gap-2">
                      <i class="fas fa-eye text-teal-500"></i> Detail
                    </a>

                    <!-- Edit -->
                    <a href="edit_manage_user.php?id=<?= $row['id_hasil'] ?>"
                      class="block px-4 py-2 text-gray-700 hover:bg-amber-50 flex items-center gap-2">
                      <i class="fas fa-edit text-amber-500"></i> Edit
                    </a>

                    <!-- Hapus -->
                    <button onclick="openDeleteModal('<?= $row['id_hasil'] ?>')"
                      class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-rose-50 flex items-center gap-2">
                      <i class="fas fa-trash text-rose-500"></i> Hapus
                    </button>
                  </div>

                </td>
              </tr>
            <?php endforeach;
          else: ?>
            <tr>
              <td colspan="9" class="text-center py-6 text-gray-500 italic">Belum ada data screening.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Note tentang skor -->
  <div class="mt-6 bg-amber-50 border-l-4 border-amber-400 p-4 rounded-lg shadow-sm text-sm text-amber-700">
    <strong>Catatan:</strong>
    Nilai skor menunjukkan tingkat keparahan:
    <ul class="list-disc list-inside mt-1 space-y-1">
      <li><span class="font-semibold text-amber-800">1</span> = Ringan</li>
      <li><span class="font-semibold text-amber-800">2</span> = Sedang</li>
      <li><span class="font-semibold text-amber-800">3</span> = Berat</li>
    </ul>
  </div>

  <!-- Footer -->
  <?php include "../../../layouts/footer.php"; ?>

</main>

<!-- MODAL KONFIRMASI HAPUS -->
<div id="deleteModal" class="hidden fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
  <div class="bg-white rounded-2xl shadow-2xl p-8 text-center max-w-md mx-auto animate-fadeIn">
    <i class="fas fa-exclamation-triangle text-amber-500 text-5xl mb-3"></i>
    <h3 class="text-lg font-semibold text-gray-700 mb-2">Konfirmasi Hapus</h3>
    <p class="text-gray-500 mb-5">Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
    <div class="flex justify-center space-x-3">
      <button onclick="closeDeleteModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-5 py-2 rounded-lg transition">
        <i class="fas fa-times mr-2"></i>Batal
      </button>
      <button id="confirmDeleteBtn" class="bg-rose-600 hover:bg-rose-700 text-white px-5 py-2 rounded-lg transition">
        <i class="fas fa-trash mr-2"></i>Hapus
      </button>
    </div>
  </div>
</div>

<!-- MODAL HASIL HAPUS -->
<div id="resultModal" class="hidden fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
  <div class="bg-white rounded-2xl shadow-2xl p-8 text-center max-w-md mx-auto animate-fadeIn">
    <div id="resultIcon"></div>
    <h3 id="resultTitle" class="text-lg font-semibold text-gray-700 mb-2"></h3>
    <p id="resultMessage" class="text-gray-500 mb-5"></p>
    <button onclick="closeResultModal()" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg transition">
      <i class="fas fa-times mr-2"></i>Tutup
    </button>
  </div>
</div>

<script>
  // script untuk dropdown menu
  function toggleMenu(id) {
    document.querySelectorAll('[id^="menu-"]').forEach(menu => {
      if (menu.id !== 'menu-' + id) menu.classList.add('hidden');
    });
    const menu = document.getElementById('menu-' + id);
    menu.classList.toggle('hidden');
  }

  // Tutup dropdown kalau klik di luar
  window.addEventListener('click', function(e) {
    if (!e.target.closest('td')) {
      document.querySelectorAll('[id^="menu-"]').forEach(menu => menu.classList.add('hidden'));
    }
  });

  // Script untuk modal konfirmasi hapus
  let deleteId = null;

  function openDeleteModal(id) {
    deleteId = id;
    document.getElementById('deleteModal').classList.remove('hidden');
  }

  function closeDeleteModal() {
    deleteId = null;
    document.getElementById('deleteModal').classList.add('hidden');
  }

  document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    if (!deleteId) return;

    fetch(`delete_manage_user.php?id=${deleteId}`, {
        method: 'GET',
      })
      .then(response => response.json())
      .then(data => {
        closeDeleteModal();
        showResultModal(data.success);
      })
      .catch(() => {
        closeDeleteModal();
        showResultModal(false);
      });
  });

  function showResultModal(success) {
    const modal = document.getElementById('resultModal');
    const icon = document.getElementById('resultIcon');
    const title = document.getElementById('resultTitle');
    const msg = document.getElementById('resultMessage');

    if (success) {
      icon.innerHTML = `<i class="fas fa-check-circle text-green-500 text-5xl mb-3"></i>`;
      title.textContent = "Berhasil!";
      msg.textContent = "Data berhasil dihapus.";
    } else {
      icon.innerHTML = `<i class="fas fa-times-circle text-red-500 text-5xl mb-3"></i>`;
      title.textContent = "Gagal!";
      msg.textContent = "Terjadi kesalahan saat menghapus data.";
    }

    modal.classList.remove('hidden');
  }

  function closeResultModal() {
    document.getElementById('resultModal').classList.add('hidden');
    window.location.reload(); // refresh halaman setelah tutup modal hasil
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
      if (homeBtn) homeBtn.classList.add("ml-64");
      Btn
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