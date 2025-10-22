<footer class="bg-transparant text-center p-4 mt-auto">
  <p class="text-sm text-gray-600">
    &copy; <?= date('Y'); ?>
    <span class="font-semibold text-blue-600">SICERDAS</span> -
    Sistem Deteksi Dini Depresi & Kecemasan Anak-anak
  </p>

  <script src="app.js"></script>
</footer>

<!-- Modal Logout -->
<div id="logoutModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm 
    flex items-center justify-center z-[9999]">
  <div class="bg-white text-gray-800 rounded-xl shadow-2xl w-80 p-6 text-center animate-fadeIn">
    <i class="fa-solid fa-circle-exclamation text-red-500 text-5xl mb-3"></i>
    <h2 class="text-xl font-semibold mb-2">Konfirmasi Logout</h2>
    <p class="text-gray-600 mb-6">Apakah Anda yakin ingin keluar dari sistem?</p>
    <div class="flex justify-center gap-3">
      <button onclick="closeLogoutModal()"
        class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400 transition">
        Batal
      </button>
      <a href="/sicerdas/app/controllers/AuthController.php?logout"
        class="px-4 py-2 rounded-lg bg-red-500 text-white hover:bg-red-600 transition">
        Logout
      </a>
    </div>
  </div>
</div>

<script>
  function openLogoutModal() {
    document.getElementById('logoutModal').classList.remove('hidden');
  }

  function closeLogoutModal() {
    document.getElementById('logoutModal').classList.add('hidden');
  }
</script>

<style>
  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(-15px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .animate-fadeIn {
    animation: fadeIn 0.3s ease-out;
  }
</style>


</body>

</html>