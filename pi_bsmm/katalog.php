<?php
$page_title = 'Katalog Suku Cadang - Bengkel Siska Maju Motor';
require_once 'includes/header.php';

$flash = get_flash('keranjang');
$selected_cat = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;
$initial_search = trim($_GET['q'] ?? '');

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();

$stmt_products = $pdo->query('
    SELECT s.*, c.name AS cat_name
    FROM spareparts s
    LEFT JOIN categories c ON s.category_id = c.id
    ORDER BY s.stok > 0 DESC, s.id DESC
');
$products = $stmt_products->fetchAll();
$total_produk = count($products);
?>

<main class="flex-grow container mx-auto px-4 py-8">

    <?php if ($flash): ?>
        <?php
            $alertClass = ($flash['type'] ?? 'success') === 'error'
                ? 'bg-red-50 border-red-200 text-red-700'
                : (($flash['type'] ?? 'success') === 'warning'
                    ? 'bg-yellow-50 border-yellow-200 text-yellow-800'
                    : 'bg-green-50 border-green-200 text-green-700');
        ?>
        <div id="alert-keranjang" class="mb-6 border px-4 py-3 rounded-xl flex items-center justify-between shadow-sm <?= $alertClass ?>">
            <div class="flex items-center gap-3">
                <i data-lucide="info" class="w-5 h-5 flex-shrink-0"></i>
                <span><?= e($flash['message']) ?></span>
            </div>
            <button type="button" onclick="this.parentElement.remove()"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
    <?php endif; ?>

    <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Katalog Suku Cadang</h1>
            <p class="text-gray-500 text-sm flex items-center gap-2">
                <a href="index.php" class="hover:text-purple-600 transition">Beranda</a>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                <span class="text-purple-700 font-medium">Semua Suku Cadang</span>
            </p>
        </div>
        <a href="booking_servis.php" class="inline-flex items-center gap-2 bg-yellow-400 hover:bg-yellow-500 text-yellow-950 font-bold text-sm px-5 py-2.5 rounded-xl shadow-sm transition w-max">
            <i data-lucide="wrench" class="w-4 h-4"></i> Sekalian Booking Servis?
        </a>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        <aside class="lg:w-1/4 flex-shrink-0">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 sticky top-24">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="font-bold text-gray-800 text-lg flex items-center gap-2">
                        <i data-lucide="filter" class="w-5 h-5 text-purple-600"></i> Filter Produk
                    </h2>
                    <button type="button" id="resetFiltersBtn" class="text-xs font-semibold text-purple-600 hover:underline">Reset</button>
                </div>

                <div class="mb-5">
                    <label for="searchInput" class="block text-sm font-semibold text-gray-700 mb-2">Cari Suku Cadang</label>
                    <div class="relative">
                        <input type="text" id="searchInput" value="<?= e($initial_search) ?>" placeholder="Nama barang / tipe motor..." class="w-full bg-gray-50 border border-gray-200 pl-4 pr-9 py-2.5 rounded-xl text-sm outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition">
                        <i data-lucide="search" class="absolute right-3 top-3 w-4 h-4 text-gray-400"></i>
                    </div>
                </div>

                <div class="mb-5">
                    <label for="categorySelect" class="block text-sm font-semibold text-gray-700 mb-2">Kategori Barang</label>
                    <select id="categorySelect" class="w-full bg-gray-50 border border-gray-200 px-3.5 py-2.5 rounded-xl text-sm outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition">
                        <option value="0">Semua Kategori</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int)$cat['id'] ?>" <?= $selected_cat === (int)$cat['id'] ? 'selected' : '' ?>>
                                <?= e($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-2">
                    <span class="block text-sm font-semibold text-gray-700 mb-3">Tipe Motor</span>
                    <div class="flex flex-wrap gap-2" id="quickFilters">
                        <button type="button" class="filter-btn active bg-purple-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition" data-filter="all">Semua</button>
                        <button type="button" class="filter-btn bg-gray-100 text-gray-700 hover:bg-purple-100 hover:text-purple-700 px-3 py-1.5 rounded-lg text-xs font-bold transition" data-filter="matic">Matic</button>
                        <button type="button" class="filter-btn bg-gray-100 text-gray-700 hover:bg-purple-100 hover:text-purple-700 px-3 py-1.5 rounded-lg text-xs font-bold transition" data-filter="bebek">Bebek</button>
                        <button type="button" class="filter-btn bg-gray-100 text-gray-700 hover:bg-purple-100 hover:text-purple-700 px-3 py-1.5 rounded-lg text-xs font-bold transition" data-filter="batangan">Batangan</button>
                        <button type="button" class="filter-btn bg-gray-100 text-gray-700 hover:bg-purple-100 hover:text-purple-700 px-3 py-1.5 rounded-lg text-xs font-bold transition" data-filter="universal">Universal</button>
                    </div>
                </div>
            </div>
        </aside>

        <div class="lg:w-3/4">
            <div class="flex flex-col sm:flex-row items-center justify-between bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 gap-3">
                <p class="text-gray-600 text-sm font-medium">
                    Menampilkan <span id="productCount" class="text-gray-900 font-bold"><?= $total_produk ?></span> produk suku cadang
                </p>
                <span class="text-xs text-gray-400">Data stok tersinkronisasi langsung dengan inventori bengkel</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6" id="productGrid">
                <?php foreach ($products as $product):
                    $img = resolve_image_url($product['image_url']);
                    $nama_produk = $product['spek'] . ' (' . $product['merk_tipe_motor'] . ')';
                    $is_habis = (int)$product['stok'] <= 0;
                    $is_kritis = !$is_habis && (int)$product['stok'] <= (int)$product['min_stok'];
                    $kategori_nama = $product['cat_name'] ?? 'Umum';
                ?>
                <div class="product-card bg-white rounded-2xl p-4 shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 group flex flex-col h-full relative"
                     data-title="<?= e(mb_strtolower($nama_produk)) ?>"
                     data-category-id="<?= (int)$product['category_id'] ?>"
                     data-category="<?= e(mb_strtolower($kategori_nama)) ?>"
                     data-motor="<?= e(mb_strtolower($product['merk_tipe_motor'])) ?>">

                    <div class="absolute top-3 left-3 z-10 flex flex-col gap-1">
                        <span class="bg-purple-100 text-purple-800 text-[10px] font-bold px-2 py-1 rounded shadow-sm border border-purple-200 w-max">
                            <?= e($kategori_nama) ?>
                        </span>
                        <span class="bg-white/95 backdrop-blur-sm text-gray-700 text-[10px] font-bold px-2 py-1 rounded shadow-sm border border-gray-100 w-max max-w-[180px] truncate">
                            <?= e($product['merk_tipe_motor']) ?>
                        </span>
                        <?php if ($is_habis): ?>
                            <span class="bg-gray-800 text-white text-[10px] font-bold px-2 py-1 rounded shadow-sm w-max">STOK HABIS</span>
                        <?php elseif ($is_kritis): ?>
                            <span class="bg-amber-500 text-white text-[10px] font-bold px-2 py-1 rounded shadow-sm w-max">STOK TERBATAS</span>
                        <?php endif; ?>
                    </div>

                    <div class="bg-gray-100 rounded-xl aspect-square mb-4 overflow-hidden relative">
                        <img src="<?= e($img) ?>" alt="<?= e($nama_produk) ?>" loading="lazy" class="w-full h-full object-cover <?= $is_habis ? 'grayscale opacity-60' : 'group-hover:scale-105' ?> transition duration-500">
                    </div>

                    <div class="flex-grow flex flex-col">
                        <h3 class="font-semibold <?= $is_habis ? 'text-gray-400' : 'text-gray-800' ?> text-sm line-clamp-2 mb-1"><?= e($nama_produk) ?></h3>
                        <p class="<?= $is_habis ? 'text-gray-400' : 'text-purple-700' ?> font-bold text-lg mt-auto"><?= format_rupiah($product['harga_jual']) ?></p>
                        <p class="text-xs <?= $is_kritis ? 'text-amber-600 font-semibold' : 'text-gray-500' ?> mt-1">Sisa Stok: <?= (int)$product['stok'] ?> unit</p>
                    </div>

                    <div class="mt-4 pt-4 border-t border-gray-100 grid grid-cols-2 gap-2">
                        <?php if ($is_habis): ?>
                            <button type="button" disabled class="w-full border border-gray-200 text-gray-400 bg-gray-50 text-xs font-bold py-2.5 rounded-lg cursor-not-allowed">Kosong</button>
                            <button type="button" disabled class="w-full bg-gray-200 text-gray-400 text-xs font-bold py-2.5 rounded-lg cursor-not-allowed">Beli Cepat</button>
                        <?php else: ?>
                            <form action="keranjang_aksi.php" method="POST">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                                <input type="hidden" name="redirect" value="katalog.php">
                                <button type="submit" class="w-full border border-purple-200 text-purple-700 hover:bg-purple-50 text-xs font-bold py-2.5 rounded-lg transition flex items-center justify-center gap-1">
                                    <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i> Keranjang
                                </button>
                            </form>
                            <form action="keranjang_aksi.php" method="POST">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                                <input type="hidden" name="redirect" value="profil_akun.php?tab=keranjang">
                                <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold py-2.5 rounded-lg transition flex items-center justify-center gap-1 shadow-sm">
                                    Beli Cepat
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div id="emptyCatalogState" class="hidden bg-white rounded-2xl p-10 text-center border border-gray-100 shadow-sm mt-4">
                <i data-lucide="search-x" class="w-12 h-12 text-gray-300 mx-auto mb-3"></i>
                <h3 class="font-bold text-gray-800 text-lg mb-1">Suku cadang tidak ditemukan</h3>
                <p class="text-sm text-gray-500">Coba ubah kata kunci pencarian atau reset filter kategori dan tipe motor.</p>
            </div>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
