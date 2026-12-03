<?php
require_once 'config/koneksi.php';
require_once 'includes/helpers.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';
$old = ['nama' => '', 'email' => '', 'telp' => '', 'alamat' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
    } else {
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telp = preg_replace('/[^0-9+]/', '', trim($_POST['telp'] ?? ''));
        $alamat = trim($_POST['alamat'] ?? '');
        $rawPassword = $_POST['password'] ?? '';

        $old = ['nama' => $nama, 'email' => $email, 'telp' => $telp, 'alamat' => $alamat];

        if (mb_strlen($nama) < 3) {
            $error = 'Nama lengkap minimal 3 karakter.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Format alamat email tidak valid.';
        } elseif (!preg_match('/^(08|62|\+62)[0-9]{8,13}$/', $telp)) {
            $error = 'Nomor WhatsApp/Telepon harus diawali 08 atau 62 (10-15 digit).';
        } elseif (strlen($rawPassword) < 6) {
            $error = 'Password minimal 6 karakter.';
        } elseif (mb_strlen($alamat) < 10) {
            $error = 'Alamat lengkap pengiriman minimal 10 karakter.';
        } else {
            $stmt_cek = $pdo->prepare('SELECT id FROM customers WHERE email = ? LIMIT 1');
            $stmt_cek->execute([$email]);

            if ($stmt_cek->fetch()) {
                $error = 'Email tersebut sudah terdaftar! Silakan gunakan email lain atau masuk ke akun Anda.';
            } else {
                $password = password_hash($rawPassword, PASSWORD_DEFAULT);
                $stmt_insert = $pdo->prepare('INSERT INTO customers (nama_lengkap, email, password, no_telp, alamat_lengkap) VALUES (?, ?, ?, ?, ?)');
                if ($stmt_insert->execute([$nama, $email, $password, $telp, $alamat])) {
                    $success = 'Pendaftaran berhasil! Silakan masuk untuk mulai memesan suku cadang atau reservasi servis.';
                    $old = ['nama' => '', 'email' => '', 'telp' => '', 'alamat' => ''];
                } else {
                    $error = 'Terjadi kesalahan saat menyimpan data pendaftaran.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Bengkel Siska Maju Motor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen relative overflow-x-hidden py-6">

    <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-purple-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-yellow-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>

    <div class="w-full max-w-4xl bg-white rounded-3xl shadow-2xl flex flex-col md:flex-row overflow-hidden relative z-10 m-4">

        <div class="md:w-5/12 bg-gradient-to-br from-purple-700 to-purple-900 text-white p-10 flex-col justify-center relative overflow-hidden hidden md:flex">
            <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-bl-full"></div>
            <div class="relative z-10">
                <a href="index.php" class="inline-block mb-8 bg-white/20 p-2 rounded-xl backdrop-blur-sm hover:bg-white/30 transition">
                    <i data-lucide="arrow-left" class="w-6 h-6 text-white"></i>
                </a>
                <h2 class="text-3xl font-bold mb-4">Bergabunglah<br>Bersama Kami!</h2>
                <p class="text-purple-100 leading-relaxed text-sm">
                    Buat akun pelanggan untuk memesan suku cadang secara online, melacak pesanan, serta melakukan reservasi jadwal servis tanpa antre di Bengkel Siska Maju Motor.
                </p>
            </div>

            <div class="mt-auto relative z-10 pt-10">
                <p class="text-sm text-purple-200">Sudah punya akun?</p>
                <a href="login.php" class="inline-flex mt-2 font-bold text-yellow-400 hover:text-yellow-300 transition items-center gap-2">
                    Masuk ke Akun <i data-lucide="arrow-right-circle" class="w-5 h-5"></i>
                </a>
            </div>
        </div>

        <div class="md:w-7/12 p-8 md:p-10">
            <div class="md:hidden flex justify-between items-center mb-6">
                <a href="index.php" class="text-gray-500 hover:text-purple-600"><i data-lucide="arrow-left"></i></a>
                <a href="login.php" class="text-sm font-bold text-purple-600">Masuk Akun</a>
            </div>

            <div class="mb-6 text-center md:text-left">
                <h1 class="text-2xl font-bold text-gray-800">Daftar Akun Baru</h1>
                <p class="text-gray-500 text-sm mt-1">Lengkapi data diri Anda dengan benar.</p>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-50 text-red-600 p-4 rounded-xl text-sm mb-5 border border-red-200 flex gap-3 items-start">
                    <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0"></i>
                    <p><?= e($error) ?></p>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="bg-green-50 text-green-700 p-4 rounded-xl text-sm mb-5 border border-green-200 flex gap-3 items-start">
                    <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0"></i>
                    <div>
                        <p><?= e($success) ?></p>
                        <a href="login.php" class="inline-block mt-2 font-bold underline">Klik di sini untuk Masuk &rarr;</a>
                    </div>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-4" id="registerForm" novalidate>
                <?= csrf_field() ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="reg_nama" class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                        <input id="reg_nama" type="text" name="nama" value="<?= e($old['nama']) ?>" required minlength="3" placeholder="Nama lengkap" class="w-full bg-gray-50 border border-gray-200 text-gray-800 px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition text-sm">
                    </div>
                    <div>
                        <label for="reg_telp" class="block text-sm font-semibold text-gray-700 mb-1">No. WhatsApp/Telp</label>
                        <input id="reg_telp" type="tel" name="telp" value="<?= e($old['telp']) ?>" required placeholder="0812xxxxxxxx" class="w-full bg-gray-50 border border-gray-200 text-gray-800 px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition text-sm">
                    </div>
                </div>

                <div>
                    <label for="reg_email" class="block text-sm font-semibold text-gray-700 mb-1">Alamat Email</label>
                    <input id="reg_email" type="email" name="email" value="<?= e($old['email']) ?>" required placeholder="email@contoh.com" class="w-full bg-gray-50 border border-gray-200 text-gray-800 px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition text-sm">
                </div>

                <div>
                    <label for="reg_password" class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                    <input id="reg_password" type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full bg-gray-50 border border-gray-200 text-gray-800 px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition text-sm">
                </div>

                <div>
                    <label for="reg_alamat" class="block text-sm font-semibold text-gray-700 mb-1">Alamat Lengkap Pengiriman</label>
                    <textarea id="reg_alamat" name="alamat" rows="3" required minlength="10" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kota..." class="w-full bg-gray-50 border border-gray-200 text-gray-800 p-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition text-sm"><?= e($old['alamat']) ?></textarea>
                </div>

                <p id="regClientError" class="hidden text-xs text-red-600 font-semibold"></p>

                <button type="submit" class="w-full bg-purple-700 hover:bg-purple-800 text-white font-bold py-3 rounded-xl transition shadow-lg mt-2">
                    Buat Akun Sekarang
                </button>
            </form>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
    <script>
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const nama = document.getElementById('reg_nama').value.trim();
            const telp = document.getElementById('reg_telp').value.replace(/[^0-9+]/g, '');
            const email = document.getElementById('reg_email').value.trim();
            const pass = document.getElementById('reg_password').value;
            const alamat = document.getElementById('reg_alamat').value.trim();
            const errEl = document.getElementById('regClientError');

            let msg = '';
            if (nama.length < 3) msg = 'Nama lengkap minimal 3 karakter.';
            else if (!/^(08|62|\+62)[0-9]{8,13}$/.test(telp)) msg = 'Nomor WhatsApp harus diawali 08 atau 62 (10-15 digit).';
            else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) msg = 'Format alamat email tidak valid.';
            else if (pass.length < 6) msg = 'Password minimal 6 karakter.';
            else if (alamat.length < 10) msg = 'Alamat lengkap minimal 10 karakter.';

            if (msg) {
                e.preventDefault();
                errEl.textContent = msg;
                errEl.classList.remove('hidden');
            } else {
                errEl.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
