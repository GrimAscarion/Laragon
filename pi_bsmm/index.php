<?php
$page_title = 'Beranda - Bengkel Siska Maju Motor';
require_once 'includes/header.php';

$ws = workshop_info();
$flash = get_flash('keranjang');

$stmt_products = $pdo->query('
    SELECT s.*, c.name AS cat_name
    FROM spareparts s
    LEFT JOIN categories c ON s.category_id = c.id
    ORDER BY s.id DESC
    LIMIT 12
');
$products = $stmt_products->fetchAll();

$stmt_categories = $pdo->query('
    SELECT c.id, c.name, COUNT(s.id) AS total_item
    FROM categories c
    LEFT JOIN spareparts s ON s.category_id = c.id
    GROUP BY c.id, c.name
    ORDER BY total_item DESC, c.name ASC
    LIMIT 6
');
$categories = $stmt_categories->fetchAll();

$total_sparepart = (int)$pdo->query('SELECT COUNT(*) FROM spareparts')->fetchColumn();
?>

<main class="flex-grow container mx-auto px-4 py-8">

    <?php if ($flash): ?>
        <div id="alert-flash" class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3"><i data-lucide="check-circle" class="w-5 h-5"></i> <?= e($flash['message']) ?></div>
            <button type="button" onclick="this.parentElement.remove()"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
    <?php endif; ?>

    <!-- Hero Section: Profil Bengkel + CTA Katalog & Booking Servis -->
    <section class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-10">
        <div class="grid grid-cols-1 lg:grid-cols-2">
            <div class="p-8 md:p-12 flex flex-col justify-center">
                <span class="bg-yellow-100 text-yellow-800 text-xs md:text-sm font-bold px-3.5 py-1.5 rounded-full w-max mb-4 inline-flex items-center gap-1.5">
                    <i data-lucide="wrench" class="w-4 h-4"></i> Servis Terjadwal &amp; Suku Cadang Original
                </span>
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4 leading-tight">
                    Solusi Perawatan Motor <br><span class="text-purple-700"><?= e($ws['nama']) ?></span>
                </h1>
                <p class="text-gray-600 mb-6 text-base md:text-lg leading-relaxed">
                    Cek stok <strong><?= $total_sparepart ?>+ jenis suku cadang</strong> secara <em>real-time</em>, pesan online tanpa harus datang mengecek fisik, dan jadwalkan servis motor Anda untuk menghindari antrean di bengkel.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="katalog.php" class="bg-purple-700 hover:bg-purple-800 text-white px-6 py-3 rounded-xl font-bold transition shadow-lg inline-flex items-center gap-2 text-sm md:text-base">
                        <i data-lucide="shopping-bag" class="w-5 h-5"></i> Belanja Suku Cadang
                    </a>
                    <a href="booking_servis.php" class="bg-yellow-400 hover:bg-yellow-500 text-yellow-950 px-6 py-3 rounded-xl font-bold transition shadow-md inline-flex items-center gap-2 text-sm md:text-base">
                        <i data-lucide="calendar-check" class="w-5 h-5"></i> Booking Jadwal Servis
                    </a>
                </div>
            </div>
            <div class="relative min-h-[260px] lg:min-h-[380px]">
                <img src="assets/img/dashboard.png" alt="Layanan Bengkel Siska Maju Motor" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t lg:bg-gradient-to-r from-white via-white/20 to-transparent"></div>
            </div>
        </div>
    </section>

    <!-- Keunggulan & Profil Singkat Bengkel -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-12">
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex items-start gap-4">
            <div class="bg-purple-100 text-purple-700 p-3 rounded-xl flex-shrink-0">
                <i data-lucide="database" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-900 mb-1">Stok Real-Time Terintegrasi</h3>
                <p class="text-sm text-gray-600">Jumlah stok suku cadang terhubung langsung dengan inventori bengkel sehingga akurat saat dipesan.</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex items-start gap-4">
            <div class="bg-yellow-100 text-yellow-800 p-3 rounded-xl flex-shrink-0">
                <i data-lucide="calendar-clock" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-900 mb-1">Reservasi Servis Bebas Antre</h3>
                <p class="text-sm text-gray-600">Pilih tanggal, jam kedatangan, dan jenis perawatan sesuai kebutuhan kendaraan Anda.</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex items-start gap-4">
            <div class="bg-green-100 text-green-700 p-3 rounded-xl flex-shrink-0">
                <i data-lucide="map-pin" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-900 mb-1">Lokasi Strategis Tajur Halang</h3>
                <p class="text-sm text-gray-600"><?= e($ws['jam_buka']) ?> di Jl. Raya Kalisuren No. 2, Kab. Bogor.</p>
            </div>
        </div>
    </section>

    <div class="flex flex-col lg:flex-row gap-8">
        <div class="lg:w-3/4">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                    <i data-lucide="package" class="text-purple-600"></i> Etalase Suku Cadang Terbaru
                </h2>
                <a href="katalog.php" class="text-sm font-bold text-purple-700 hover:underline flex items-center gap-1">
                    Semua Produk <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                <?php foreach ($products as $product):
                    $img = resolve_image_url($product['image_url']);
                    $nama_produk = $product['spek'] . ' (' . $product['merk_tipe_motor'] . ')';
                    $is_habis = (int)$product['stok'] <= 0;
                ?>
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 group flex flex-col h-full relative">
                    <div class="absolute top-3 left-3 z-10 flex flex-col gap-1">
                        <span class="bg-purple-100 text-purple-800 text-[10px] font-bold px-2 py-0.5 rounded shadow-sm w-max">
                            <?= e($product['cat_name'] ?: 'Umum') ?>
                        </span>
                        <?php if ($is_habis): ?>
                            <span class="bg-gray-800 text-white text-[10px] font-bold px-2 py-0.5 rounded shadow-sm w-max">STOK HABIS</span>
                        <?php endif; ?>
                    </div>

                    <div class="bg-gray-100 rounded-xl aspect-square mb-4 overflow-hidden relative">
                        <img src="<?= e($img) ?>" alt="<?= e($nama_produk) ?>" loading="lazy" class="w-full h-full object-cover <?= $is_habis ? 'grayscale opacity-60' : 'group-hover:scale-105' ?> transition duration-500">
                    </div>

                    <div class="flex-grow flex flex-col">
                        <h3 class="font-semibold <?= $is_habis ? 'text-gray-400' : 'text-gray-800' ?> text-sm line-clamp-2 mb-1"><?= e($nama_produk) ?></h3>
                        <p class="text-xs text-gray-500 mb-2">Stok: <?= (int)$product['stok'] ?></p>
                        <p class="<?= $is_habis ? 'text-gray-400' : 'text-purple-700' ?> font-bold text-lg mt-auto"><?= format_rupiah($product['harga_jual']) ?></p>
                    </div>

                    <div class="mt-4">
                        <?php if ($is_habis): ?>
                            <button type="button" disabled class="w-full border border-gray-200 text-gray-400 bg-gray-50 font-semibold py-2 rounded-xl cursor-not-allowed text-sm">Stok Kosong</button>
                        <?php else: ?>
                            <form action="keranjang_aksi.php" method="POST">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                                <input type="hidden" name="redirect" value="index.php">
                                <button type="submit" class="w-full border-2 border-purple-600 text-purple-700 hover:bg-purple-600 hover:text-white font-semibold py-2 rounded-xl transition flex items-center justify-center gap-2 text-sm">
                                    <i data-lucide="shopping-cart" class="w-4 h-4"></i> Keranjang
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-8 flex justify-center">
                <a href="katalog.php" class="bg-yellow-400 hover:bg-yellow-500 text-yellow-950 font-bold py-3 px-8 rounded-full shadow-lg transition-transform hover:scale-105 flex items-center gap-2">
                    Lihat Semua Katalog Suku Cadang <i data-lucide="layout-grid" class="w-5 h-5"></i>
                </a>
            </div>
        </div>

        <aside class="lg:w-1/4 space-y-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 sticky top-24">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i data-lucide="list" class="w-5 h-5 text-purple-600"></i> Kategori Populer
                </h3>
                <div class="space-y-2.5">
                    <?php foreach ($categories as $cat): ?>
                        <a href="katalog.php?kategori=<?= (int)$cat['id'] ?>" class="flex items-center justify-between w-full bg-gray-50 hover:bg-purple-50 hover:text-purple-800 text-gray-700 px-4 py-3 rounded-xl font-medium transition text-sm border border-gray-100">
                            <span><?= e($cat['name']) ?></span>
                            <span class="text-xs bg-white px-2 py-0.5 rounded-full text-gray-500 border border-gray-200"><?= (int)$cat['total_item'] ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>

                <div class="mt-6 bg-gradient-to-br from-purple-700 to-purple-900 rounded-2xl p-5 text-white">
                    <h4 class="font-bold text-base mb-1">Butuh Servis Motor?</h4>
                    <p class="text-xs text-purple-100 mb-4">Booking jadwal servis online sekarang agar langsung ditangani mekanik kami.</p>
                    <a href="booking_servis.php" class="block w-full text-center bg-yellow-400 hover:bg-yellow-300 text-yellow-950 font-bold py-2.5 rounded-xl text-sm transition">
                        Reservasi Sekarang
                    </a>
                </div>
            </div>
        </aside>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
