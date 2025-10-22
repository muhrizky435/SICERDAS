<header class="fixed top-0 left-0 w-full bg-gradient-to-r from-teal-300 to-green-400 flex justify-between items-center p-4 shadow-md z-30 h-16">
  <button id="homeBtn" onclick="toggleSidebar()"
    class="flex items-center space-x-2 text-blue-900 font-semibold hover:text-blue-700 transition ml-64">
    <i class="fas fa-bars text-xl"></i>
    <span>Home</span>
  </button>

  <div class="flex items-center space-x-2 text-red-500 cursor-pointer font-medium hover:text-red-600 transition"
    onclick="openLogoutModal()">
    <i class="fas fa-sign-out-alt text-lg font-semibold"></i>
    <span>Log Out</span>
  </div>

</header>