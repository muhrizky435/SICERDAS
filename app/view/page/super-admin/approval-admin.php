<?php
session_start();
require_once "../../../controllers/UserController.php";
include "../../layouts/header.php";
include "../../layouts/sidebar.php";
include "../../layouts/navbar.php";

if ($_SESSION['role'] !== 'super-admin') {
    echo "<div class='text-center text-red-500 mt-10 font-semibold text-lg'>🚫 Akses ditolak. Hanya super-admin yang bisa melihat halaman ini.</div>";
    exit;
}

$userCtrl = new UserController();
$pendingAdmins = $userCtrl->getPendingAdmins();

if (isset($_POST['approve'])) {
    $message = $userCtrl->approveAdmin($_POST['id_user'])
        ? "Admin berhasil disetujui!"
        : "Gagal menyetujui admin!";
}
if (isset($_POST['reject'])) {
    $message = $userCtrl->rejectAdmin($_POST['id_user'])
        ? "Admin ditolak & dihapus!"
        : "Gagal menolak admin!";
}
?>

<main id="main" class="flex-1 bg-gradient-to-br from-indigo-50 via-white to-green-50 min-h-screen mt-16 p-4 md:p-10 md:ml-64 transition-all duration-300">
    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-xl p-8">

        <!-- Header -->
        <div class="flex items-center justify-center md:justify-start gap-3 mb-6">
            <i class="fas fa-user-shield text-green-500 text-3xl"></i>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-700 tracking-tight">Persetujuan Admin</h2>
        </div>

        <!-- Notifikasi -->
        <?php if (isset($message)): ?>
            <div id="notif" class="bg-green-100 border border-green-300 text-green-700 font-medium px-4 py-3 rounded-lg mb-5 text-center animate-fadeIn">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <!-- Jika tidak ada admin -->
        <?php if (count($pendingAdmins) === 0): ?>
            <div class="text-center py-8 text-gray-500 italic">
                <i class="fas fa-user-clock text-4xl mb-2 text-gray-400"></i><br>
                Tidak ada permintaan admin baru.
            </div>
        <?php else: ?>

            <!-- Tabel Admin -->
            <div class="overflow-x-auto rounded-lg border border-gray-200">
                <table class="w-full text-sm text-left text-gray-600">
                    <thead class="bg-green-100 text-gray-700 font-semibold uppercase">
                        <tr>
                            <th class="py-3 px-4">#</th>
                            <th class="py-3 px-4">Username</th>
                            <th class="py-3 px-4">Role</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white" id="adminTable">
                        <?php foreach ($pendingAdmins as $i => $admin): ?>
                            <tr id="row-<?= $admin['id_user'] ?>" class="hover:bg-green-50 transition duration-200">
                                <td class="py-3 px-4 font-medium"><?= $i + 1 ?></td>
                                <td class="py-3 px-4"><?= htmlspecialchars($admin['username']) ?></td>
                                <td class="py-3 px-4 capitalize"><?= htmlspecialchars($admin['role']) ?></td>
                                <td class="py-3 px-4 text-center space-x-2">
                                    <button
                                        onclick="handleAdminAction(<?= $admin['id_user'] ?>, 'approve')"
                                        class="bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-lg text-sm shadow-sm transition transform hover:scale-105">
                                        <i class="fas fa-check mr-1"></i> Setujui
                                    </button>

                                    <button
                                        onclick="handleAdminAction(<?= $admin['id_user'] ?>, 'reject')"
                                        class="bg-rose-500 hover:bg-rose-600 text-white px-3 py-1.5 rounded-lg text-sm shadow-sm transition transform hover:scale-105">
                                        <i class="fas fa-times mr-1"></i> Tolak
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <script>
        async function handleAdminAction(id_user, action) {
            const confirmMsg = action === 'approve' ?
                'Setujui admin ini?' :
                'Tolak dan hapus admin ini?';

            if (!confirm(confirmMsg)) return;

            try {
                const response = await fetch('../../../controllers/UserController.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams({
                        ajax_action: action,
                        id_user: id_user
                    })
                });

                const result = await response.json();

                // Tampilkan notifikasi
                const notif = document.createElement('div');
                notif.className = `fixed top-6 right-6 z-50 px-5 py-3 rounded-lg text-white font-medium shadow-lg 
                ${result.success ? 'bg-green-500' : 'bg-red-500'}`;
                notif.innerHTML = `<i class="fa-solid ${result.success ? 'fa-check-circle' : 'fa-circle-exclamation'} mr-2"></i>${result.message}`;
                document.body.appendChild(notif);

                setTimeout(() => {
                    notif.style.opacity = "0";
                    setTimeout(() => notif.remove(), 600);
                }, 2000);

                // Jika sukses, hilangkan baris di tabel tanpa reload
                if (result.success) {
                    const row = document.getElementById('row-' + id_user);
                    if (row) {
                        row.style.transition = "opacity 0.5s ease";
                        row.style.opacity = "0";
                        setTimeout(() => row.remove(), 500);
                    }
                }

            } catch (error) {
                console.error('Error:', error);
            }
        }
    </script>
</main>

<!-- Animasi Fade In & Fade Out -->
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
    }
</style>

<script>
    // Hilangkan notifikasi otomatis setelah 3 detik
    setTimeout(() => {
        const notif = document.getElementById('notif');
        if (notif) notif.style.transition = "opacity 0.5s", notif.style.opacity = "0";
        setTimeout(() => notif?.remove(), 500);
    }, 3000);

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

<?php include "../../layouts/footer.php"; ?>