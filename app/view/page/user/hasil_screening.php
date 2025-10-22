<?php
session_start();
include "../../layouts/header.php";
include "../../layouts/navbar.php";
include "../../layouts/sidebar.php";
require_once "../../../config/koneksi.php";

$id_user = $_SESSION['id_user'] ?? null;
$userData = null;

if ($id_user) {
  $db = new Koneksi();
  $conn = $db->getKoneksi();

  $stmt = $conn->prepare("SELECT nama, umur, jenis_kelamin, sekolah, kelas, alamat, no_hp 
                          FROM data_user WHERE id_user = :id_user ORDER BY created_at DESC LIMIT 1");
  $stmt->bindParam(":id_user", $id_user);
  $stmt->execute();
  $userData = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $_SESSION['hasil_screening'] = [
    'anxietas_score' => $_POST['anxietas_score'] ?? null,
    'depresi_score'  => $_POST['depresi_score'] ?? null,
    'status_anxietas' => $_POST['status_anxietas'] ?? "-",
    'status_depresi' => $_POST['status_depresi'] ?? "-",
    'saran'        => $_POST['saran'] ?? "-"
  ];
}
$hasil = $_SESSION['hasil_screening'] ?? null;
?>

<div class="min-h-screen">

  <!-- Konten utama -->
  <main id="content" class="flex-1 min-h-screen bg-gradient-to-br from-indigo-100 via-white to-pink-100 px-4 md:px-10 py-10 pt-24 transition-all duration-500">

    <!-- Judul -->
    <div class="flex items-center gap-3 mb-8">
      <div class="p-3 bg-gradient-to-r from-blue-500 to-indigo-500 text-white rounded-xl shadow-md">
        <i class="fas fa-poll text-2xl"></i>
      </div>
      <div>
        <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">Hasil Screening</h1>
        <p class="text-gray-500 text-sm">Analisis hasil skrining mental emosional anak</p>
      </div>
    </div>

    <!-- Biodata -->
    <?php if ($userData): ?>
      <div class="w-full max-w-4xl mx-auto bg-white/95 backdrop-blur-md rounded-2xl shadow-lg border border-gray-200 p-6 md:p-8 mb-10 transition hover:shadow-indigo-200 z-10 relative">
        <h2 class="text-2xl font-semibold text-blue-700 mb-5 flex items-center gap-3">
          <span class="bg-gradient-to-r from-blue-400 to-indigo-600 p-2.5 rounded-full shadow-md text-white">
            <i class="fas fa-id-card"></i></i>
          </span>
          <span>Biodata Anak</span>
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-gray-700 leading-relaxed">
          <div><span class="font-semibold text-gray-800">Nama:</span> <?= $userData['nama'] ?></div>
          <div><span class="font-semibold text-gray-800">Umur:</span> <?= $userData['umur'] ?> tahun</div>
          <div><span class="font-semibold text-gray-800">Jenis Kelamin:</span> <?= $userData['jenis_kelamin'] ?></div>
          <div><span class="font-semibold text-gray-800">Sekolah:</span> <?= $userData['sekolah'] ?></div>
          <div><span class="font-semibold text-gray-800">Kelas:</span> <?= $userData['kelas'] ?></div>
          <div><span class="font-semibold text-gray-800">No. HP:</span> <?= $userData['no_hp'] ?></div>
          <div class="md:col-span-2"><span class="font-semibold text-gray-800">Alamat:</span> <?= $userData['alamat'] ?></div>
        </div>
      </div>
    <?php endif; ?>

    <!-- Hasil Screening -->
    <?php if ($hasil): ?>
      <div class="w-full max-w-4xl mx-auto bg-white/95 backdrop-blur-md rounded-2xl shadow-lg border border-gray-200 p-6 md:p-8 mb-10 transition hover:shadow-pink-200 z-10 relative">
        <h2 class="text-3xl font-extrabold mb-8 flex items-center justify-start gap-3 text-transparent bg-clip-text bg-gradient-to-r from-emerald-500 to-teal-600 drop-shadow-md">
          <i class="fa-solid fa-heart-pulse text-emerald-500 bg-white/70 p-3 rounded-full shadow-md border border-emerald-100"></i>
          Hasil Screening
        </h2>

        <div class="overflow-x-auto">
          <table class="w-full border-collapse rounded-xl overflow-hidden text-gray-700 shadow-sm">
            <thead class="bg-gradient-to-r from-indigo-500 to-blue-500 text-white">
              <tr>
                <th class="py-3 px-5 text-left font-semibold">Parameter</th>
                <th class="py-3 px-5 text-left font-semibold">Skor</th>
                <th class="py-3 px-5 text-left font-semibold">Interpretasi</th>
              </tr>
            </thead>
            <tbody>
              <tr class="border-b hover:bg-indigo-50 transition">
                <td class="py-3 px-5">Anxietas</td>
                <td class="py-3 px-5"><?= $hasil['anxietas_score'] ?>/3</td>
                <td class="py-3 px-5 font-semibold text-indigo-600"><?= ucfirst($hasil['status_anxietas']) ?></td>
              </tr>
              <tr class="border-b hover:bg-pink-50 transition">
                <td class="py-3 px-5">Depresi</td>
                <td class="py-3 px-5"><?= $hasil['depresi_score'] ?>/3</td>
                <td class="py-3 px-5 font-semibold text-pink-600"><?= ucfirst($hasil['status_depresi']) ?></td>
              </tr>
              <tr>
                <td colspan="3" class="py-4 px-5 bg-gray-50">
                  <p><span class="font-semibold text-gray-800">Saran:</span> <?= $hasil['saran'] ?></p>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <?php
        // Tentukan video berdasarkan hasil screening
        $anxietas = strtolower($hasil['status_anxietas'] ?? '-');
        $depresi  = strtolower($hasil['status_depresi'] ?? '-');

        $videoUrl = "";
        $videoTitle = "";
        $videoDesc = "";
        ?>

        <!-- 🔹 Video Edukasi Dinamis -->
        <div class="w-full max-w-5xl mx-auto mt-12 bg-gradient-to-br from-blue-50 via-white to-indigo-50 p-6 md:p-8 rounded-2xl shadow-md border border-indigo-100 hover:shadow-lg transition-all duration-300 text-center z-0 relative">
          <h3 class="text-3xl font-bold text-indigo-700 mb-4 flex items-center justify-center gap-3">
            <i class="fas fa-video text-indigo-500"></i>
            Video Edukasi
          </h3>
          <p>Berdasarkan dari hasil Screening</p>
          <p class="text-gray-600 mb-8 text-lg leading-relaxed">
            <?= htmlspecialchars($videoDesc) ?>
          </p>

          <!-- Grid Video Cards -->
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="videoContainer"></div>

          <div class="mt-8 flex justify-center">
            <a href="https://www.youtube.com/results?search_query=kesehatan+mental+anak+dan+remaja" target="_blank"
              class="bg-gradient-to-r from-indigo-500 to-blue-600 text-white px-5 py-3 rounded-xl font-semibold shadow-md hover:shadow-lg transition transform hover:scale-105 flex items-center gap-2">
              <i class="fas fa-list"></i> Lihat Video Lainnya
            </a>
          </div>
        </div>

        <!-- Tombol aksi -->
        <div class="mt-8 flex flex-wrap gap-4 justify-center">
          <!-- Tombol aksi -->
          <div class="mt-8 flex flex-wrap gap-4">
            <form id="formSimpan" method="POST">
              <input type="hidden" name="simpan_hasil" value="1">
              <input type="hidden" name="anxietas_score" value="<?= $hasil['anxietas_score'] ?>">
              <input type="hidden" name="depresi_score" value="<?= $hasil['depresi_score'] ?>">
              <input type="hidden" name="saran" value="<?= $hasil['saran'] ?>">

              <button type="submit" id="btnSimpan"
                class="bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white font-semibold px-5 py-3 rounded-xl shadow-md flex items-center gap-2 transition transform hover:scale-105 active:scale-95">
                <i class="fas fa-save"></i> Simpan Hasil
              </button>
            </form>

            <form action="../../../controllers/CetakController.php" method="POST" target="_blank">
              <input type="hidden" name="cetak_pdf" value="1">
              <input type="hidden" name="anxietas_score" value="<?= $hasil['anxietas_score'] ?>">
              <input type="hidden" name="depresi_score" value="<?= $hasil['depresi_score'] ?>">
              <input type="hidden" name="status_anxietas" value="<?= $hasil['status_anxietas'] ?>">
              <input type="hidden" name="status_depresi" value="<?= $hasil['status_depresi'] ?>">
              <input type="hidden" name="saran" value="<?= $hasil['saran'] ?>">
              <input type="hidden" name="nama" value="<?= $userData['nama'] ?>">
              <input type="hidden" name="umur" value="<?= $userData['umur'] ?>">
              <input type="hidden" name="jenis_kelamin" value="<?= $userData['jenis_kelamin'] ?>">
              <input type="hidden" name="sekolah" value="<?= $userData['sekolah'] ?>">
              <input type="hidden" name="kelas" value="<?= $userData['kelas'] ?>">
              <input type="hidden" name="no_hp" value="<?= $userData['no_hp'] ?>">
              <input type="hidden" name="alamat" value="<?= $userData['alamat'] ?>">

              <button type="submit"
                class="bg-gradient-to-r from-rose-500 to-red-600 hover:from-rose-600 hover:to-red-700 
             text-white font-semibold px-6 py-3 rounded-xl shadow-md flex items-center gap-2 
             transition transform hover:scale-105 active:scale-95">
                <i class="fas fa-file-pdf"></i> Cetak PDF
              </button>
            </form>
          </div>
        </div>
      <?php endif; ?>
  </main>

  <!-- Loading Overlay -->
  <div id="loadingOverlay"
    class="hidden fixed inset-0 bg-white/80 backdrop-blur-sm flex flex-col justify-center items-center z-50 transition-opacity duration-300">
    <div class="w-16 h-16 border-4 border-t-transparent border-indigo-500 rounded-full animate-spin"></div>
    <p class="mt-6 text-gray-700 font-semibold text-lg flex items-center gap-2 animate-pulse">
      <i class="fa-solid fa-spinner fa-spin text-indigo-500"></i>
      Memproses data...
    </p>
  </div>

  <!-- Modal Berhasil Simpan -->
  <div id="successModal"
    class="hidden fixed inset-0 flex items-center justify-center bg-black/50 backdrop-blur-sm z-50 transition-opacity duration-300">
    <div
      class="bg-white rounded-2xl shadow-xl p-8 max-w-3xl w-full text-center transform scale-95 transition-all duration-300">
      <div class="flex justify-center mb-4">
        <div class="bg-green-100 text-green-600 p-4 rounded-full shadow-inner">
          <i class="fa-solid fa-check text-3xl"></i>
        </div>
      </div>
      <h2 class="text-xl font-bold text-gray-800 mb-2">Berhasil Disimpan!</h2>
      <p class="text-gray-600 mb-6">Data hasil screening telah tersimpan dengan aman.</p>
      <button onclick="closeModal()"
        class="bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white px-5 py-2.5 rounded-lg font-medium shadow-md transition transform hover:scale-105 active:scale-95">
        <i class="fa-solid fa-check"></i> Tutup
      </button>
    </div>
  </div>


  <!-- Footer tetap di dalam gradasi -->
  <footer class="mt-auto">
    <?php include "../../layouts/footer.php"; ?>
  </footer>
</div>


<script>
  // Fungsi loading overlay saat simpan hasil
  document.getElementById("formSimpan").addEventListener("submit", async function(e) {
    e.preventDefault(); // Cegah reload

    const overlay = document.getElementById("loadingOverlay");
    const btn = document.getElementById("btnSimpan");
    overlay.classList.remove("hidden");
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';

    const formData = new FormData(this);

    try {
      const response = await fetch("../../../controllers/ScreeningController.php", {
        method: "POST",
        body: formData
      });

      const text = await response.text();

      overlay.classList.add("hidden");
      btn.disabled = false;
      btn.innerHTML = '<i class="fas fa-save"></i> Simpan Hasil';

      if (response.ok && text.includes("success")) {
        showSuccessModal();
      } else {
        alert("❌ Gagal menyimpan data: " + text);
      }
    } catch (err) {
      overlay.classList.add("hidden");
      btn.disabled = false;
      btn.innerHTML = '<i class="fas fa-save"></i> Simpan Hasil';
      alert("Terjadi kesalahan koneksi: " + err);
    }
  });

  function showSuccessModal() {
    document.getElementById("successModal").classList.remove("hidden");
  }

  function closeModal() {
    document.getElementById("successModal").classList.add("hidden");
  }


  // Tampilkan modal sukses
  function showSuccessModal() {
    const modal = document.getElementById("successModal");
    modal.classList.remove("hidden");
    modal.querySelector("div").classList.add("scale-100");
  }

  // Tutup modal sukses
  function closeModal() {
    const modal = document.getElementById("successModal");
    modal.classList.add("hidden");
  }

  // toggle Sidebar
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

  // script video edukasi dinamis
  // Jalankan saat pertama kali halaman dimuat
  window.addEventListener("load", handleResponsiveSidebar);

  // Jalankan setiap kali ukuran layar berubah
  window.addEventListener("resize", handleResponsiveSidebar);

  // Ambil hasil screening dari PHP
  const statusAnx = "<?= strtolower($hasil['status_anxietas'] ?? '-') ?>";
  const statusDep = "<?= strtolower($hasil['status_depresi'] ?? '-') ?>";

  // Kumpulan video berdasarkan kondisi
  const videoData = {
    ringan: [{
        id: "5SULCVCshmg",
        title: "Tips Menenangkan Anak yang Cemas"
      },
      {
        id: "uiKtq1Q3Cwg",
        title: "Mengenali Depresi Anak sejak Dini"
      },
      {
        id: "A3uIr2F2Ono",
        title: "Komunikasi Positif dengan Anak"
      }
    ],
    berat: [{
        id: "CexDxOtHvnY",
        title: "Menangani Anak dengan Depresi & Kecemasan"
      },
      {
        id: "IuMN9v2DzEI",
        title: "Konseling dan Dukungan Psikologis Anak"
      },
      {
        id: "ZwtEBbTSG-c",
        title: "Pemulihan Mental Anak dengan Depresi Berat"
      }
    ],
    normal: [{
        id: "5Y76XIgwVyI",
        title: "Edukasi Kesehatan Mental Anak"
      },
      {
        id: "Qndvyv2moyA",
        title: "Menjaga Keseimbangan Emosi Anak"
      },
      {
        id: "_50igeHW7vw",
        title: "Membangun Kepercayaan Diri Anak"
      }
    ]
  };

  // Tentukan kategori video
  let kategori = "normal";
  if (statusAnx === "berat" || statusDep === "berat") kategori = "berat";
  else if (statusAnx === "ringan" || statusDep === "ringan") kategori = "ringan";

  // Tampilkan video dalam grid
  const container = document.getElementById("videoContainer");
  container.innerHTML = videoData[kategori]
    .map(
      (v) => `
              <div class="bg-white rounded-xl shadow-lg p-4 flex flex-col h-full hover:shadow-2xl transition duration-300">
                <img 
                  src="https://img.youtube.com/vi/${v.id}/hqdefault.jpg" 
                  alt="${v.title}" 
                  class="rounded-lg mb-3 w-full object-cover"
                  onerror="this.onerror=null; this.src='https://via.placeholder.com/480x270?text=Video+Tidak+Tersedia';"
                >
                <h3 class="text-gray-800 font-semibold text-lg text-center mb-3">${v.title}</h3>

                <!-- Tombol ditempatkan selalu di bawah -->
                <a href="https://www.youtube.com/watch?v=${v.id}" target="_blank"
                  class="mt-auto bg-gradient-to-r from-rose-400 to-red-500 hover:from-rose-600 hover:to-red-700 
                        text-white font-semibold px-6 py-3 rounded-xl shadow-md flex items-center justify-center gap-2 
                        transition transform hover:scale-105 active:scale-95">
                  <i class="fa-brands fa-youtube text-lg"></i>
                  <span>Tonton Video</span>
                </a>
              </div>`
    )
    .join("");
</script>