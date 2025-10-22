// app.js
document.addEventListener("DOMContentLoaded", function () {
  const questions = [
    { text: "Apakah Anda sering merasa gelisah?", type: "anxietas" },
    { text: "Apakah Anda sulit tidur karena cemas?", type: "anxietas" },
    { text: "Apakah Anda sering panik tanpa alasan jelas?", type: "anxietas" },
    { text: "Apakah Anda sering merasa sedih?", type: "depresi" },
    {
      text: "Apakah Anda kehilangan minat pada hal yang disukai?",
      type: "depresi",
    },
    { text: "Apakah Anda merasa putus asa?", type: "depresi" },
  ];

  let current = 0;
  let scores = { anxietas: 0, depresi: 0 };

  const modal = document.getElementById("modal");
  const questionText = document.getElementById("questionText");
  const btnYes = document.getElementById("btnYes");
  const btnNo = document.getElementById("btnNo");

  function showQuestion() {
    if (current < questions.length) {
      questionText.textContent = questions[current].text;
    } else {
      // selesai → kirim hasil
      kirimHasil();
    }
  }

  btnYes.addEventListener("click", () => {
    scores[questions[current].type]++;
    current++;
    showQuestion();
  });

  btnNo.addEventListener("click", () => {
    current++;
    showQuestion();
  });

  function kirimHasil() {
    // Hitung kategori
    let anxietasLevel =
      scores.anxietas <= 1
        ? "Ringan"
        : scores.anxietas === 2
        ? "Sedang"
        : "Berat";
    let depresiLevel =
      scores.depresi <= 1
        ? "Ringan"
        : scores.depresi === 2
        ? "Sedang"
        : "Berat";

    // Kirim ke PHP pakai form hidden
    let form = document.createElement("form");
    form.method = "POST";
    form.action = "../../controllers/ScreeningController.php";

    form.innerHTML = `
            <input type="hidden" name="simpan_hasil" value="1">
            <input type="hidden" name="id_anak" value="${
              document.getElementById("id_anak").value
            }">
            <input type="hidden" name="anxietas" value="${scores.anxietas}">
            <input type="hidden" name="depresi" value="${scores.depresi}">
            <input type="hidden" name="saran" value="Hasil screening: Anxietas ${anxietasLevel}, Depresi ${depresiLevel}">
        `;

    document.body.appendChild(form);
    form.submit();
  }

  // mulai screening
  document.getElementById("startScreening").addEventListener("click", () => {
    modal.classList.remove("hidden");
    showQuestion();
  });

  let sidebarVisible = true;

  function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    const main = document.getElementById("main");
    const homeBtn = document.getElementById("homeBtn"); // tombol Home

    if (sidebarVisible) {
      // Sidebar ditutup
      sidebar.style.marginLeft = "-16rem";
      main.classList.remove("main-bg");
      main.classList.add("main-bg-expanded");

      // Geser tombol Home ke kiri
      homeBtn.classList.remove("ml-64");
      homeBtn.classList.add("ml-0");
    } else {
      // Sidebar dibuka
      sidebar.style.marginLeft = "0";
      main.classList.add("main-bg");
      main.classList.remove("main-bg-expanded");

      // Geser tombol Home ke kanan
      homeBtn.classList.remove("ml-0");
      homeBtn.classList.add("ml-64");
    }
    sidebarVisible = !sidebarVisible;
  }
});
