<?php
include '../config/db.php';
session_start();

// Proteksi halaman admin
if ($_SESSION['role'] != 'admin') header("Location: ../index.php");

// --- PROSES TAMBAH MABA (CREATE) ---
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $no_tes = "TES-" . rand(1000, 9999);

    mysqli_query($conn, "INSERT INTO users (nama, email, password, no_tes, role) VALUES ('$nama', '$email', '$password', '$no_tes', 'user')");
    header("Location: dashboard.php");
}

// --- PROSES UPDATE MABA (UPDATE) ---
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $status = $_POST['status_lulus'];
    $nilai = $_POST['nilai_tes'];

    mysqli_query($conn, "UPDATE users SET nama='$nama', email='$email', status_lulus='$status', nilai_tes='$nilai' WHERE id='$id'");
    header("Location: dashboard.php");
}

// --- PROSES HAPUS MABA (DELETE) ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
    header("Location: dashboard.php");
}

// --- PROSES GENERATE NIM ---
if (isset($_GET['aksi']) && $_GET['aksi'] == 'nim') {
    $id = $_GET['id'];
    $nim_baru = "2026" . rand(1000, 9999);
    mysqli_query($conn, "UPDATE users SET nim='$nim_baru' WHERE id='$id'");
    header("Location: dashboard.php");
}

// Ambil data untuk Edit
$edit_maba = null;
if (isset($_GET['edit'])) {
    $res = mysqli_query($conn, "SELECT * FROM users WHERE id='$_GET[edit]'");
    $edit_maba = mysqli_fetch_assoc($res);
}

// Ambil semua data Maba (Urutan pendaftar terbaru paling atas)
$maba = mysqli_query($conn, "SELECT * FROM users WHERE role='user' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - PMB Universe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }
    </style>
</head>

<body class="min-h-screen bg-slate-900 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-indigo-900 via-slate-900 to-black text-slate-200 p-4">

    <div class="max-w-7xl mx-auto">
        <nav class="glass rounded-2xl p-4 mb-6 flex flex-wrap justify-between items-center gap-4 shadow-2xl">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-indigo-600/30">
                    <i class="fa-solid fa-user-gear"></i>
                </div>
                <h1 class="text-xl font-bold tracking-tight text-white">Admin Hub</h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="dashboard.php" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 transition text-sm font-semibold">Data Maba</a>
                <a href="soal.php" class="px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 transition text-sm text-slate-400">Kelola Soal</a>
                <a href="../logout.php" class="ml-4 px-4 py-2 rounded-xl bg-red-500/20 hover:bg-red-500 text-red-400 hover:text-white transition text-sm font-bold border border-red-500/20">Logout</a>
            </div>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-4">
                <div class="glass rounded-3xl p-6 sticky top-4 shadow-xl">
                    <div class="flex items-center gap-2 mb-6 text-indigo-400 font-bold uppercase text-xs tracking-widest">
                        <i class="fa-solid <?= $edit_maba ? 'fa-user-pen' : 'fa-user-plus' ?>"></i>
                        <span><?= $edit_maba ? "Edit Mahasiswa" : "Input Manual" ?></span>
                    </div>

                    <form method="POST" class="space-y-4">
                        <input type="hidden" name="id" value="<?= $edit_maba['id'] ?? '' ?>">

                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase ml-1">Nama Lengkap</label>
                            <input type="text" name="nama" class="w-full mt-1 p-3 rounded-xl bg-white/5 border border-white/10 focus:border-indigo-500 outline-none transition text-white" value="<?= $edit_maba['nama'] ?? '' ?>" required>
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase ml-1">Alamat Email</label>
                            <input type="email" name="email" class="w-full mt-1 p-3 rounded-xl bg-white/5 border border-white/10 focus:border-indigo-500 outline-none transition text-white" value="<?= $edit_maba['email'] ?? '' ?>" required>
                        </div>

                        <?php if (!$edit_maba): ?>
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase ml-1">Password Baru</label>
                                <input type="password" name="password" class="w-full mt-1 p-3 rounded-xl bg-white/5 border border-white/10 focus:border-indigo-500 outline-none transition text-white" required>
                            </div>
                        <?php else: ?>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="text-[10px] font-bold text-slate-500 uppercase ml-1">Nilai Tes</label>
                                    <input type="number" name="nilai_tes" class="w-full mt-1 p-3 rounded-xl bg-white/5 border border-white/10 focus:border-indigo-500 outline-none transition text-white" value="<?= $edit_maba['nilai_tes'] ?? '0' ?>">
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-slate-500 uppercase ml-1">Status</label>
                                    <select name="status_lulus" class="w-full mt-1 p-3 rounded-xl bg-slate-800 border border-white/10 focus:border-indigo-500 outline-none transition text-white cursor-pointer">
                                        <option value="menunggu" <?= $edit_maba['status_lulus'] == 'menunggu' ? 'selected' : '' ?>>Wait</option>
                                        <option value="lulus" <?= $edit_maba['status_lulus'] == 'lulus' ? 'selected' : '' ?>>Lulus</option>
                                        <option value="tidak lulus" <?= $edit_maba['status_lulus'] == 'tidak lulus' ? 'selected' : '' ?>>Gagal</option>
                                    </select>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="pt-4 space-y-2">
                            <button name="<?= $edit_maba ? 'update' : 'tambah' ?>" class="w-full py-3 rounded-xl <?= $edit_maba ? 'bg-amber-600 shadow-amber-600/20' : 'bg-indigo-600 shadow-indigo-600/20' ?> hover:opacity-90 transition text-white font-bold shadow-lg">
                                <?= $edit_maba ? "Update Data" : "Simpan Mahasiswa" ?>
                            </button>
                            <?php if ($edit_maba): ?>
                                <a href="dashboard.php" class="block w-full text-center py-3 rounded-xl bg-white/5 hover:bg-white/10 transition text-slate-400 text-sm">Batal Edit</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-8">
                <div class="glass rounded-3xl p-6 shadow-xl overflow-hidden">
                    <h5 class="font-bold text-white mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-list-ul text-indigo-400"></i>
                        Pendaftar Terbaru
                    </h5>

                    <div class="overflow-x-auto custom-scrollbar">
                        <table class="w-full text-left border-separate border-spacing-y-3">
                            <thead>
                                <tr class="text-[10px] uppercase tracking-widest text-slate-500">
                                    <th class="px-4 pb-2">Informasi Mahasiswa</th>
                                    <th class="px-4 pb-2">Nilai</th>
                                    <th class="px-4 pb-2 text-center">Status</th>
                                    <th class="px-4 pb-2">NIM</th>
                                    <th class="px-4 pb-2 text-right">Kelola</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($r = mysqli_fetch_assoc($maba)): ?>
                                    <tr class="bg-white/5 hover:bg-white/[0.08] transition-colors group">
                                        <td class="px-4 py-4 rounded-l-2xl border-y border-l border-white/5">
                                            <div class="font-bold text-white group-hover:text-indigo-400 transition-colors"><?= $r['nama']; ?></div>
                                            <div class="text-[10px] font-mono text-slate-500 mt-1 uppercase"><?= $r['no_tes']; ?> • <?= $r['pilihan_prodi'] ?? 'N/A'; ?></div>
                                        </td>
                                        <td class="px-4 py-4 border-y border-white/5">
                                            <span class="text-sm font-bold font-mono"><?= number_format($r['nilai_tes'], 1); ?></span>
                                        </td>
                                        <td class="px-4 py-4 border-y border-white/5 text-center">
                                            <?php
                                            $color = ($r['status_lulus'] == 'lulus') ? 'bg-green-500/20 text-green-400 border-green-500/20' : (($r['status_lulus'] == 'tidak lulus') ? 'bg-red-500/20 text-red-400 border-red-500/20' : 'bg-slate-500/20 text-slate-400 border-slate-500/20');
                                            ?>
                                            <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase border <?= $color ?>">
                                                <?= $r['status_lulus']; ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-4 border-y border-white/5">
                                            <code class="text-indigo-400 font-bold text-xs"><?= $r['nim'] ?? '-'; ?></code>
                                        </td>
                                        <td class="px-4 py-4 rounded-r-2xl border-y border-r border-white/5 text-right">
                                            <div class="flex justify-end gap-2">
                                                <a href="?edit=<?= $r['id']; ?>" class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-500/20 text-blue-400 hover:bg-blue-500 hover:text-white transition shadow-sm">
                                                    <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                                                </a>
                                                <a href="?hapus=<?= $r['id']; ?>" onclick="return confirm('Hapus data ini?')" class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-500/20 text-red-400 hover:bg-red-500 hover:text-white transition shadow-sm">
                                                    <i class="fa-solid fa-trash-can text-[10px]"></i>
                                                </a>
                                                <?php if ($r['status_lulus'] == 'lulus' && !$r['nim']): ?>
                                                    <a href="?aksi=nim&id=<?= $r['id']; ?>" class="px-3 h-8 flex items-center justify-center rounded-lg bg-indigo-600 text-white hover:bg-indigo-500 transition text-[10px] font-bold shadow-lg shadow-indigo-600/20">
                                                        GEN NIM
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>