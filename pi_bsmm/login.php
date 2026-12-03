<?php
require_once 'config/koneksi.php';
require_once 'includes/helpers.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
$emailValue = '';
$authFlash = get_flash('auth');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $emailValue = $email;

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Format alamat email tidak valid!';
        } elseif ($password === '') {
            $error = 'Password wajib diisi!';
        } else {
            $stmt = $pdo->prepare('SELECT id, nama_lengkap, password FROM customers WHERE email = ? LIMIT 1');
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['customer_id'] = (int)$user['id'];
                $_SESSION['customer_name'] = $user['nama_lengkap'];

                $target = 'index.php';
                if (!empty($_SESSION['redirect_after_login'])) {
                    $target = safe_redirect_target($_SESSION['redirect_after_login'], 'index.php');
                    unset($_SESSION['redirect_after_login']);
                }
                header('Location: ' . $target);
                exit;
            } else {
                $error = 'Email atau password yang Anda masukkan tidak sesuai!';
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
    <title>Masuk Pelanggan - Bengkel Siska Maju Motor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen relative overflow-hidden">

    <div class="absolute top-[-10%] right-[-10%] w-96 h-96 bg-purple-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute bottom-[-10%] left-[-10%] w-96 h-96 bg-yellow-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>

    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden relative z-10 m-4 p-8 sm:p-10">

        <div class="text-center mb-8">
            <a href="index.php" class="inline-block mb-4 hover:scale-105 transition transform">
                <img src="assets/img/logo_web.png" alt="Siska Maju Motor" class="h-12 w-auto mx-auto">
            </a>
            <h1 class="text-2xl font-bold text-gray-800">Selamat Datang Kembali</h1>
            <p class="text-gray-500 text-sm mt-2">Masuk ke akun pelanggan untuk pemesanan suku cadang &amp; reservasi servis.</p>
        </div>

        <?php if ($authFlash): ?>
            <div class="bg-yellow-50 text-yellow-800 p-4 rounded-xl text-sm mb-6 border border-yellow-200 flex gap-3 items-start">
                <i data-lucide="info" class="w-5 h-5 flex-shrink-0"></i>
                <p><?= e($authFlash['message']) ?></p>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="bg-red-50 text-red-600 p-4 rounded-xl text-sm mb-6 border border-red-200 flex gap-3 items-start">
                <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0"></i>
                <p><?= e($error) ?></p>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-5" id="loginForm" novalidate>
            <?= csrf_field() ?>
            <div>
                <label for="login_email" class="block text-sm font-semibold text-gray-700 mb-1">Alamat Email</label>
                <div class="relative">
                    <i data-lucide="mail" class="absolute left-3 top-3 w-5 h-5 text-gray-400"></i>
                    <input id="login_email" type="email" name="email" value="<?= e($emailValue) ?>" required placeholder="email@contoh.com" class="w-full bg-gray-50 border border-gray-200 text-gray-800 pl-10 pr-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition text-sm">
                </div>
            </div>

            <div>
                <label for="login_password" class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                <div class="relative">
                    <i data-lucide="lock" class="absolute left-3 top-3 w-5 h-5 text-gray-400"></i>
                    <input id="login_password" type="password" name="password" required minlength="6" placeholder="••••••••" class="w-full bg-gray-50 border border-gray-200 text-gray-800 pl-10 pr-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition text-sm">
                </div>
            </div>

            <p id="loginClientError" class="hidden text-xs text-red-600 font-semibold"></p>

            <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-purple-800 hover:from-purple-700 hover:to-purple-900 text-white font-bold py-3.5 rounded-xl transition shadow-lg flex items-center justify-center gap-2">
                Masuk <i data-lucide="log-in" class="w-5 h-5"></i>
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-sm text-gray-600">
                Belum punya akun?
                <a href="register.php" class="font-bold text-purple-700 hover:text-purple-900 transition underline">Daftar sekarang</a>
            </p>
            <div class="mt-6">
                <a href="index.php" class="text-xs text-gray-500 hover:text-gray-700 inline-flex items-center justify-center gap-1 transition">
                    <i data-lucide="arrow-left" class="w-3 h-3"></i> Kembali ke Beranda
                </a>
            </div>
        </div>

    </div>

    <script src="assets/js/main.js"></script>
    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('login_email').value.trim();
            const pass = document.getElementById('login_password').value;
            const errEl = document.getElementById('loginClientError');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailRegex.test(email)) {
                e.preventDefault();
                errEl.textContent = 'Mohon masukkan alamat email yang valid.';
                errEl.classList.remove('hidden');
                return;
            }
            if (pass.length < 1) {
                e.preventDefault();
                errEl.textContent = 'Password tidak boleh kosong.';
                errEl.classList.remove('hidden');
                return;
            }
            errEl.classList.add('hidden');
        });
    </script>
</body>
</html>
