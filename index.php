<?php include "app/view/layouts/header.php"; ?>

<div class="min-h-screen flex flex-col items-center justify-center bg-gradient-to-r from-teal-500 to-green-500 text-white relative overflow-hidden">

  <!-- Background Glow -->
  <div class="absolute inset-0 bg-gradient-to-br from-white/10 to-transparent blur-3xl"></div>

  <!-- Header -->
  <div class="text-center mb-8 mt-4 animate-fadeIn">
    <h1 class="text-5xl font-extrabold mb-4 drop-shadow-lg tracking-wide">SICERDAS</h1>
    <p class="text-lg font-semibold max-w-2xl mx-auto leading-relaxed text-gray-100">
      Sistem Cegah Risiko Depresi dan Anxietas Seawal Mungkin
    </p>
  </div>

  <!-- Card -->
  <div class="bg-white text-gray-800 p-10 rounded-xl shadow-2xl max-w-6xl text-center transform hover:scale-105 transition duration-300 ease-out animate-fadeUp">
    <div class="mb-6">
      <i class="fa-solid fa-hospital-user text-blue-500 text-5xl mb-4"></i>
      <h2 class="text-2xl font-bold">Selamat Datang</h2>
    </div>

    <p class="mb-6 text-gray-600">Silakan pilih untuk masuk atau daftar akun baru</p>

    <div class="flex flex-col space-y-4">
      <a href="app/view/page/auth/login.php"
        class="flex items-center justify-center gap-2 w-full bg-blue-500 text-white py-3 rounded-lg shadow-md hover:bg-blue-600 hover:shadow-lg transition">
        <i class="fa-solid fa-right-to-bracket"></i>
        <span>Login</span>
      </a>

      <a href="app/view/page/auth/register.php"
        class="flex items-center justify-center gap-2 w-full bg-gradient-to-r from-teal-500 to-green-500 text-white py-3 rounded-lg shadow-md hover:opacity-90 hover:shadow-lg transition">
        <i class="fa-solid fa-user-plus"></i>
        <span>Daftar</span>
      </a>
    </div>
  </div>

  <!-- Footer -->
  <div class="mt-8 text-sm text-gray-200 animate-fadeIn delay-200">
    &copy; <?php echo date("Y"); ?> <span class="font-semibold">SICERDAS</span> — All rights reserved
  </div>

</div>
