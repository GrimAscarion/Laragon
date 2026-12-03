<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/helpers.php';

$current_page = basename($_SERVER['PHP_SELF']);
$page_title = $page_title ?? 'Bengkel Siska Maju Motor - Layanan Pelanggan & Suku Cadang';
$cart_count = is_logged_in() ? get_cart_count($pdo, (int)$_SESSION['customer_id']) : 0;

$nav_items = [
    'index.php'          => 'Beranda',
    'katalog.php'        => 'Katalog',
    'booking_servis.php' => 'Booking Servis',
    'promo.php'          => 'Promo',
    'kontak.php'         => 'Kontak Kami',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-gray-50 flex flex-col min-h-screen text-gray-800">

    <?php if ($current_page === 'index.php' && file_exists(__DIR__ . '/../assets/video/intro_index.mp4')): ?>
    <div id="intro-overlay" class="fixed inset-0 z-[100] bg-black flex items-center justify-center transition-opacity duration-1000">
        <video id="intro-video" class="w-full h-full object-cover" autoplay muted playsinline>
            <source src="assets/video/intro_index.mp4" type="video/mp4">
        </video>
        <button type="button" id="skip-intro-btn" class="absolute bottom-6 right-6 bg-white/20 hover:bg-white/30 backdrop-blur-md text-white text-xs font-bold px-4 py-2 rounded-full border border-white/30 transition">
            Lewati Intro
        </button>
    </div>
    <?php endif; ?>

    <header class="bg-gradient-to-r from-purple-700 via-yellow-400 to-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3.5 flex items-center justify-between gap-4">

            <a href="index.php" class="bg-white px-3 py-1.5 rounded-xl shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5 inline-flex items-center gap-2 cursor-pointer flex-shrink-0">
                <img src="assets/img/logo_web.png" alt="Logo Siska Maju Motor" class="h-9 md:h-11 w-auto object-contain">
            </a>

            <nav class="hidden lg:flex gap-6 font-semibold items-center">
                <?php foreach ($nav_items as $url => $label): ?>
                    <?php if ($current_page === $url): ?>
                        <a href="<?= e($url) ?>" class="relative py-1 text-purple-900 font-extrabold after:content-[''] after:absolute after:w-full after:h-[3px] after:bg-purple-900 after:bottom-0 after:left-0 after:rounded-full">
                            <?= e($label) ?>
                        </a>
                    <?php else: ?>
                        <a href="<?= e($url) ?>" class="relative py-1 text-gray-800 hover:text-purple-900 after:content-[''] after:absolute after:w-full after:scale-x-0 after:h-[3px] after:bg-purple-700 after:bottom-0 after:left-0 after:origin-bottom-right after:transition-transform after:duration-300 hover:after:scale-x-100 hover:after:origin-bottom-left after:rounded-full">
                            <?= e($label) ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>

                <div class="ml-2 flex items-center gap-2.5 border-l-2 border-gray-300 pl-5">
                    <?php if (is_logged_in()): ?>
                        <a href="profil_akun.php?tab=keranjang" title="Keranjang Belanja" class="relative flex items-center justify-center bg-white text-purple-800 p-2.5 rounded-full hover:bg-purple-50 hover:shadow-md transition border border-purple-200">
                            <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                            <?php if ($cart_count > 0): ?>
                                <span class="absolute -top-1.5 -right-1.5 bg-red-600 text-white text-[10px] font-extrabold min-w-[18px] h-[18px] px-1 rounded-full flex items-center justify-center shadow"><?= $cart_count ?></span>
                            <?php endif; ?>
                        </a>
                        <a href="profil_akun.php" class="flex items-center gap-2 bg-purple-100 text-purple-800 px-4 py-2 rounded-full hover:bg-purple-200 hover:shadow-md transition font-bold text-sm">
                            <i data-lucide="user" class="w-4 h-4"></i>
                            <span class="max-w-[120px] truncate"><?= e($_SESSION['customer_name'] ?? 'Profil Akun') ?></span>
                        </a>
                        <form action="logout.php" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin keluar?')">
                            <?= csrf_field() ?>
                            <button type="submit" title="Keluar" class="flex items-center gap-1.5 bg-red-100 text-red-600 p-2.5 rounded-full hover:bg-red-600 hover:text-white transition font-bold text-sm shadow-sm">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="login.php" class="bg-white text-purple-800 border border-purple-300 hover:bg-purple-50 px-4 py-2 rounded-full font-bold text-sm transition shadow-sm">
                            Masuk
                        </a>
                        <a href="register.php" class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded-full font-bold text-sm transition shadow-md">
                            Daftar
                        </a>
                    <?php endif; ?>
                </div>
            </nav>

            <div class="lg:hidden flex items-center gap-2.5 text-gray-800">
                <?php if (is_logged_in()): ?>
                    <a href="profil_akun.php?tab=keranjang" aria-label="Keranjang" class="relative text-purple-800 bg-white p-2 rounded-full shadow-sm border border-purple-200">
                        <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                        <?php if ($cart_count > 0): ?>
                            <span class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px] font-bold min-w-[16px] h-[16px] px-1 rounded-full flex items-center justify-center"><?= $cart_count ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="profil_akun.php" aria-label="Profil Akun" class="text-purple-700 bg-purple-100 p-2 rounded-full">
                        <i data-lucide="user" class="w-5 h-5"></i>
                    </a>
                <?php else: ?>
                    <a href="login.php" class="bg-purple-700 text-white px-3.5 py-1.5 rounded-full text-xs font-bold shadow">Masuk</a>
                <?php endif; ?>
                <button type="button" id="mobileMenuBtn" aria-label="Buka Menu" aria-expanded="false" class="bg-white/90 hover:bg-white p-2 rounded-xl border border-gray-200 shadow-sm">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Drawer -->
        <div id="mobileMenu" class="hidden lg:hidden bg-white border-t border-gray-200 shadow-lg">
            <div class="container mx-auto px-4 py-4 flex flex-col gap-2">
                <?php foreach ($nav_items as $url => $label): ?>
                    <a href="<?= e($url) ?>" class="px-4 py-2.5 rounded-xl font-semibold text-sm <?= $current_page === $url ? 'bg-purple-100 text-purple-800 font-bold' : 'text-gray-700 hover:bg-gray-100' ?>">
                        <?= e($label) ?>
                    </a>
                <?php endforeach; ?>
                <hr class="my-1 border-gray-100">
                <?php if (is_logged_in()): ?>
                    <a href="profil_akun.php?tab=booking" class="px-4 py-2.5 rounded-xl font-semibold text-sm text-gray-700 hover:bg-gray-100 flex items-center gap-2">
                        <i data-lucide="calendar-check" class="w-4 h-4 text-purple-600"></i> Jadwal Servis Saya
                    </a>
                    <a href="profil_akun.php?tab=pesanan" class="px-4 py-2.5 rounded-xl font-semibold text-sm text-gray-700 hover:bg-gray-100 flex items-center gap-2">
                        <i data-lucide="package" class="w-4 h-4 text-purple-600"></i> Pesanan Saya
                    </a>
                    <form action="logout.php" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin keluar?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="w-full text-left px-4 py-2.5 rounded-xl font-semibold text-sm text-red-600 hover:bg-red-50 flex items-center gap-2">
                            <i data-lucide="log-out" class="w-4 h-4"></i> Keluar Akun
                        </button>
                    </form>
                <?php else: ?>
                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <a href="login.php" class="text-center border border-purple-600 text-purple-700 font-bold py-2.5 rounded-xl text-sm">Masuk</a>
                        <a href="register.php" class="text-center bg-purple-700 text-white font-bold py-2.5 rounded-xl text-sm">Daftar</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>
