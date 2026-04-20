<?php
include '../config/db.php';
session_start();
if ($_SESSION['role'] != 'admin') header("Location: ../index.php");

// --- PROSES SIMPAN (CREATE) ---
if (isset($_POST['simpan'])) {
    $tanya = mysqli_real_escape_string($conn, $_POST['tanya']);
    $a = mysqli_real_escape_string($conn, $_POST['a']);
    $b = mysqli_real_escape_string($conn, $_POST['b']);
    $c = mysqli_real_escape_string($conn, $_POST['c']);
    $d = mysqli_real_escape_string($conn, $_POST['d']);
    $kunci = $_POST['kunci'];

    mysqli_query($conn, "INSERT INTO soal (pertanyaan, pil_a, pil_b, pil_c, pil_d, kunci) 
                         VALUES ('$tanya', '$a', '$b', '$c', '$d', '$kunci')");
    header("Location: soal.php");
}

// --- PROSES HAPUS (DELETE) ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM soal WHERE id='$id'");
    header("Location: soal.php");
}

// --- PROSES EDIT (UPDATE) ---
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $tanya = mysqli_real_escape_string($conn, $_POST['tanya']);
    $a = mysqli_real_escape_string($conn, $_POST['a']);
    $b = mysqli_real_escape_string($conn, $_POST['b']);
    $c = mysqli_real_escape_string($conn, $_POST['c']);
    $d = mysqli_real_escape_string($conn, $_POST['d']);
    $kunci = $_POST['kunci'];

    mysqli_query($conn, "UPDATE soal SET pertanyaan='$tanya', pil_a='$a', pil_b='$b', 
                         pil_c='$c', pil_d='$d', kunci='$kunci' WHERE id='$id'");
    header("Location: soal.php");
}

// Ambil data untuk Edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $res = mysqli_query($conn, "SELECT * FROM soal WHERE id='$_GET[edit]'");
    $edit_data = mysqli_fetch_assoc($res);
}

$soal = mysqli_query($conn, "SELECT * FROM soal ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Soal - Admin PMB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 10px; }
    </style>
</head>
<body class="min-h-screen bg-slate-900 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-slate-800 via-slate-900 to-black text-slate-200 p-4 md:p-8">

    <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-4">
                <a href="dashboard.php" class="w-10 h-10 flex items-center justify-center rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 transition text-slate-400">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-white tracking-tight">Bank Soal</h1>
                    <p class="text-sm text-slate-400">Kelola pertanyaan ujian seleksi Maba</p>
                </div>
            </div>
        </div>

        <div class="glass rounded-3xl p-6 md:p-8 shadow-2xl mb-10 border-blue-500/20">
            <div class="flex items-center gap-2 mb-6 text-blue-400 font-bold uppercase text-xs tracking-widest">
                <i class="fa-solid <?= $edit_data ? 'fa-pen-to-square' : 'fa-plus-circle' ?>"></i>
                <span><?= $edit_data ? "Mode Edit Soal" : "Buat Pertanyaan Baru" ?></span>
            </div>

            <form method="POST" class="space-y-4">
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?? '' ?>">
                
                <div class="group">
                    <label class="text-[10px] font-bold text-slate-500 uppercase ml-1">Pertanyaan</label>
                    <textarea name="tanya" rows="3" class="w-full mt-1 p-4 rounded-2xl bg-white/5 border border-white/10 focus:border-blue-500 outline-none transition text-white placeholder:text-slate-600" placeholder="Tuliskan pertanyaan ujian di sini..." required><?= $edit_data['pertanyaan'] ?? '' ?></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach(['a', 'b', 'c', 'd'] as $p): ?>
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase ml-1">Pilihan <?= strtoupper($p) ?></label>
                        <input type="text" name="<?= $p ?>" class="w-full mt-1 p-3 rounded-xl bg-white/5 border border-white/10 focus:border-blue-500 outline-none transition text-white" placeholder="Jawaban <?= strtoupper($p) ?>" value="<?= $edit_data['pil_'.$p] ?? '' ?>" required>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="flex flex-wrap items-end gap-4 pt-4 border-t border-white/5">
                    <div class="flex-grow">
                        <label class="text-[10px] font-bold text-slate-500 uppercase ml-1 text-blue-400">Kunci Jawaban Benar</label>
                        <select name="kunci" class="w-full mt-1 p-3 rounded-xl bg-slate-800 border border-white/10 focus:border-blue-500 outline-none transition text-white cursor-pointer" required>
                            <option value="">-- Pilih Kunci --</option>
                            <?php foreach(['a','b','c','d'] as $p): ?>
                                <option value="<?= $p ?>" <?= (isset($edit_data['kunci']) && $edit_data['kunci'] == $p) ? 'selected' : '' ?>>
                                    Pilihan <?= strtoupper($p) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <?php if ($edit_data): ?>
                            <button name="update" class="px-8 py-3 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-bold transition shadow-lg shadow-amber-600/20">Update Soal</button>
                            <a href="soal.php" class="px-6 py-3 rounded-xl bg-white/5 hover:bg-white/10 transition text-slate-400 font-semibold">Batal</a>
                        <?php else: ?>
                            <button name="simpan" class="px-8 py-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold transition shadow-lg shadow-blue-600/20">
                                <i class="fa-solid fa-save mr-2"></i> Simpan Soal
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>

        <div class="glass rounded-3xl p-6 shadow-2xl overflow-hidden">
            <h2 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                <i class="fa-solid fa-database text-blue-400"></i> 
                Database Pertanyaan
            </h2>

            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-separate border-spacing-y-3">
                    <thead>
                        <tr class="text-[10px] uppercase tracking-widest text-slate-500">
                            <th class="px-4 pb-2 text-center">No</th>
                            <th class="px-4 pb-2">Isi Pertanyaan</th>
                            <th class="px-4 pb-2">Opsi Jawaban (A-D)</th>
                            <th class="px-4 pb-2 text-center">Kunci</th>
                            <th class="px-4 pb-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($s = mysqli_fetch_assoc($soal)): ?>
                        <tr class="bg-white/5 hover:bg-white/[0.08] transition-colors group">
                            <td class="px-4 py-4 rounded-l-2xl border-y border-l border-white/5 text-center text-slate-500 font-mono text-sm">
                                <?= $no++; ?>
                            </td>
                            <td class="px-4 py-4 border-y border-white/5 max-w-xs">
                                <p class="text-sm text-slate-200 leading-relaxed line-clamp-2"><?= $s['pertanyaan']; ?></p>
                            </td>
                            <td class="px-4 py-4 border-y border-white/5">
                                <div class="grid grid-cols-2 gap-x-4 gap-y-1">
                                    <span class="text-[10px] text-slate-400"><b class="text-blue-500">A:</b> <?= $s['pil_a']; ?></span>
                                    <span class="text-[10px] text-slate-400"><b class="text-blue-500">B:</b> <?= $s['pil_b']; ?></span>
                                    <span class="text-[10px] text-slate-400"><b class="text-blue-500">C:</b> <?= $s['pil_c']; ?></span>
                                    <span class="text-[10px] text-slate-400"><b class="text-blue-500">D:</b> <?= $s['pil_d']; ?></span>
                                </div>
                            </td>
                            <td class="px-4 py-4 border-y border-white/5 text-center">
                                <span class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-blue-600/20 border border-blue-500/30 text-blue-400 font-black uppercase shadow-inner">
                                    <?= $s['kunci']; ?>
                                </span>
                            </td>
                            <td class="px-4 py-4 rounded-r-2xl border-y border-r border-white/5 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="?edit=<?= $s['id']; ?>" class="w-9 h-9 flex items-center justify-center rounded-xl bg-blue-500/20 text-blue-400 hover:bg-blue-500 hover:text-white transition shadow-sm">
                                        <i class="fa-solid fa-edit text-xs"></i>
                                    </a>
                                    <a href="?hapus=<?= $s['id']; ?>" onclick="return confirm('Hapus soal ini?')" class="w-9 h-9 flex items-center justify-center rounded-xl bg-red-500/20 text-red-400 hover:bg-red-500 hover:text-white transition shadow-sm">
                                        <i class="fa-solid fa-trash-alt text-xs"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>