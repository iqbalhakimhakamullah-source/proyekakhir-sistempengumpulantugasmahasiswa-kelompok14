<?php
include 'includes/db.php';
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
$user = $_SESSION['user'];
$role = $user['role'] ?? '';

if ($role !== 'admin') {
    die("Akses ditolak. Halaman ini hanya untuk admin.");
}

if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    if ($id_hapus != $user['id']) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id_hapus);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: kelola_user.php");
    exit();
}

$query = $conn->prepare("SELECT id, nama, email, role, created_at FROM users ORDER BY role ASC, nama ASC");
$query->execute();
$users = $query->get_result();

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="max-w-5xl mx-auto p-6 md:p-10">
    <div class="flex justify-between items-center border-b border-gray-800 pb-5 mb-8">
        <div>
            <h2 class="text-3xl font-extrabold text-white tracking-wide">Kelola Pengguna</h2>
            <p class="text-gray-400 text-sm mt-1">Daftar semua akun yang terdaftar di MY TASK</p>
        </div>
        <a href="index.php" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg text-white">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    <div class="bg-surface border border-gray-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-darkbg border-b border-gray-800">
                    <tr>
                        <th class="px-6 py-4 text-gray-400 text-xs uppercase">No</th>
                        <th class="px-6 py-4 text-gray-400 text-xs uppercase">Nama</th>
                        <th class="px-6 py-4 text-gray-400 text-xs uppercase">Email</th>
                        <th class="px-6 py-4 text-gray-400 text-xs uppercase">Role</th>
                        <th class="px-6 py-4 text-gray-400 text-xs uppercase">Terdaftar Sejak</th>
                        <th class="px-6 py-4 text-gray-400 text-xs uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    <?php if ($users->num_rows > 0): ?>
                        <?php $no = 1; while($row = $users->fetch_assoc()): ?>
                            <?php
                            $role_color = '';
                            if ($row['role'] == 'admin') $role_color = 'text-red-400 bg-red-500/10';
                            elseif ($row['role'] == 'dosen') $role_color = 'text-purple-400 bg-purple-500/10';
                            else $role_color = 'text-blue-400 bg-blue-500/10';
                            ?>
                            <tr class="hover:bg-gray-800/30 transition">
                                <td class="px-6 py-4 text-gray-300"><?= $no++ ?></td>
                                <td class="px-6 py-4 text-white"><?= htmlspecialchars($row['nama']) ?></td>
                                <td class="px-6 py-4 text-gray-400 text-sm"><?= htmlspecialchars($row['email']) ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-bold <?= $role_color ?>"><?= htmlspecialchars($row['role']) ?></span>
                                </td>
                                <td class="px-6 py-4 text-gray-400 text-sm"><?= date('d M Y, H:i', strtotime($row['created_at'])) ?></td>
                                <td class="px-6 py-4">
                                    <?php if ($row['id'] != $user['id']): ?>
                                        <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus user <?= htmlspecialchars($row['nama']) ?>?')" class="text-red-400 hover:text-red-300 text-sm">
                                            <i class="fas fa-trash-alt mr-1"></i> Hapus
                                        </a>
                                    <?php else: ?>
                                        <span class="text-gray-500 text-sm"><i class="fas fa-user-shield"></i> Anda sendiri</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="px-6 py-12 text-center text-gray-500">Tidak ada user terdaftar.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-8">
        <?php
        $total = $users->num_rows;
        $stmt_admin = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetch_row()[0];
        $stmt_dosen = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'dosen'")->fetch_row()[0];
        $stmt_mhs = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'mahasiswa'")->fetch_row()[0];
        ?>
        <div class="bg-surface border border-gray-800 rounded-2xl p-4 text-center">
            <p class="text-xs text-gray-400 uppercase">Total User</p>
            <p class="text-3xl font-bold text-white"><?= $total ?></p>
        </div>
        <div class="bg-surface border border-gray-800 rounded-2xl p-4 text-center">
            <p class="text-xs text-gray-400 uppercase">Dosen</p>
            <p class="text-3xl font-bold text-purple-400"><?= $stmt_dosen ?></p>
        </div>
        <div class="bg-surface border border-gray-800 rounded-2xl p-4 text-center">
            <p class="text-xs text-gray-400 uppercase">Mahasiswa</p>
            <p class="text-3xl font-bold text-blue-400"><?= $stmt_mhs ?></p>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>