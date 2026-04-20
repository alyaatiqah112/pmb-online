<?php
include '../config/db.php';
session_start();
if ($_SESSION['role'] != 'user') header("Location: ../index.php");

$user_id = $_SESSION['user_id'];

// Cek apakah sudah pernah tes
$cek_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status_lulus FROM users WHERE id='$user_id'"));
if ($cek_user['status_lulus'] != 'menunggu') {
    header("Location: dashboard.php");
    exit();
}

if (isset($_POST['selesai'])) {
    $score = 0;
    $benar = 0;
    $salah = 0;
    $total_soal = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM soal"));

    if (isset($_POST['jawaban'])) {
        foreach ($_POST['jawaban'] as $id => $pil) {
            $s = mysqli_fetch_assoc(mysqli_query($conn, "SELECT kunci FROM soal WHERE id='$id'"));
            if ($s['kunci'] == $pil) {
                $benar++;
            } else {
                $salah++;
            }
        }

        // Hitung soal yang tidak dijawab sebagai salah
        $jawaban_masuk = count($_POST['jawaban']);
        $tidak_dijawab = $total_soal - $jawaban_masuk;
        $salah += $tidak_dijawab;

        $akhir = ($benar / $total_soal) * 100;
        $status = ($akhir >= 70) ? 'lulus' : 'tidak lulus';

        // Simpan detail ke database
        mysqli_query($conn, "UPDATE users SET 
            nilai_tes='$akhir', 
            status_lulus='$status', 
            jawaban_benar='$benar', 
            jawaban_salah='$salah', 
            total_soal='$total_soal' 
            WHERE id='$user_id'");
    }
    header("Location: dashboard.php");
}

$soal = mysqli_query($conn, "SELECT * FROM soal");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian Online Seleksi PMB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .option-card:hover {
            background: rgba(59, 130, 246, 0.1);
            border-color: rgba(59, 130, 246, 0.5);
        }

        input[type="radio"]:checked+label {
            background: rgba(59, 130, 246, 0.2);
            border-color: #3b82f6;
            color: white;
        }
    </style>
</head>

<body class="min-h-screen bg-slate-900 text-slate-200 p-4 md:p-8">

    <div class="max-w-3xl mx-auto">
        <div class="sticky top-4 z-50 glass rounded-2xl p-4 mb-8 flex justify-between items-center shadow-2xl border-blue-500/30">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white shadow-lg">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <div>
                    <h2 class="font-bold text-white leading-none">Tes Seleksi Akademik</h2>
                    <p class="text-xs text-slate-400 mt-1">PMB Online System</p>
                </div>
            </div>
            <div class="text-right">
                <div class="text-xs text-slate-400 uppercase font-bold tracking-widest">Sisa Waktu</div>
                <div id="timer" class="text-xl font-mono font-bold text-blue-400">15:00</div>
            </div>
        </div>

        <form method="POST" id="examForm" class="space-y-6">
            <?php $no = 1;
            while ($s = mysqli_fetch_assoc($soal)): ?>
                <div class="glass rounded-3xl p-6 md:p-8 shadow-xl">
                    <div class="flex gap-4">
                        <span class="flex-none w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center text-sm font-bold border border-white/10 text-blue-400">
                            <?= $no++; ?>
                        </span>
                        <div class="flex-grow">
                            <p class="text-lg text-white mb-6 leading-relaxed font-medium">
                                <?= $s['pertanyaan']; ?>
                            </p>

                            <div class="grid gap-3">
                                <?php foreach (['a', 'b', 'c', 'd'] as $opsi): ?>
                                    <div class="relative">
                                        <input type="radio" id="q<?= $s['id'] . $opsi ?>" name="jawaban[<?= $s['id']; ?>]" value="<?= $opsi ?>" class="hidden peer" required>
                                        <label for="q<?= $s['id'] . $opsi ?>" class="flex items-center p-4 rounded-2xl bg-white/5 border border-white/10 cursor-pointer transition-all hover:bg-white/10 peer-checked:bg-blue-600/20 peer-checked:border-blue-500 group">
                                            <span class="w-8 h-8 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center mr-4 group-hover:border-blue-400 transition-colors uppercase font-bold text-sm text-slate-400">
                                                <?= $opsi ?>
                                            </span>
                                            <span class="text-slate-300"><?= $s['pil_' . $opsi]; ?></span>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>

            <div class="pt-10 pb-20 text-center">
                <p class="text-slate-500 text-sm mb-4">Pastikan semua jawaban telah terisi sebelum mengirim.</p>
                <button type="submit" name="selesai" onclick="return confirm('Apakah Anda yakin ingin mengakhiri tes?')"
                    class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-4 px-12 rounded-2xl shadow-xl shadow-blue-600/20 transition-all transform active:scale-95">
                    <i class="fa-solid fa-paper-plane mr-2"></i> Kirim Jawaban Sekarang
                </button>
            </div>
        </form>
    </div>

    <script>
        // Sederhana Timer 15 Menit
        let time = 15 * 60;
        const timerEl = document.getElementById('timer');

        setInterval(() => {
            const minutes = Math.floor(time / 60);
            let seconds = time % 60;
            seconds = seconds < 10 ? '0' + seconds : seconds;
            timerEl.innerHTML = `${minutes}:${seconds}`;
            if (time > 0) {
                time--;
            } else {
                alert('Waktu habis! Jawaban akan dikirim otomatis.');
                document.getElementById('examForm').submit();
            }
        }, 1000);
    </script>
</body>

</html>