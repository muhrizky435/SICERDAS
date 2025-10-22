<?php
session_start();
include "../../layouts/header.php";

?>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-r from-teal-500 to-green-500 font-sans text-gray-800 relative px-10 md:px-6">

  <!-- Card Login -->
  <div class="bg-white/95 my-10 backdrop-blur-lg border border-gray-100 rounded-xl shadow-2xl w-full max-w-4xl flex flex-col md:flex-row overflow-hidden transform hover:-translate-y-1 transition-all duration-300 animate-fadeUp">

    <!-- Kiri: Form Login -->
    <div class="w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
      <div class="text-center mb-8">
        <div class="bg-blue-100 text-blue-600 p-4 rounded-full inline-block shadow-inner mb-4">
          <i class="fa-solid fa-user-lock text-3xl"></i>
        </div>
        <h2 class="text-3xl font-bold text-gray-700">Login</h2>
        <p class="text-gray-500 text-sm mt-2">Masuk ke akun Anda</p>
      </div>

      <form action="../../../controllers/AuthController.php" method="POST" class="space-y-5">
        <div>
          <label class="block text-gray-600 mb-1 font-medium">Username</label>
          <div class="relative">
            <i class="fa-solid fa-user absolute left-3 top-4 text-gray-400"></i>
            <input type="text" name="username" placeholder="Masukkan username"
              class="w-full pl-10 pr-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-400 focus:outline-none transition duration-200" required>
          </div>
        </div>

        <div>
          <label class="block text-gray-600 mb-1 font-medium">Password</label>
          <div class="relative">
            <i class="fa-solid fa-lock absolute left-3 top-4 text-gray-400"></i>
            <input type="password" name="password" id="password" placeholder="Masukkan password"
              class="w-full pl-10 pr-10 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-400 focus:outline-none transition duration-200" required>
            <button type="button" onclick="togglePassword()" class="absolute right-3 top-3 text-gray-400 hover:text-blue-500">
              <i id="eyeIcon" class="fa-solid fa-eye"></i>
            </button>
          </div>
        </div>

        <button type="submit" name="login"
          class="w-full bg-blue-500 text-white py-3 rounded-lg shadow-md hover:bg-blue-600 hover:shadow-lg transition-all duration-300 font-semibold">
          Masuk
        </button>
      </form>

      <p class="text-sm text-gray-600 mt-6 text-center">
        Belum punya akun?
        <a href="register.php" class="text-blue-600 font-medium hover:underline">Daftar Sekarang</a>
      </p>
    </div>

    <!-- Kanan: Gambar Ilustrasi (desktop) -->
    <div class="hidden md:flex w-1/2 relative overflow-hidden">
      <img src="../../../assets/img/photo1.png"
        alt="Login Illustration"
        class="w-full h-full object-contain" />
    </div>

  </div>

  <!-- Footer -->
  <footer class="absolute bottom-0 left-0 right-0 text-center text-sm text-white/90 z-10 px-4 py-3">
    &copy; <?php echo date("Y"); ?> <span class="font-semibold">SICERDAS</span> — Sistem Deteksi Dini Depresi & Kecemasan Anak-anak
  </footer>

  <!-- Toast Notification -->
  <?php if (isset($_SESSION['toast'])): ?>
    <?php
    $toast = $_SESSION['toast'];
    $toastType = $toast['type'] ?? 'info';
    $colors = [
      'success' => 'bg-blue-500',
      'error'   => 'bg-red-500',
      'warning' => 'bg-yellow-500',
      'info'    => 'bg-green-500'
    ];
    $icons = [
      'success' => 'fa-circle-check',
      'error'   => 'fa-circle-exclamation',
      'warning' => 'fa-triangle-exclamation',
      'info'    => 'fa-circle-info'
    ];
    ?>
    <div id="toast"
      class="fixed top-6 right-6 z-50 flex items-center gap-3 px-5 py-3 rounded-lg text-white font-medium shadow-xl backdrop-blur-sm 
      <?= $colors[$toastType] ?? 'bg-gray-500'; ?> 
      animate-fadeIn text-sm sm:text-base">
      <i class="fa-solid <?= $icons[$toastType] ?? 'fa-info-circle'; ?> text-lg"></i>
      <span><?= htmlspecialchars($toast['message']); ?></span>
    </div>

    <script>
      const toast = document.getElementById('toast');
      const delay = <?= $toastType === 'warning' ? 3000 : 1000; ?>;

      setTimeout(() => {
        if (toast) toast.style.opacity = "0";
        setTimeout(() => toast?.remove(), 600);
      }, delay);

      <?php if (isset($_SESSION['redirect_after_toast'])): ?>
        // Redirect otomatis setelah toast muncul
        setTimeout(() => {
          window.location.href = "<?= $_SESSION['redirect_after_toast']; ?>";
        }, delay + 200);
      <?php endif; ?>
    </script>

    <?php
    unset($_SESSION['toast']);
    unset($_SESSION['redirect_after_toast']);
    ?>
  <?php endif; ?>


  <style>
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .animate-fadeIn {
      animation: fadeIn 0.5s ease-out;
      transition: opacity 0.6s ease;
    }
  </style>

</div>


<script>
  function togglePassword() {
    const passwordInput = document.getElementById("password");
    const eyeIcon = document.getElementById("eyeIcon");
    if (passwordInput.type === "password") {
      passwordInput.type = "text";
      eyeIcon.classList.replace("fa-eye", "fa-eye-slash");
    } else {
      passwordInput.type = "password";
      eyeIcon.classList.replace("fa-eye-slash", "fa-eye");
    }
  }
</script>