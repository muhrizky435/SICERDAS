<?php
session_start();
require_once "../../../config/koneksi.php";
include "../../layouts/header.php";
include "../../layouts/sidebar.php";
include "../../layouts/navbar.php";

class Laporan extends Koneksi
{
  public function getStatistik()
  {
    $sql = "SELECT 
              COUNT(*) AS total,
              AVG(skor_anxietas) AS rata_anx,
              AVG(skor_depresi) AS rata_dep
            FROM hasil_screening";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function getDistribusi()
  {
    $sql = "SELECT 
              SUM(CASE WHEN skor_anxietas = 1 THEN 1 ELSE 0 END) AS anx_ringan,
              SUM(CASE WHEN skor_anxietas = 2 THEN 1 ELSE 0 END) AS anx_sedang,
              SUM(CASE WHEN skor_anxietas = 3 THEN 1 ELSE 0 END) AS anx_berat,
              SUM(CASE WHEN skor_depresi = 1 THEN 1 ELSE 0 END) AS dep_ringan,
              SUM(CASE WHEN skor_depresi = 2 THEN 1 ELSE 0 END) AS dep_sedang,
              SUM(CASE WHEN skor_depresi = 3 THEN 1 ELSE 0 END) AS dep_berat
            FROM hasil_screening";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }
}

$laporan = new Laporan();
$stat = $laporan->getStatistik();
$dist = $laporan->getDistribusi();
?>

<main id="main"
  class="flex-1 flex flex-col transition-all duration-500 min-w-0 
         bg-gradient-to-br from-indigo-50 via-white to-pink-50 min-h-screen mt-16 p-4 md:p-10 md:ml-64">

  <!-- Header -->
  <div class="text-center mb-10 animate-fadeIn">
    <h1 class="text-3xl md:text-4xl font-extrabold text-green-500 mb-2 tracking-tight">Laporan Screening Pengguna</h1>
    <p class="text-gray-500 text-sm md:text-base">Analisis data hasil screening kecemasan dan depresi pengguna.</p>
  </div>

  <!-- Statistik Ringkas -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10 mx-6 md:mx-0">
    <div class="bg-white shadow-lg rounded-xl p-6 text-center border-t-4 border-green-400">
      <h2 class="text-gray-500 text-sm uppercase mb-2">Total Pengguna Screening</h2>
      <p class="text-3xl font-bold text-green-600"><?= $stat['total'] ?? 0 ?></p>
    </div>
    <div class="bg-white shadow-lg rounded-xl p-6 text-center border-t-4 border-teal-400">
      <h2 class="text-gray-500 text-sm uppercase mb-2">Rata-rata Skor Anxietas</h2>
      <p class="text-3xl font-bold text-teal-600"><?= number_format($stat['rata_anx'], 2) ?></p>
    </div>
    <div class="bg-white shadow-lg rounded-xl p-6 text-center border-t-4 border-pink-400">
      <h2 class="text-gray-500 text-sm uppercase mb-2">Rata-rata Skor Depresi</h2>
      <p class="text-3xl font-bold text-pink-600"><?= number_format($stat['rata_dep'], 2) ?></p>
    </div>
  </div>

  <!-- Grafik -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mx-6 md:mx-0">
    <!-- Grafik Anxietas -->
    <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
      <h3 class="text-lg font-semibold text-gray-700 mb-4 text-center">Grafik Skor Anxietas</h3>
      <canvas id="chartAnx"></canvas>
    </div>

    <!-- Grafik Depresi -->
    <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
      <h3 class="text-lg font-semibold text-gray-700 mb-4 text-center">Grafik Skor Depresi</h3>
      <canvas id="chartDep"></canvas>
    </div>
  </div>

  <!-- Catatan -->
  <div class="mt-10 bg-blue-50 border-l-4 border-blue-400 p-4 rounded-lg text-sm text-blue-700 shadow-sm">
    <strong>Catatan:</strong>
    Nilai skor menunjukkan tingkat keparahan:
    <ul class="list-disc list-inside mt-1 space-y-1">
      <li><span class="font-semibold">1</span> = Ringan</li>
      <li><span class="font-semibold">2</span> = Sedang</li>
      <li><span class="font-semibold">3</span> = Berat</li>
    </ul>
  </div>

  <!-- Footer -->
  <?php include "../../layouts/footer.php"; ?>
</main>





<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

  // Grafik Anxietas & Depresi
  const anxCtx = document.getElementById('chartAnx').getContext('2d');
  const depCtx = document.getElementById('chartDep').getContext('2d');

  const chartAnx = new Chart(anxCtx, {
    type: 'bar',
    data: {
      labels: ['Ringan', 'Sedang', 'Berat'],
      datasets: [{
        label: 'Jumlah Pengguna',
        data: [<?= $dist['anx_ringan'] ?>, <?= $dist['anx_sedang'] ?>, <?= $dist['anx_berat'] ?>],
        backgroundColor: ['#4ade80', '#facc15', '#f87171']
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            stepSize: 1,
            precision: 0
          },
          title: {
            display: true,
            text: 'Jumlah Pengguna'
          }
        },
        x: {
          title: {
            display: true,
            text: 'Tingkat Anxietas'
          }
        }
      }
    }
  });

  const chartDep = new Chart(depCtx, {
    type: 'polarArea',
    data: {
      labels: ['Ringan', 'Sedang', 'Berat'],
      datasets: [{
        label: 'Distribusi Depresi',
        data: [<?= $dist['dep_ringan'] ?>, <?= $dist['dep_sedang'] ?>, <?= $dist['dep_berat'] ?>],
        backgroundColor: ['#34d399', '#fde047', '#fb7185']
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            stepSize: 1,
            precision: 0
          },
          title: {
            display: true,
            text: 'Jumlah Pengguna'
          }
        },
        x: {
          title: {
            display: true,
            text: 'Tingkat Depresi'
          }
        }
      }
    }
  });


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