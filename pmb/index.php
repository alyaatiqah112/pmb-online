<?php
include 'config/db.php';
session_start();

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $res = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    $u = mysqli_fetch_assoc($res);

    if ($u && password_verify($_POST['password'], $u['password'])) {
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['role'] = $u['role'];
        header($u['role'] == 'admin' ? "Location: admin/dashboard.php" : "Location: user/dashboard.php");
    } else {
        echo "<script>alert('Email atau Password Salah!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem PMB</title>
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

<body class="min-h-screen bg-slate-900 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-blue-700 via-slate-900 to-black flex items-center justify-center p-4">

    <div class="w-full max-w-md glass rounded-3xl p-10 shadow-2xl">

        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-2xl text-white text-3xl mb-4 shadow-lg shadow-blue-600/30">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <h2 class="text-3xl font-extrabold text-white tracking-tight">Login Portal</h2>
            <p class="text-slate-400 mt-2">Masuk ke sistem PMB Universe</p>
        </div>

        <form method="POST" class="space-y-6">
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
                        class="w-full pl-10 pr-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white focus:border-blue-400 focus:ring-1 focus:ring-blue-400 outline-none transition-all placeholder:text-slate-600"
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
                        placeholder="********"
                        class="w-full pl-10 pr-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white focus:border-blue-400 focus:ring-1 focus:ring-blue-400 outline-none transition-all placeholder:text-slate-600"
                        required>
                </div>
            </div>

            <button name="login" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-blue-600/20 transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                <span>Masuk Sekarang</span>
                <i class="fa-solid fa-right-to-bracket"></i>
            </button>
        </form>

        <div class="text-center mt-8 pt-6 border-t border-white/10">
            <p class="text-slate-400 text-sm">Belum memiliki akun mahasiswa?</p>
            <a href="register.php" class="inline-block mt-3 text-blue-400 hover:text-blue-300 font-semibold transition-colors">
                Buat Akun Baru <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
            </a>
        </div>

    </div>

</body>

</html>