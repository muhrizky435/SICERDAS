<?php
session_start();
require_once "../../../controllers/UserController.php";
include "../../layouts/header.php";
include "../../layouts/sidebar.php";
include "../../layouts/navbar.php";

if (!isset($_SESSION['id_user'])) {
    echo "<div class='text-center text-red-500 mt-10'>Silakan login terlebih dahulu.</div>";
    exit;
}

$userCtrl = new UserController();
$user = $userCtrl->getUserById($_SESSION['id_user']);

// Proses update profil
if (isset($_POST['update_profile'])) {
    $data = [
        'id_user' => $_SESSION['id_user'],
        'username' => $_POST['username'],
        'role' => $_POST['role']
    ];

    if ($userCtrl->updateProfile($data)) {
        $user = $userCtrl->getUserById($_SESSION['id_user']);
        $modalMessage = "Profil berhasil diperbarui!";
        $modalType = "success";
    } else {
        $modalMessage = "Gagal memperbarui profil.";
        $modalType = "error";
    }
}

// Proses ubah password
if (isset($_POST['update_password'])) {
    $result = $userCtrl->updatePassword(
        $_SESSION['id_user'],
        $_POST['old_password'],
        $_POST['new_password']
    );
    $modalMessage = $result['message'];
    $modalType = $result['success'] ? "success" : "error";
}
?>

<main id="main" class="flex-1 bg-gradient-to-br from-indigo-100 via-white to-green-50 min-h-screen mt-16 p-4 md:p-10 md:ml-64">
    <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-2xl p-8 transition duration-300 hover:shadow-2xl">
        <!-- Header -->
        <div class="text-center mb-6">
            <div class="w-20 h-20 mx-auto bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-user text-green-500 text-4xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-700 mt-4">Profil Saya</h2>
            <p class="text-sm text-gray-500">Kelola informasi akun Anda</p>
        </div>

        <!-- Form Data User -->
        <form method="POST" id="profileForm" class="space-y-4">
            <div>
                <label class="block text-sm text-gray-500 font-semibold mb-1">Username</label>
                <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" readonly
                    class="editable-input w-full border border-gray-200 bg-gray-50 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-green-400 focus:outline-none transition">
            </div>

            <div>
                <label class="block text-sm text-gray-500 font-semibold mb-1">Role</label>
                <input type="text" name="role" value="<?= htmlspecialchars(ucfirst($user['role'])) ?>" readonly
                    class="editable-input w-full border border-gray-200 bg-gray-50 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-green-400 focus:outline-none transition">
            </div>

            <div class="relative">
                <label class="block text-sm text-gray-500 font-semibold mb-1">Password</label>
                <input type="password" value="••••••••" readonly
                    class="w-full border border-gray-200 bg-gray-50 rounded-lg px-3 py-2 text-gray-700 cursor-not-allowed pr-10">
                <button type="button" id="togglePassword"
                    class="absolute right-3 top-8 text-gray-500 hover:text-gray-700">
                </button>
            </div>


            <div class="flex justify-end gap-3 mt-4">
                <button type="button" id="editBtn"
                    class="bg-gradient-to-r from-blue-400 to-blue-600 hover:scale-105 text-white px-5 py-2 rounded-lg font-medium transition">
                    <i class="fas fa-edit mr-2"></i>Edit Profil
                </button>
                <button type="submit" name="update_profile" id="saveBtn"
                    class="bg-gradient-to-r from-teal-500 to-green-500 hover:scale-105 text-white px-5 py-2 rounded-lg font-medium transition hidden">
                    <i class="fas fa-save mr-2"></i>Simpan Perubahan
                </button>
            </div>
        </form>

        <!-- Form Ubah Password -->
        <div class="flex items-center justify-start mb-6">
            <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2">
                <i class="fas fa-lock text-green-500 text-xl"></i>
                <span>Ubah Password</span>
            </h3>
        </div>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Password Lama</label>
                <input type="password" name="old_password" placeholder="Masukkan password lama" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Password Baru</label>
                <input type="password" name="new_password" placeholder="Minimal 6 karakter" required minlength="6"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
            </div>

            <div class="flex justify-end">
                <button type="submit" name="update_password"
                    class="bg-gradient-to-r from-teal-500 to-green-500 hover:scale-105 text-white px-6 py-2 rounded-lg font-medium transition transform hover:scale-105">
                    <i class="fas fa-key mr-2"></i>Perbarui Password
                </button>
            </div>
        </form>
    </div>
    <?php include "../../layouts/footer.php"; ?>
</main>

<!-- Modal Success/Error -->
<?php if (isset($modalMessage)): ?>
    <div id="resultModal"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-6 max-w-md w-full text-center shadow-lg">
            <i
                class="fas <?= $modalType === 'success' ? 'fa-check-circle text-green-500' : 'fa-times-circle text-red-500' ?> text-4xl mb-3"></i>
            <p class="text-gray-700 text-lg font-medium mb-4"><?= htmlspecialchars($modalMessage) ?></p>
            <button onclick="closeModal()"
                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-medium transition">Tutup</button>
        </div>
    </div>
<?php endif; ?>

<script>
    // mode edit profile
    const editBtn = document.getElementById('editBtn');
    const saveBtn = document.getElementById('saveBtn');
    const inputs = document.querySelectorAll('.editable-input');

    editBtn.addEventListener('click', () => {
        inputs.forEach(input => {
            input.removeAttribute('readonly');
            input.classList.remove('bg-gray-50', 'border-gray-200');
            input.classList.add('bg-green-100', 'border-green-500');
        });
        editBtn.classList.add('hidden');
        saveBtn.classList.remove('hidden');
    });

    function closeModal() {
        document.getElementById('resultModal').remove();
    }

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
            Btn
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