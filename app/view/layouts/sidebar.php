<?php
require_once "header.php";

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Fungsi menandai menu aktif
function isActive($page)
{
  return basename($_SERVER['PHP_SELF']) === $page ? 'active-menu' : '';
}

// Fungsi untuk memberi warna badge sesuai role
function getRoleBadgeClass($role)
{
  switch ($role) {
    case 'super-admin':
      return 'bg-gradient-to-r from-orange-500 to-yellow-500 text-white';
    case 'admin':
      return 'bg-gradient-to-r from-blue-500 to-cyan-500 text-white';
    default:
      return 'bg-gradient-to-r from-green-500 to-emerald-500 text-white';
  }
}
?>

<!-- Sidebar -->
<aside id="sidebar"
  class="fixed top-0 left-0 h-full w-64 p-6 flex flex-col border-r border-gray-200 
         bg-white shadow-lg rounded-r-2xl transition-all duration-500 transform z-40">

  <!-- Logo -->
  <div>
    <div class="inline-block mb-3 px-4 py-1 rounded-full font-extrabold text-white text-lg shadow-md 
                bg-gradient-to-r from-teal-500 to-green-500"
      style="max-width: fit-content;">
      SICERDAS
    </div>
    <div class="text-blue-900 font-semibold text-sm leading-tight mb-8">
      SISTEM DETEKSI DINI DEPRESI DAN KECEMASAN <br />ANAK-ANAK
    </div>
  </div>

  <!-- Admin/User Info -->
  <div class="mb-8 text-blue-900 font-semibold text-center border-b pb-4">
    <div class="flex justify-center mb-2">
      <i class="fa-solid fa-user-circle text-teal-600 text-4xl"></i>
    </div>
    <span class="block text-lg"><?= htmlspecialchars($_SESSION['nama'] ?? 'User') ?></span>
    <?php if (isset($_SESSION['role'])): ?>
      <span class="inline-block mt-2 px-3 py-1 text-xs font-bold rounded-full shadow-sm <?= getRoleBadgeClass($_SESSION['role']) ?>">
        <?= strtoupper($_SESSION['role']) ?>
      </span>
    <?php endif; ?>
  </div>

  <!-- Navigation -->
  <nav class="flex flex-col space-y-3">

    <!-- HOME -->
    <a href="<?= BASE_URL ?>user/dashboard.php" class="menu-item <?= isActive('dashboard.php') ?>">
      <i class="fas fa-home"></i>
      <span>HOME</span>
    </a>

    <!-- MENU USER -->
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'user'): ?>
      <a href="<?= BASE_URL ?>user/input_data.php" class="menu-item <?= isActive('input_data.php') ?>">
        <i class="fa-solid fa-clipboard-list"></i>
        <span>INPUT DATA</span>
      </a>

      <a href="<?= BASE_URL ?>user/info.php" class="menu-item <?= isActive('info.php') ?>">
        <i class="fa-solid fa-circle-info"></i>
        <span>INFO</span>
      </a>
    <?php endif; ?>


    <!-- MENU ADMIN & SUPER ADMIN -->
    <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin'])): ?>
      <a href="<?= BASE_URL ?>admin/laporan.php" class="menu-item <?= isActive('laporan.php') ?>">
        <i class="fa-solid fa-file-alt"></i>
        <span>LAPORAN</span>
      </a>

      <a href="<?= BASE_URL ?>admin/manage-user/manage_user.php" class="menu-item <?= isActive('manage_user.php') ?>">
        <i class="fa-solid fa-users-cog"></i>
        <span>MANAGE USER</span>
      </a>

      <a href="<?= BASE_URL ?>admin/profile.php" class="menu-item <?= isActive('profile.php') ?>">
        <i class="fa-solid fa-cog"></i>
        <span>SETTING</span>
      </a>
    <?php endif; ?>


    <!-- MENU KHUSUS SUPER ADMIN -->
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'super-admin'): ?>
      <a href="<?= BASE_URL ?>super-admin/approval-admin.php" class="menu-item <?= isActive('approval-admin.php') ?>">
        <i class="fa-solid fa-shield-halved"></i>
        <span>KELOLA SISTEM</span>
      </a>
    <?php endif; ?>


    <!-- LOGOUT -->
    <a href="javascript:void(0)" onclick="openLogoutModal()"
      class="text-red-500 hover:text-red-600 transition menu-item">
      <i class="fa-solid fa-right-from-bracket"></i>
      <span>LOGOUT</span>
    </a>

  </nav>
</aside>
