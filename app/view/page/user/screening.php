<?php include '../../layouts/header.php'; ?>
<?php include '../../layouts/navbar.php'; ?>
<?php include '../../layouts/sidebar.php'; ?>

<div class="flex justify-center items-center min-h-screen bg-gradient-to-br from-indigo-100 via-white to-pink-100 mt-16 px-8 md:px-0">
  <div id="content" class="relative bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl max-w-3xl w-full p-10 md:ml-64 border border-gray-100 transition-all duration-500 hover:shadow-indigo-200">

    <!-- Header -->
    <div class="mb-10">
      <h1 class="text-4xl font-extrabold text-gray-800 text-center leading-snug">
        Skrining <span class="text-indigo-600">Anxietas</span> & <span class="text-pink-600">Depresi</span>
      </h1>
      <p class="text-gray-500 mt-3 text-sm md:text-base">
        Jawablah pertanyaan berikut dengan jujur untuk mendapatkan hasil skrining yang akurat.
      </p>
    </div>

    <!-- Box Pertanyaan -->
    <div id="questionBox" class="transition-all duration-500">
      <p id="questionText" class="text-lg md:text-xl font-medium text-gray-700 mb-10 leading-relaxed text-justify">
        Memuat pertanyaan...
      </p>

      <div class="flex justify-center gap-6">
        <button onclick="answer('yes')"
          class="bg-gradient-to-r from-green-400 to-emerald-500 hover:from-green-500 hover:to-emerald-600 text-white font-semibold py-3 px-10 rounded-xl shadow-md transform hover:scale-105 active:scale-95 transition">
          Ya
        </button>
        <button onclick="answer('no')"
          class="bg-gradient-to-r from-rose-400 to-pink-500 hover:from-rose-500 hover:to-pink-600 text-white font-semibold py-3 px-10 rounded-xl shadow-md transform hover:scale-105 active:scale-95 transition">
          Tidak
        </button>
      </div>

      <div class="mt-8 text-sm text-gray-500 text-center tracking-wide">
        Pertanyaan ke <span id="progress" class="font-semibold text-gray-700">1</span> dari <span id="total"></span>
      </div>

      <!-- Progress Bar -->
      <div class="w-full bg-gray-200 rounded-full h-2 mt-4">
        <div id="progressBar" class="bg-indigo-500 h-2 rounded-full transition-all duration-500" style="width: 10%;"></div>
      </div>
    </div>

    <!-- Box Hasil -->
    <div id="resultBox" class="hidden mt-10 transition-all duration-500"></div>
  </div>
</div>

<script>
  const anxietasQuestions = [
    "Dalam 2 minggu terakhir, anak sering merasa khawatir atau tidak tenang, tegang, deg-degan dan gelisah terutama terhadap hal-hal negatif atau yang belum terjadi.",
    "Dalam 2 minggu terakhir, anak berpikir berlebihan dan tidak bisa mengendalikan diri, terutama terhadap hal-hal negatif atau yang belum tentu terjadi.",
    "Dalam 2 minggu terakhir, anak sulit tidur dan berkonsentrasi terutama saat memikirkan hal-hal negatif yang belum tentu terjadi."
  ];

  const depresiQuestions = [
    "Dalam 2 minggu terakhir, anak sering merasa sedih atau tertekan padahal tidak ada penyebab yang jelas.",
    "Dalam 2 minggu terakhir, anak tidak tertarik lagi dengan kegiatan atau hal-hal yang biasanya dia suka.",
    "Dalam 2 minggu terakhir, anak sering merasa lelah, sulit tidur dan sulit fokus saat belajar atau melakukan kegiatan."
  ];

  const allQuestions = [...anxietasQuestions, ...depresiQuestions];
  let currentIndex = 0;
  let anxietasScore = 0;
  let depresiScore = 0;

  const questionText = document.getElementById("questionText");
  const questionBox = document.getElementById("questionBox");
  const resultBox = document.getElementById("resultBox");
  const progress = document.getElementById("progress");
  const total = document.getElementById("total");
  const progressBar = document.getElementById("progressBar");

  total.textContent = allQuestions.length;

  function loadQuestion() {
    if (currentIndex < allQuestions.length) {
      questionText.textContent = allQuestions[currentIndex];
      progress.textContent = currentIndex + 1;

      const progressPercent = ((currentIndex + 1) / allQuestions.length) * 100;
      progressBar.style.width = `${progressPercent}%`;
    } else {
      showResult();
    }
  }

  function answer(response) {
    if (response === 'yes') {
      if (currentIndex < anxietasQuestions.length) anxietasScore++;
      else depresiScore++;
    }
    currentIndex++;
    loadQuestion();
  }

  function edukasi(score) {
    if (score === "Ringan" || score === "Berat") {
      return `Konseling awal, diagnosis keperawatan, serta tatalaksana medis dan psikologis sesuai kondisi anak.
      Pemeriksaan lanjut disarankan untuk memastikan diagnosis awal.`;
    } else {
      return `Edukasi kesehatan jiwa, penguatan faktor protektif, dan lakukan pemeriksaan berkala 1x/tahun.`;
    }
  }

  function interpretasi(score) {
    if (score === 2) return "Ringan"
    if (score === 3) return "Berat";
    return "tidak";
  }

  function showResult() {
    // Kirim data ke halaman hasil
    const statusAnx = interpretasi(anxietasScore);
    const statusDep = interpretasi(depresiScore);

    const edukasiText = (statusAnx === "tidak" && statusDep === "tidak") ?
      edukasi("tidak") :
      (statusAnx === "Berat" || statusDep === "Berat") ?
      edukasi("Berat") :
      edukasi("Ringan");

    // Redirect ke halaman hasil dengan parameter query
    const params = new URLSearchParams({
      anxietas_score: anxietasScore,
      depresi_score: depresiScore,
      status_anxietas: statusAnx,
      status_depresi: statusDep,
      saran: edukasiText
    });

    window.location.href = `preview_hasil_screening.php?${params.toString()}`;
  }

  loadQuestion();

  // Script untuk toggle sidebar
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

<?php include '../../layouts/footer.php'; ?>