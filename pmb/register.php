<?php
include 'config/db.php';
session_start();

if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $no_tes = "TES-" . rand(1000, 9999);

    // Cek duplikasi email
    $cek = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Email sudah terdaftar!');</script>";
    } else {
        $query = "INSERT INTO users (nama, email, password, no_tes, role) VALUES ('$nama', '$email', '$password', '$no_tes', 'user')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Berhasil Daftar! No Tes: $no_tes. Silakan Login.'); window.location='index.php';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Maba - Sistem PMB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
    </style>
</head>

<body class="min-h-screen bg-slate-900 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-emerald-700 via-slate-900 to-black flex items-center justify-center p-4">

    <div class="w-full max-w-md glass rounded-3xl p-10 shadow-2xl">

        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-emerald-600 rounded-2xl text-white text-3xl mb-4 shadow-lg shadow-emerald-600/30">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h2 class="text-3xl font-extrabold text-white tracking-tight">Daftar Maba</h2>
            <p class="text-slate-400 mt-2">Mulai langkah awal pendidikanmu</p>
        </div>

        <form method="POST" class="space-y-5">
            <div class="group">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider ml-1">Nama Lengkap</label>
                <div class="relative mt-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input
                        type="text"
                        name="nama"
                        placeholder="Nama lengkap sesuai ijazah"
                        class="w-full pl-10 pr-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 outline-none transition-all placeholder:text-slate-600"
                        required>
                </div>
            </div>

            <div class="group">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider ml-1">Email Address</label>
                <div class="relative mt-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input
                        type="email"
                        name="email"
                        placeholder="nama@email.com"
                        class="w-full pl-10 pr-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 outline-none transition-all placeholder:text-slate-600"
                        required>
                </div>
            </div>

            <div class="group">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider ml-1">Password</label>
                <div class="relative mt-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input
                        type="password"
                        name="password"
                        placeholder="Minimal 6 karakter"
                        class="w-full pl-10 pr-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 outline-none transition-all placeholder:text-slate-600"
                        required>
                </div>
            </div>

            <button name="register" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-emerald-600/20 transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                <span>Daftar Sekarang</span>
                <i class="fa-solid fa-user-check"></i>
            </button>
        </form>

        <div class="text-center mt-8 pt-6 border-t border-white/10">
            <p class="text-slate-400 text-sm">Sudah memiliki akun?</p>
            <a href="index.php" class="inline-block mt-3 text-emerald-400 hover:text-emerald-300 font-semibold transition-colors">
                <i class="fa-solid fa-arrow-left mr-1 text-xs"></i> Kembali ke Login
            </a>
        </div>

    </div>

</body>

</html>