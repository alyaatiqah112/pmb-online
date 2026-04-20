<?php
include '../config/db.php';
session_start();
if ($_SESSION['role'] != 'user') header("Location: ../index.php");

$user_id = $_SESSION['user_id'];

// Simpan update data
if (isset($_POST['update_data'])) {
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $ttl = mysqli_real_escape_string($conn, $_POST['ttl']);
    $asal = mysqli_real_escape_string($conn, $_POST['asal_sekolah']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan_lama']);
    $hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $prodi = mysqli_real_escape_string($conn, $_POST['pilihan_prodi']);

    mysqli_query($conn, "UPDATE users SET 
        alamat='$alamat', ttl='$ttl', asal_sekolah='$asal', 
        jurusan_lama='$jurusan', no_hp='$hp', pilihan_prodi='$prodi' 
        WHERE id='$user_id'");

    echo "<script>alert('Data berhasil diperbarui!'); window.location='dashboard.php';</script>";
}

// Konfirmasi daftar ulang
if (isset($_POST['konfirmasi_daftar_ulang'])) {
    mysqli_query($conn, "UPDATE users SET status_lulus='lulus' WHERE id='$user_id'");
    echo "<script>alert('Konfirmasi berhasil! Mohon tunggu verifikasi admin.'); window.location='dashboard.php';</script>";
}

// Ambil data user terbaru
$u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'"));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body class="min-h-screen bg-slate-900 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-blue-700 via-slate-900 to-black p-4 md:p-8">

    <div class="max-w-6xl mx-auto">
        <header class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <div class="text-center md:text-left">
                <h1 class="text-3xl font-extrabold text-white tracking-tight">Selamat Datang, <span class="text-blue-400"><?= explode(' ', $u['nama'])[0]; ?></span>!</h1>
                <p class="text-slate-400 flex items-center justify-center md:justify-start gap-2">
                    <i class="fa-solid fa-id-card"></i> ID Registrasi: <span class="font-mono text-white"><?= $u['no_tes']; ?></span>
                </p>
            </div>
            <a href="../logout.php" class="group flex items-center gap-2 bg-white/10 hover:bg-red-500/20 text-white border border-white/20 hover:border-red-500/50 px-6 py-2.5 rounded-xl transition-all">
                <span>Logout</span>
                <i class="fa-solid fa-right-from-bracket group-hover:translate-x-1 transition-transform"></i>
            </a>
        </header>

        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 glass rounded-3xl p-8 shadow-2xl">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-blue-500 rounded-xl flex items-center justify-center text-white">
                        <i class="fa-solid fa-user-pen"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white">Lengkapi Informasi Profil</h3>
                </div>

                <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="md:col-span-2 group">
                        <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider ml-1">Alamat Domisili</label>
                        <textarea name="alamat" required class="w-full mt-1 p-3 rounded-xl bg-white/10 border border-white/10 text-white focus:border-blue-400 focus:ring-1 focus:ring-blue-400 outline-none transition-all placeholder:text-slate-500" placeholder="Alamat lengkap..."><?= $u['alamat']; ?></textarea>
                    </div>

                    <div class="group">
                        <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider ml-1">Tempat, Tanggal Lahir</label>
                        <input type="text" name="ttl" value="<?= $u['ttl']; ?>" required placeholder="Jakarta, 01-01-2000" class="w-full mt-1 p-3 rounded-xl bg-white/10 border border-white/10 text-white focus:border-blue-400 focus:ring-1 focus:ring-blue-400 outline-none transition-all">
                    </div>

                    <div class="group">
                        <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider ml-1">Asal Sekolah</label>
                        <input type="text" name="asal_sekolah" value="<?= $u['asal_sekolah']; ?>" required class="w-full mt-1 p-3 rounded-xl bg-white/10 border border-white/10 text-white focus:border-blue-400 focus:ring-1 focus:ring-blue-400 outline-none transition-all">
                    </div>

                    <div class="group">
                        <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider ml-1">Jurusan Sebelumnya</label>
                        <input type="text" name="jurusan_lama" value="<?= $u['jurusan_lama']; ?>" required placeholder="IPA / IPS / TKJ" class="w-full mt-1 p-3 rounded-xl bg-white/10 border border-white/10 text-white focus:border-blue-400 focus:ring-1 focus:ring-blue-400 outline-none transition-all">
                    </div>

                    <div class="group">
                        <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider ml-1">Nomor WhatsApp</label>
                        <input type="tel" name="no_hp" value="<?= $u['no_hp']; ?>" required class="w-full mt-1 p-3 rounded-xl bg-white/10 border border-white/10 text-white focus:border-blue-400 focus:ring-1 focus:ring-blue-400 outline-none transition-all">
                    </div>

                    <div class="md:col-span-2 group">
                        <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider ml-1">Program Studi Pilihan</label>
                        <select name="pilihan_prodi" required class="w-full mt-1 p-3 rounded-xl bg-slate-800 border border-white/10 text-white focus:border-blue-400 outline-none transition-all">
                            <option value="">Pilih Program Studi</option>
                            <option <?= $u['pilihan_prodi'] == 'Informatika' ? 'selected' : ''; ?>>Informatika</option>
                            <option <?= $u['pilihan_prodi'] == 'Sistem Informasi' ? 'selected' : ''; ?>>Sistem Informasi</option>
                            <option <?= $u['pilihan_prodi'] == 'Teknik Komputer' ? 'selected' : ''; ?>>Teknik Komputer</option>
                        </select>
                    </div>

                    <div class="md:col-span-2 pt-2">
                        <button name="update_data" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-blue-600/30 transition-all active:scale-[0.98]">
                            <i class="fa-solid fa-floppy-disk mr-2"></i> Perbarui Informasi Data
                        </button>
                    </div>
                </form>
            </div>

            <div class="flex flex-col gap-6">
                <div class="glass rounded-3xl p-8 shadow-2xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10">
                        <i class="fa-solid fa-flag-checkered text-6xl"></i>
                    </div>

                    <h3 class="text-xl font-bold text-white mb-6">Status Seleksi</h3>

                    <?php if ($u['status_lulus'] == 'menunggu'): ?>
                        <div class="flex flex-col items-center text-center">
                            <div class="w-20 h-20 bg-yellow-500/20 text-yellow-500 rounded-full flex items-center justify-center text-3xl mb-4 animate-pulse">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                            </div>
                            <p class="text-slate-300 mb-6">Berkas diterima! Silakan selesaikan ujian seleksi online.</p>
                            <a href="test.php" class="w-full bg-yellow-500 hover:bg-yellow-400 text-slate-900 font-bold py-3 rounded-xl transition-all text-center">
                                Mulai Ujian Online
                            </a>
                        </div>

                    <?php elseif ($u['status_lulus'] == 'tidak lulus'): ?>
                        <div class="flex flex-col items-center text-center">
                            <div class="w-20 h-20 bg-red-500/20 text-red-500 rounded-full flex items-center justify-center text-3xl mb-4">
                                <i class="fa-solid fa-circle-xmark"></i>
                            </div>
                            <h4 class="text-xl font-bold text-white">Mohon Maaf</h4>
                            <p class="text-slate-400">Anda belum berhasil lolos seleksi tahun ini.</p>
                        </div>

                    <?php elseif ($u['status_lulus'] == 'lulus' && empty($u['nim'])): ?>
                        <div class="flex flex-col items-center text-center">
                            <div class="w-20 h-20 bg-green-500/20 text-green-400 rounded-full flex items-center justify-center text-3xl mb-4">
                                <i class="fa-solid fa-award"></i>
                            </div>
                            <h4 class="text-xl font-bold text-green-400 mb-2">Selamat, Lulus!</h4>
                            <p class="text-slate-300 mb-6 text-sm">Anda lolos seleksi. Segera konfirmasi untuk mendapatkan NIM.</p>
                            <form method="POST" class="w-full">
                                <button name="konfirmasi_daftar_ulang" class="w-full bg-green-600 hover:bg-green-500 text-white font-bold py-3 rounded-xl transition-all shadow-lg shadow-green-600/20">
                                    Konfirmasi Daftar Ulang
                                </button>
                            </form>
                        </div>

                    <?php elseif (!empty($u['nim'])): ?>
                        <div class="text-center">
                            <div class="inline-block p-4 bg-blue-500/20 text-blue-400 rounded-2xl mb-4">
                                <i class="fa-solid fa-graduation-cap text-4xl"></i>
                            </div>
                            <p class="text-slate-400 text-sm mb-1 uppercase tracking-widest font-bold">Nomor Induk Mahasiswa</p>
                            <div class="text-4xl font-black text-white tracking-tighter"><?= $u['nim']; ?></div>
                            <div class="mt-4 py-1 px-3 bg-blue-500/10 text-blue-400 border border-blue-500/20 rounded-full inline-block text-xs">
                                <i class="fa-solid fa-circle-check mr-1"></i> Mahasiswa Aktif
                            </div>
                        </div>
                        <?php if ($u['status_lulus'] != 'menunggu'): ?>
                            <div class="mt-4 pt-4 border-t border-white/10">
                                <p class="text-xs text-slate-400 uppercase tracking-widest mb-3 font-bold">Detail Hasil Ujian</p>
                                <div class="grid grid-cols-3 gap-2">
                                    <div class="bg-white/5 p-3 rounded-2xl text-center border border-white/5">
                                        <div class="text-blue-400 font-bold text-lg"><?= $u['total_soal']; ?></div>
                                        <div class="text-[10px] text-slate-400 uppercase">Soal</div>
                                    </div>
                                    <div class="bg-green-500/10 p-3 rounded-2xl text-center border border-green-500/20">
                                        <div class="text-green-400 font-bold text-lg"><?= $u['jawaban_benar']; ?></div>
                                        <div class="text-[10px] text-green-400 uppercase">Benar</div>
                                    </div>
                                    <div class="bg-red-500/10 p-3 rounded-2xl text-center border border-red-500/20">
                                        <div class="text-red-400 font-bold text-lg"><?= $u['jawaban_salah']; ?></div>
                                        <div class="text-[10px] text-red-400 uppercase">Salah</div>
                                    </div>
                                </div>

                                <div class="mt-4 p-3 bg-blue-600/20 rounded-2xl border border-blue-500/30 flex justify-between items-center">
                                    <span class="text-sm text-slate-300">Skor Akhir</span>
                                    <span class="text-xl font-black text-white"><?= number_format($u['nilai_tes'], 1); ?></span>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <div class="bg-blue-600 rounded-3xl p-6 text-white shadow-xl shadow-blue-900/20">
                    <h4 class="font-bold mb-2 flex items-center gap-2 text-lg">
                        <i class="fa-solid fa-circle-info"></i> Bantuan
                    </h4>
                    <p class="text-blue-100 text-sm leading-relaxed">
                        Jika terdapat kendala pada data diri atau proses ujian, silakan hubungi bagian administrasi PMB melalui WhatsApp resmi.
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>

</html>