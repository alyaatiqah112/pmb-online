<?php
include '../config/db.php';
session_start();
if ($_SESSION['role'] != 'user') header("Location: ../index.php");

$user_id = $_SESSION['user_id'];

if (isset($_POST['simpan_data'])) {
    // Gunakan real_escape_string agar lebih aman dari karakter aneh
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $ttl = mysqli_real_escape_string($conn, $_POST['ttl']);
    $asal = mysqli_real_escape_string($conn, $_POST['asal_sekolah']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan_lama']);
    $hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $prodi = mysqli_real_escape_string($conn, $_POST['pilihan_prodi']);

    $query = "UPDATE users SET 
              alamat='$alamat', ttl='$ttl', asal_sekolah='$asal', 
              jurusan_lama='$jurusan', no_hp='$hp', pilihan_prodi='$prodi' 
              WHERE id='$user_id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil disimpan!'); window.location='dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Data Diri - PMB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.2); }
    </style>
</head>
<body class="min-h-screen bg-slate-900 bg-[radial-gradient(circle_at_top_left,_var(--tw-gradient-stops))] from-blue-700 via-slate-900 to-black flex items-center justify-center p-4">

    <div class="w-full max-w-2xl glass rounded-3xl p-8 shadow-2xl">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-500 rounded-2xl text-white text-2xl mb-4 shadow-lg shadow-blue-500/30">
                <i class="fa-solid fa-file-signature"></i>
            </div>
            <h2 class="text-3xl font-extrabold text-white tracking-tight">Formulir Biodata</h2>
            <p class="text-slate-400 mt-2">Silakan lengkapi identitas Anda dengan benar.</p>
        </div>

        <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2 group">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider ml-1">Alamat Domisili</label>
                <textarea name="alamat" rows="2" required 
                    class="w-full mt-1 p-3 rounded-xl bg-white/10 border border-white/10 text-white focus:border-blue-400 focus:ring-1 focus:ring-blue-400 outline-none transition-all placeholder:text-slate-500" 
                    placeholder="Jl. Nama Jalan No. RT/RW, Kec, Kota..."></textarea>
            </div>

            <div class="md:col-span-2 group">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider ml-1">Tempat, Tanggal Lahir</label>
                <input type="text" name="ttl" required 
                    placeholder="Contoh: Jakarta, 01-01-2005"
                    class="w-full mt-1 p-3 rounded-xl bg-white/10 border border-white/10 text-white focus:border-blue-400 focus:ring-1 focus:ring-blue-400 outline-none transition-all">
            </div>

            <div class="group">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider ml-1">Asal Sekolah</label>
                <input type="text" name="asal_sekolah" required 
                    class="w-full mt-1 p-3 rounded-xl bg-white/10 border border-white/10 text-white focus:border-blue-400 focus:ring-1 focus:ring-blue-400 outline-none transition-all">
            </div>

            <div class="group">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider ml-1">Jurusan Sebelumnya</label>
                <input type="text" name="jurusan_lama" required placeholder="IPA / IPS / TKJ"
                    class="w-full mt-1 p-3 rounded-xl bg-white/10 border border-white/10 text-white focus:border-blue-400 focus:ring-1 focus:ring-blue-400 outline-none transition-all">
            </div>

            <div class="group">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider ml-1">Nomor WhatsApp</label>
                <input type="tel" name="no_hp" required 
                    class="w-full mt-1 p-3 rounded-xl bg-white/10 border border-white/10 text-white focus:border-blue-400 focus:ring-1 focus:ring-blue-400 outline-none transition-all">
            </div>

            <div class="group">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider ml-1">Pilihan Prodi</label>
                <select name="pilihan_prodi" required 
                    class="w-full mt-1 p-3 rounded-xl bg-slate-800 border border-white/10 text-white focus:border-blue-400 outline-none transition-all cursor-pointer">
                    <option value="">Pilih Program Studi</option>
                    <option value="Informatika">Informatika</option>
                    <option value="Sistem Informasi">Sistem Informasi</option>
                    <option value="Teknik Komputer">Teknik Komputer</option>
                </select>
            </div>

            <div class="md:col-span-2 pt-4">
                <button name="simpan_data" 
                    class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-4 rounded-2xl shadow-xl shadow-blue-600/30 transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i>
                    Simpan Data & Lanjutkan
                </button>
            </div>
        </form>
    </div>

</body>
</html>