<?php
$page_title = 'Promo & Voucher - Bengkel Siska Maju Motor';
require_once 'includes/header.php';

$promos = $pdo->query('SELECT * FROM promos WHERE is_active = 1 AND berlaku_hingga >= NOW() ORDER BY id ASC')->fetchAll();

// Ambil produk unggulan nyata dari database spareparts (stok > 0)
$featured_products = $pdo->query('
    SELECT s.*, c.name AS cat_name
    FROM spareparts s
    LEFT JOIN categories c ON s.category_id = c.id
    WHERE s.stok > 0
    ORDER BY s.harga_jual DESC
    LIMIT 4
')->fetchAll();
?>

<main class="flex-grow">
    <section class="relative bg-gradient-to-br from-red-600 via-pink-600 to-purple-800 animate-bg-pan py-16 lg:py-20 overflow-hidden shadow-inner">
        <div class="container mx-auto px-4 relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="md:w-1/2 text-center md:text-left">
                <span class="inline-block py-1 px-3 rounded-full bg-yellow-400 text-red-900 text-xs font-bold uppercase tracking-wider mb-4 shadow-sm animate-pulse">
                    Penawaran Terbatas
                </span>
                <h1 class="text-4xl md:text-5xl font-black text-white mb-4 leading-tight drop-shadow-md">
                    PROMO HEMAT <br><span class="text-yellow-300">SISKA MAJU MOTOR</span>
                </h1>
                <p class="text-base md:text-lg text-white/90 mb-8 max-w-lg mx-auto md:mx-0 font-medium">
                    Gunakan kode voucher resmi di halaman checkout untuk mendapatkan potongan harga suku cadang secara otomatis.
                </p>
                <a href="#daftar-voucher" class="bg-white text-red-600 hover:bg-gray-100 font-bold py-3 px-7 rounded-full shadow-lg transition-transform transform hover:-translate-y-0.5 inline-flex items-center gap-2">
                    Lihat Voucher Aktif <i data-lucide="arrow-down-circle" class="w-5 h-5"></i>
                </a>
            </div>

            <div class="md:w-1/2 flex justify-center">
                <div class="bg-white p-6 rounded-2xl shadow-2xl w-full max-w-sm border-l-8 border-yellow-400 relative">
                    <div class="absolute -top-3 -right-3 bg-red-500 text-white px-3 py-1 rounded-full font-bold text-sm shadow-md">
                        HEMAT 15%
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">MEGA PROMO ONLINE</h2>
                    <p class="text-gray-600 mb-4 text-sm">Diskon 15% hingga Rp 30.000 untuk transaksi suku cadang online (min. belanja Rp 75.000).</p>
                    <div class="bg-gray-100 border border-dashed border-gray-400 p-3 rounded text-center mb-3">
                        <span class="font-mono text-xl font-bold text-purple-700 tracking-widest">MEGASISKA</span>
                    </div>
                    <p class="text-xs text-center text-red-600 font-semibold">Berakhir hari ini dalam <span id="hero-countdown">...</span></p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-12 bg-white border-b border-gray-100">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                <div class="flex items-center gap-3">
                    <div class="bg-red-100 p-3 rounded-xl text-red-600">
                        <i data-lucide="zap" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Rekomendasi <span class="text-red-600">Suku Cadang Pilihan</span></h2>
                        <p class="text-gray-500 text-sm">Stok asli dari inventori bengkel — siap dipesan dan digabung dengan voucher promo.</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 bg-gray-900 p-2.5 rounded-lg text-white font-mono text-lg shadow-inner">
                    <div class="bg-gray-800 px-2 py-1 rounded" id="fs-hours">00</div><span class="text-gray-400">:</span>
                    <div class="bg-gray-800 px-2 py-1 rounded" id="fs-minutes">00</div><span class="text-gray-400">:</span>
                    <div class="bg-red-600 px-2 py-1 rounded" id="fs-seconds">00</div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($featured_products as $fs):
                    $img = resolve_image_url($fs['image_url']);
                    $judul = $fs['spek'] . ' (' . $fs['merk_tipe_motor'] . ')';
                    $pct = min(100, max(10, ((int)$fs['stok'] / 30) * 100));
                ?>
                <div class="bg-white border border-gray-200 rounded-2xl p-4 hover:shadow-xl transition-shadow relative overflow-hidden group flex flex-col">
                    <span class="absolute top-3 left-3 bg-purple-700 text-white text-[10px] font-bold px-2.5 py-1 rounded-full z-10 shadow-sm">
                        <?= e($fs['cat_name'] ?: 'Sparepart') ?>
                    </span>

                    <div class="bg-gray-50 rounded-xl mb-4 p-2 relative aspect-square overflow-hidden">
                        <img src="<?= e($img) ?>" alt="<?= e($judul) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    </div>

                    <h3 class="font-semibold text-gray-800 text-sm line-clamp-2 mb-2"><?= e($judul) ?></h3>

                    <div class="mb-3 mt-auto">
                        <span class="text-xl font-bold text-purple-700"><?= format_rupiah($fs['harga_jual']) ?></span>
                    </div>

                    <div class="mb-4">
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-gray-500">Sisa Stok</span>
                            <span class="font-bold text-gray-800"><?= (int)$fs['stok'] ?> pcs</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-purple-600 h-2 rounded-full" style="width: <?= (int)$pct ?>%"></div>
                        </div>
                    </div>

                    <form action="keranjang_aksi.php" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="id" value="<?= (int)$fs['id'] ?>">
                        <input type="hidden" name="redirect" value="promo.php">
                        <button type="submit" class="w-full bg-gray-900 hover:bg-purple-700 text-white font-bold py-2.5 rounded-xl transition-colors flex justify-center items-center gap-2 text-sm shadow-md">
                            <i data-lucide="shopping-cart" class="w-4 h-4"></i> Masukkan Keranjang
                        </button>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="daftar-voucher" class="py-14 container mx-auto px-4">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-gray-800 mb-3">Voucher &amp; Diskon Aktif</h2>
            <p class="text-gray-500 max-w-2xl mx-auto text-sm md:text-base">Salin kode voucher di bawah ini dan masukkan pada kolom Kode Voucher di halaman Checkout.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($promos as $promo): ?>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col hover:shadow-lg transition-shadow">
                <div class="h-36 relative">
                    <img src="<?= e(resolve_image_url($promo['gambar'])) ?>" alt="<?= e($promo['judul']) ?>" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 to-transparent"></div>
                    <div class="absolute bottom-3 left-4 right-4">
                        <span class="bg-yellow-400 text-gray-900 text-[10px] font-extrabold px-2 py-0.5 rounded uppercase tracking-wider mb-1.5 inline-block">
                            <?= e($promo['badge_diskon']) ?>
                        </span>
                        <h3 class="text-white font-bold text-base leading-tight"><?= e($promo['judul']) ?></h3>
                    </div>
                </div>

                <div class="p-5 flex-grow flex flex-col">
                    <p class="text-gray-600 text-xs leading-relaxed mb-4 flex-grow"><?= e($promo['deskripsi']) ?></p>

                    <div class="flex items-center gap-2 text-xs text-red-600 font-medium mb-4 bg-red-50 p-2 rounded-lg">
                        <i data-lucide="clock" class="w-4 h-4 flex-shrink-0"></i>
                        <span>Berakhir: <span class="promo-timer" data-end="<?= e($promo['berlaku_hingga']) ?>">Menghitung...</span></span>
                    </div>

                    <div class="mt-auto">
                        <p class="text-[11px] font-semibold text-gray-500 mb-1 uppercase tracking-wide">Kode Voucher</p>
                        <div class="flex">
                            <input type="text" value="<?= e($promo['kode_voucher']) ?>" readonly id="code-<?= (int)$promo['id'] ?>" class="w-full bg-gray-50 border border-gray-200 border-r-0 rounded-l-lg px-3 py-2 text-gray-800 font-mono font-bold tracking-wider text-center text-sm focus:outline-none">
                            <button type="button" onclick="copyCode('code-<?= (int)$promo['id'] ?>', this)" class="bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 px-3 rounded-r-lg font-semibold text-xs transition-colors flex items-center gap-1">
                                <i data-lucide="copy" class="w-3.5 h-3.5"></i> <span class="copy-text">Salin</span>
                            </button>
                        </div>

                        <a href="katalog.php" class="mt-3 block w-full text-center text-xs bg-purple-50 hover:bg-purple-100 text-purple-700 font-bold py-2.5 rounded-lg transition border border-purple-200">
                            Belanja Sekarang
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-12 bg-blue-50 border border-blue-100 rounded-2xl p-6 md:p-8">
            <h4 class="font-bold text-blue-900 mb-3 flex items-center gap-2">
                <i data-lucide="info" class="w-5 h-5"></i> Syarat &amp; Ketentuan Promo
            </h4>
            <ul class="list-disc list-inside text-sm text-blue-800/90 space-y-1.5">
                <li>Satu transaksi pemesanan hanya dapat menggunakan satu kode voucher promo.</li>
                <li>Potongan harga dihitung otomatis sesuai minimal belanja masing-masing voucher.</li>
                <li>Voucher berlaku khusus untuk pemesanan online melalui website Bengkel Siska Maju Motor.</li>
            </ul>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>
