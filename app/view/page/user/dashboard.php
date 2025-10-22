<?php
session_start();
?>

<?php include "../../layouts/header.php"; ?>
<div class="flex flex-col min-h-screen main-bg text-white">
  <div class="flex flex-1 overflow-hidden flex-wrap md:flex-nowrap">
    <!-- Sidebar -->
    <?php include "../../layouts/sidebar.php"; ?>

    <!-- Main Section -->
    <main id="main" class="flex-1 flex flex-col transition-all duration-500 min-w-0">

      <!-- Navbar -->
      <?php include "../../layouts/navbar.php"; ?>

      <!-- Konten -->
      <section
        class="flex-grow flex flex-col items-center justify-center px-6 py-8 text-center transition-all duration-500">
        <h1 id="heading"
          class="font-bold text-4xl sm:text-3xl md:text-4xl lg:text-5xl leading-snug max-w-2xl drop-shadow-lg">
          "Portal Edukasi Mental Sehat Untuk Anak Sekolah"
          <span class="text-yellow-300 block mt-3 text-xl sm:text-xl md:text-2xl">
            "Kenali Sejak Dini, Lindungi Sepenuh Hati"
          </span>
        </h1>
      </section>

      <!-- Script Sidebar -->
      <script>
        let sidebarVisible = true;

        function toggleSidebar() {
          const sidebar = document.getElementById('sidebar');
          const main = document.getElementById('main');
          const homeBtn = document.getElementById('homeBtn');
          const heading = document.getElementById('heading');

          if (sidebarVisible) {
            // Tutup sidebar
            sidebar.style.marginLeft = '-16rem';
            main.classList.add('md:ml-0');
            if (homeBtn) homeBtn.classList.remove('ml-64');
            if (heading) heading.classList.remove('md:ml-64');
          } else {
            // Buka sidebar
            sidebar.style.marginLeft = '0';
            main.classList.remove('md:ml-0');
            if (homeBtn) homeBtn.classList.add('ml-64');
            if (heading) heading.classList.add('md:ml-64');
          }

          sidebarVisible = !sidebarVisible;
        }

        function handleResponsiveSidebar() {
          const sidebar = document.getElementById('sidebar');
          const homeBtn = document.getElementById('homeBtn');
          const heading = document.getElementById('heading');

          if (window.innerWidth < 768) {
            // Mobile mode
            sidebar.style.marginLeft = '-16rem';
            if (homeBtn) homeBtn.classList.remove('ml-64');
            if (heading) heading.classList.remove('md:ml-64');
            heading.classList.add('mx-auto', 'px-4');
            sidebarVisible = false;
          } else {
            // Desktop mode
            sidebar.style.marginLeft = '0';
            if (homeBtn) homeBtn.classList.add('ml-64');
            heading.classList.remove('mx-auto', 'px-4');
            heading.classList.add('md:ml-64');
            sidebarVisible = true;
          }
        }

        window.addEventListener('load', handleResponsiveSidebar);
        window.addEventListener('resize', handleResponsiveSidebar);
      </script>

      <!-- Footer -->
      <?php include "../../layouts/footer.php"; ?>
    </main>
  </div>
</div>
