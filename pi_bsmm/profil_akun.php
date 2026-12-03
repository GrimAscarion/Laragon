<?php
require_once 'config/koneksi.php';
require_once 'includes/helpers.php';

$user_id = require_login('profil_akun.php');
$pesan_sukses = '';
$pesan_error = '';

foreach (['keranjang', 'booking'] as $fk) {
    $fl = get_flash($fk);
    if ($fl) {
        if (($fl['type'] ?? 'success') === 'error') {
            $pesan_error = $fl['message'];
        } else {
            $pesan_sukses = $fl['message'];
        }
    }
}

$stmt_user = $pdo->prepare('SELECT * FROM customers WHERE id = ? LIMIT 1');
$stmt_user->execute([$user_id]);
$user = $stmt_user->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $pesan_error = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } elseif (isset($_POST['btn_simpan_biodata'])) {
        $nama = trim($_POST['nama'] ?? '');
        $telp = preg_replace('/[^0-9+]/', '', trim($_POST['telp'] ?? ''));
        $alamat = trim($_POST['alamat'] ?? '');

        if (mb_strlen($nama) < 3) {
            $pesan_error = 'Nama lengkap minimal 3 karakter.';
        } elseif (!preg_match('/^(08|62|\+62)[0-9]{8,13}$/', $telp)) {
            $pesan_error = 'Nomor telepon/WhatsApp harus diawali 08 atau 62 (10-15 digit).';
        } elseif (mb_strlen($alamat) < 10) {
            $pesan_error = 'Alamat pengiriman minimal 10 karakter.';
        } else {
            $stmt = $pdo->prepare('UPDATE customers SET nama_lengkap = ?, no_telp = ?, alamat_lengkap = ? WHERE id = ?');
            if ($stmt->execute([$nama, $telp, $alamat, $user_id])) {
                $pesan_sukses = 'Biodata berhasil diperbarui!';
                $_SESSION['customer_name'] = $nama;
            } else {
                $pesan_error = 'Gagal memperbarui biodata. Silakan coba lagi.';
            }
        }
    } elseif (isset($_POST['btn_selesaikan_pesanan'])) {
        $invoice_selesai = trim($_POST['invoice'] ?? '');
        $stmt_update = $pdo->prepare("UPDATE transaksi SET status = 'Selesai' WHERE invoice = ? AND customer_id = ? AND status != 'Selesai'");
        if ($stmt_update->execute([$invoice_selesai, $user_id]) && $stmt_update->rowCount() > 0) {
            $pesan_sukses = "Pesanan $invoice_selesai telah dikonfirmasi selesai. Terima kasih!";
        }
    } elseif (isset($_POST['btn_batalkan_booking'])) {
        $kode_booking = trim($_POST['kode_booking'] ?? '');
        $stmt_cancel = $pdo->prepare("
            UPDATE booking_servis
            SET status = 'Dibatalkan'
            WHERE kode_booking = ? AND customer_id = ? AND status IN ('Menunggu Konfirmasi', 'Dikonfirmasi')
        ");
        if ($stmt_cancel->execute([$kode_booking, $user_id]) && $stmt_cancel->rowCount() > 0) {
            $pesan_sukses = "Reservasi servis $kode_booking berhasil dibatalkan.";
        } else {
            $pesan_error = 'Reservasi tidak dapat dibatalkan.';
        }
    } elseif (isset($_FILES['file_foto'])) {
        $file = $_FILES['file_foto'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $pesan_error = 'Gagal mengunggah berkas. Pastikan ukuran foto maksimal 2 MB.';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $pesan_error = 'Ukuran foto maksimal 2 MB.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            $allowedMimes = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
            ];
            if (!isset($allowedMimes[$mime])) {
                $pesan_error = 'Format foto harus JPG atau PNG yang valid.';
            } else {
                $target_dir = __DIR__ . '/assets/uploads/';
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0755, true);
                }
                $new_filename = 'profil_' . $user_id . '_' . time() . '.' . $allowedMimes[$mime];
                $target_file = $target_dir . $new_filename;

                if (move_uploaded_file($file['tmp_name'], $target_file)) {
                    // Hapus foto lama jika ada
                    if (!empty($user['foto_profil']) && file_exists($target_dir . $user['foto_profil'])) {
                        @unlink($target_dir . $user['foto_profil']);
                    }
                    $stmt = $pdo->prepare('UPDATE customers SET foto_profil = ? WHERE id = ?');
                    $stmt->execute([$new_filename, $user_id]);
                    $pesan_sukses = 'Foto profil berhasil diperbarui!';
                } else {
                    $pesan_error = 'Terjadi kesalahan saat menyimpan berkas foto.';
                }
            }
        }
    }

    // Muat ulang data user terbaru setelah update
    $stmt_user->execute([$user_id]);
    $user = $stmt_user->fetch();
}

$foto_profil_url = !empty($user['foto_profil']) && file_exists(__DIR__ . '/assets/uploads/' . $user['foto_profil'])
    ? 'assets/uploads/' . $user['foto_profil']
    : 'https://ui-avatars.com/api/?name=' . urlencode($user['nama_lengkap']) . '&background=6b21a8&color=fff&size=150';

$stmt_keranjang = $pdo->prepare('
    SELECT k.id AS cart_id, k.qty, s.id AS prod_id, s.spek, s.merk_tipe_motor, s.harga_jual, s.image_url, s.stok
    FROM keranjang k
    JOIN spareparts s ON k.sparepart_id = s.id
    WHERE k.customer_id = ?
    ORDER BY k.id DESC
');
$stmt_keranjang->execute([$user_id]);
$keranjang_items = $stmt_keranjang->fetchAll();
$total_item_keranjang = count($keranjang_items);
$grand_total = 0;

$stmt_pesanan = $pdo->prepare('
    SELECT t.*,
    (SELECT s.spek FROM transaksi_detail td JOIN spareparts s ON td.sparepart_id = s.id WHERE td.transaksi_id = t.id LIMIT 1) AS barang_utama,
    (SELECT COUNT(id) FROM transaksi_detail WHERE transaksi_id = t.id) AS total_jenis,
    (SELECT COALESCE(SUM(qty), 0) FROM transaksi_detail WHERE transaksi_id = t.id) AS total_barang
    FROM transaksi t
    WHERE t.customer_id = ?
    ORDER BY t.id DESC
');
$stmt_pesanan->execute([$user_id]);
$daftar_pesanan = $stmt_pesanan->fetchAll();

$stmt_booking = $pdo->prepare('
    SELECT b.*, l.nama_layanan, l.estimasi_harga, l.estimasi_durasi
    FROM booking_servis b
    LEFT JOIN layanan_servis l ON b.layanan_id = l.id
    WHERE b.customer_id = ?
    ORDER BY b.id DESC
');
$stmt_booking->execute([$user_id]);
$daftar_booking = $stmt_booking->fetchAll();

$allowed_tabs = ['biodata', 'keranjang', 'pesanan', 'booking'];
$active_tab = in_array($_GET['tab'] ?? 'biodata', $allowed_tabs, true) ? $_GET['tab'] : 'biodata';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil &amp; Aktivitas Akun - Bengkel Siska Maju Motor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="flex flex-col min-h-screen bg-gray-50">

    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-2 text-purple-700 font-bold text-base md:text-lg hover:text-purple-900 transition">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
                <span>Kembali ke Beranda</span>
            </a>
            <img src="assets/img/logo_web.png" alt="Logo Siska Maju Motor" class="h-8 object-contain">
        </div>
    </header>

    <main class="flex-grow container mx-auto px-4 py-8">

        <?php if ($pesan_sukses): ?>
            <div id="alert-box" class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm text-sm">
                <div class="flex items-center gap-3"><i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0"></i> <?= e($pesan_sukses) ?></div>
                <button type="button" onclick="this.parentElement.remove()"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>
        <?php endif; ?>

        <?php if ($pesan_error): ?>
            <div id="alert-box-err" class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm text-sm">
                <div class="flex items-center gap-3"><i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0"></i> <?= e($pesan_error) ?></div>
                <button type="button" onclick="this.parentElement.remove()"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>
        <?php endif; ?>

        <div class="flex flex-col lg:flex-row gap-6">

            <aside class="lg:w-1/4">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden sticky top-24">
                    <div class="p-6 bg-gradient-to-br from-purple-700 to-purple-900 text-white text-center">
                        <div class="relative w-24 h-24 mx-auto mb-3">
                            <img src="<?= e($foto_profil_url) ?>" alt="Foto Profil" class="w-full h-full rounded-full object-cover border-4 border-white/30 shadow-lg">
                        </div>
                        <h1 class="font-bold text-lg truncate"><?= e($user['nama_lengkap']) ?></h1>
                        <p class="text-purple-200 text-xs mt-1">Pelanggan Siska Maju Motor</p>
                    </div>

                    <nav class="flex flex-col py-2">
                        <button type="button" onclick="switchTab('biodata')" id="menu-biodata" class="sidebar-menu w-full flex items-center justify-between px-6 py-3.5 text-left font-semibold text-sm transition <?= $active_tab === 'biodata' ? 'border-l-4 border-purple-700 bg-purple-50 text-purple-700' : 'border-l-4 border-transparent text-gray-600 hover:bg-gray-50' ?>">
                            <span class="flex items-center gap-3"><i data-lucide="user" class="w-4 h-4"></i> Biodata Akun</span>
                        </button>

                        <button type="button" onclick="switchTab('keranjang')" id="menu-keranjang" class="sidebar-menu w-full flex items-center justify-between px-6 py-3.5 text-left font-semibold text-sm transition <?= $active_tab === 'keranjang' ? 'border-l-4 border-purple-700 bg-purple-50 text-purple-700' : 'border-l-4 border-transparent text-gray-600 hover:bg-gray-50' ?>">
                            <span class="flex items-center gap-3"><i data-lucide="shopping-cart" class="w-4 h-4"></i> Keranjang Belanja</span>
                            <?php if ($total_item_keranjang > 0): ?>
                                <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full"><?= $total_item_keranjang ?></span>
                            <?php endif; ?>
                        </button>

                        <button type="button" onclick="switchTab('pesanan')" id="menu-pesanan" class="sidebar-menu w-full flex items-center justify-between px-6 py-3.5 text-left font-semibold text-sm transition <?= $active_tab === 'pesanan' ? 'border-l-4 border-purple-700 bg-purple-50 text-purple-700' : 'border-l-4 border-transparent text-gray-600 hover:bg-gray-50' ?>">
                            <span class="flex items-center gap-3"><i data-lucide="package" class="w-4 h-4"></i> Pesanan Saya</span>
                            <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-0.5 rounded-full"><?= count($daftar_pesanan) ?></span>
                        </button>

                        <button type="button" onclick="switchTab('booking')" id="menu-booking" class="sidebar-menu w-full flex items-center justify-between px-6 py-3.5 text-left font-semibold text-sm transition <?= $active_tab === 'booking' ? 'border-l-4 border-purple-700 bg-purple-50 text-purple-700' : 'border-l-4 border-transparent text-gray-600 hover:bg-gray-50' ?>">
                            <span class="flex items-center gap-3"><i data-lucide="calendar-check" class="w-4 h-4"></i> Jadwal Servis</span>
                            <span class="bg-purple-100 text-purple-700 text-xs font-bold px-2 py-0.5 rounded-full"><?= count($daftar_booking) ?></span>
                        </button>

                        <a href="katalog.php" class="w-full flex items-center gap-3 px-6 py-3.5 text-left text-gray-600 hover:bg-gray-50 hover:text-purple-600 font-semibold text-sm border-l-4 border-transparent transition">
                            <i data-lucide="shopping-bag" class="w-4 h-4"></i> Katalog Suku Cadang
                        </a>
                        <a href="booking_servis.php" class="w-full flex items-center gap-3 px-6 py-3.5 text-left text-gray-600 hover:bg-gray-50 hover:text-purple-600 font-semibold text-sm border-l-4 border-transparent transition">
                            <i data-lucide="wrench" class="w-4 h-4"></i> Buat Booking Servis
                        </a>
                        <hr class="my-2 border-gray-100">
                        <form action="logout.php" method="POST" onsubmit="return confirm('Yakin ingin keluar dari akun?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="w-full flex items-center gap-3 px-6 py-3.5 text-left text-red-500 hover:bg-red-50 font-semibold text-sm border-l-4 border-transparent transition">
                                <i data-lucide="log-out" class="w-4 h-4"></i> Keluar Akun
                            </button>
                        </form>
                    </nav>
                </div>
            </aside>

            <div class="lg:w-3/4 space-y-6">

                <!-- TAB BIODATA -->
                <div id="tab-biodata" class="tab-content <?= $active_tab === 'biodata' ? 'active' : '' ?> bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">Pengaturan Biodata Pelanggan</h2>

                    <div class="mb-8 bg-gray-50 p-6 rounded-xl border border-gray-200 flex flex-col md:flex-row items-center gap-6">
                        <img src="<?= e($foto_profil_url) ?>" alt="Preview Foto" class="w-24 h-24 rounded-full object-cover shadow-sm border-2 border-white">
                        <div class="flex-grow text-center md:text-left">
                            <h3 class="font-bold text-gray-800 mb-1">Ganti Foto Profil</h3>
                            <p class="text-xs text-gray-500 mb-4">Format: JPG/PNG, Maksimal: 2 MB</p>

                            <form action="?tab=biodata" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2 items-center">
                                <?= csrf_field() ?>
                                <label class="cursor-pointer bg-white border border-gray-300 text-gray-700 hover:bg-gray-100 px-4 py-2 rounded-lg text-sm font-semibold transition flex items-center gap-2">
                                    <i data-lucide="upload-cloud" class="w-4 h-4"></i> Pilih File
                                    <input type="file" name="file_foto" accept="image/jpeg,image/png" class="hidden" required onchange="document.getElementById('nama_file').innerText = this.files[0] ? this.files[0].name : 'Belum ada file'">
                                </label>
                                <span id="nama_file" class="text-xs text-gray-500 mx-2 truncate max-w-[160px]">Belum ada file dipilih</span>
                                <button type="submit" class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded-lg text-sm font-bold transition shadow">Upload</button>
                            </form>
                        </div>
                    </div>

                    <form action="?tab=biodata" method="POST" class="space-y-5">
                        <?= csrf_field() ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="nama" value="<?= e($user['nama_lengkap']) ?>" required minlength="3" class="w-full bg-gray-50 border border-gray-200 text-gray-800 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Email</label>
                                <input type="email" value="<?= e($user['email']) ?>" readonly class="w-full bg-gray-200 border border-gray-300 text-gray-500 cursor-not-allowed px-4 py-3 rounded-xl text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor WhatsApp / Telepon</label>
                            <input type="tel" name="telp" value="<?= e($user['no_telp']) ?>" required class="w-full bg-gray-50 border border-gray-200 text-gray-800 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Pengiriman Lengkap</label>
                            <textarea name="alamat" rows="3" required minlength="10" class="w-full bg-gray-50 border border-gray-200 text-gray-800 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm"><?= e($user['alamat_lengkap']) ?></textarea>
                        </div>
                        <div class="pt-2 flex justify-end">
                            <button type="submit" name="btn_simpan_biodata" value="1" class="bg-yellow-400 hover:bg-yellow-500 text-yellow-950 font-bold px-8 py-3 rounded-xl shadow-md transition flex items-center gap-2 text-sm">
                                <i data-lucide="save" class="w-4 h-4"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- TAB KERANJANG -->
                <div id="tab-keranjang" class="tab-content <?= $active_tab === 'keranjang' ? 'active' : '' ?> bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
                    <div class="flex items-center justify-between mb-6 border-b pb-4">
                        <h2 class="text-2xl font-bold text-gray-800">Keranjang Belanja</h2>
                        <span class="bg-purple-100 text-purple-700 text-sm font-bold px-3 py-1 rounded-full"><?= $total_item_keranjang ?> Item</span>
                    </div>

                    <?php if ($total_item_keranjang > 0): ?>
                        <div class="flex flex-col lg:flex-row gap-8">
                            <div class="lg:w-2/3 space-y-4">
                                <?php foreach ($keranjang_items as $item):
                                    $subtotal_item = (int)$item['harga_jual'] * (int)$item['qty'];
                                    $grand_total += $subtotal_item;
                                    $img = resolve_image_url($item['image_url']);
                                ?>
                                <div class="flex flex-col sm:flex-row items-center gap-4 p-4 border border-gray-100 rounded-xl bg-gray-50 hover:bg-white hover:shadow-md transition">
                                    <img src="<?= e($img) ?>" alt="<?= e($item['spek']) ?>" class="w-20 h-20 object-cover rounded-lg bg-white border border-gray-200 flex-shrink-0">
                                    <div class="flex-grow text-center sm:text-left min-w-0">
                                        <h3 class="font-bold text-gray-800 leading-tight truncate"><?= e($item['spek']) ?></h3>
                                        <p class="text-xs text-gray-500 mb-1"><?= e($item['merk_tipe_motor']) ?> • Stok: <?= (int)$item['stok'] ?></p>
                                        <p class="text-purple-700 font-bold text-sm"><?= format_rupiah($item['harga_jual']) ?></p>
                                    </div>
                                    <div class="flex flex-col items-center gap-2">
                                        <div class="flex items-center bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm">
                                            <form action="keranjang_aksi.php" method="POST" class="inline">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="op" value="min">
                                                <input type="hidden" name="id" value="<?= (int)$item['cart_id'] ?>">
                                                <button type="submit" class="px-3 py-1.5 text-gray-600 hover:bg-gray-100 transition"><i data-lucide="minus" class="w-3.5 h-3.5"></i></button>
                                            </form>
                                            <span class="px-3 py-1 text-sm font-bold border-x border-gray-200"><?= (int)$item['qty'] ?></span>
                                            <form action="keranjang_aksi.php" method="POST" class="inline">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="op" value="plus">
                                                <input type="hidden" name="id" value="<?= (int)$item['cart_id'] ?>">
                                                <button type="submit" class="px-3 py-1.5 text-gray-600 hover:bg-gray-100 transition"><i data-lucide="plus" class="w-3.5 h-3.5"></i></button>
                                            </form>
                                        </div>
                                        <form action="keranjang_aksi.php" method="POST" onsubmit="return confirm('Hapus item ini dari keranjang?')">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= (int)$item['cart_id'] ?>">
                                            <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-semibold flex items-center gap-1">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="lg:w-1/3">
                                <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 sticky top-24">
                                    <h3 class="font-bold text-gray-800 mb-4">Ringkasan Belanja</h3>
                                    <div class="flex justify-between text-sm text-gray-600 mb-2">
                                        <span>Subtotal Produk</span>
                                        <span><?= format_rupiah($grand_total) ?></span>
                                    </div>
                                    <div class="flex justify-between text-lg font-black text-gray-800 mt-4 pt-4 border-t border-gray-200 mb-6">
                                        <span>Total Sementara</span>
                                        <span class="text-purple-700"><?= format_rupiah($grand_total) ?></span>
                                    </div>
                                    <a href="checkout.php" class="w-full bg-purple-700 hover:bg-purple-800 text-white font-bold py-3.5 rounded-xl shadow-lg transition flex items-center justify-center gap-2 text-sm">
                                        Lanjut ke Checkout <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-12">
                            <i data-lucide="shopping-cart" class="w-16 h-16 text-gray-300 mx-auto mb-4"></i>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Keranjang Kosong</h3>
                            <p class="text-sm text-gray-500 mb-6">Jelajahi katalog suku cadang kami untuk mulai berbelanja.</p>
                            <a href="katalog.php" class="inline-block bg-purple-700 hover:bg-purple-800 text-white px-6 py-2.5 rounded-xl font-bold text-sm">Cari Suku Cadang</a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- TAB PESANAN -->
                <div id="tab-pesanan" class="tab-content <?= $active_tab === 'pesanan' ? 'active' : '' ?> bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4 flex items-center gap-2">
                        <i data-lucide="package" class="text-purple-600"></i> Riwayat &amp; Status Pesanan
                    </h2>

                    <?php if (count($daftar_pesanan) > 0): ?>
                        <div class="space-y-5">
                            <?php foreach ($daftar_pesanan as $pesanan):
                                $status = $pesanan['status'] ?? 'Menunggu Pembayaran';
                                $badge_color = ($status === 'Selesai')
                                    ? 'bg-green-100 text-green-700'
                                    : (($status === 'Diproses' || $status === 'Dikirim') ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-800');

                                $nama_barang = $pesanan['barang_utama'] ?? 'Pesanan Suku Cadang';
                                if ((int)$pesanan['total_jenis'] > 1) {
                                    $nama_barang .= ' & ' . ((int)$pesanan['total_jenis'] - 1) . ' produk lainnya';
                                }
                                $tgl_order = !empty($pesanan['tanggal']) ? date('d M Y, H:i', strtotime($pesanan['tanggal'])) . ' WIB' : '-';
                            ?>
                            <div class="border border-gray-200 rounded-xl overflow-hidden">
                                <div class="bg-gray-50 px-5 py-3 border-b border-gray-200 flex justify-between items-center flex-wrap gap-2">
                                    <div>
                                        <p class="text-xs text-gray-500 font-semibold">Invoice • <?= e($tgl_order) ?></p>
                                        <p class="font-bold text-gray-800 text-sm font-mono"><?= e($pesanan['invoice']) ?></p>
                                    </div>
                                    <span class="text-xs font-bold px-3 py-1 rounded-full <?= $badge_color ?>"><?= e($status) ?></span>
                                </div>

                                <div class="p-5 flex flex-col md:flex-row justify-between gap-5 items-start md:items-center">
                                    <div>
                                        <h3 class="font-bold text-base text-gray-800 mb-1"><?= e($nama_barang) ?></h3>
                                        <p class="text-sm text-gray-600 mb-1">
                                            <?= (int)$pesanan['total_barang'] ?> Unit • Total: <span class="font-bold text-purple-700"><?= format_rupiah($pesanan['total_tagihan']) ?></span>
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            <?= e($pesanan['metode_pembayaran']) ?> • <?= e($pesanan['opsi_pengiriman'] ?? 'Reguler') ?>
                                        </p>
                                    </div>
                                    <div class="flex flex-wrap gap-2 w-full md:w-auto">
                                        <?php if ($status !== 'Selesai'): ?>
                                            <form action="?tab=pesanan" method="POST" onsubmit="return confirm('Konfirmasi bahwa pesanan sudah Anda terima dengan baik?')">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="invoice" value="<?= e($pesanan['invoice']) ?>">
                                                <button type="submit" name="btn_selesaikan_pesanan" value="1" class="bg-purple-700 hover:bg-purple-800 text-white font-bold px-4 py-2 rounded-lg text-xs transition flex items-center gap-1.5">
                                                    <i data-lucide="check-square" class="w-4 h-4"></i> Pesanan Diterima
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <a href="pesanan_sukses.php?invoice=<?= urlencode($pesanan['invoice']) ?>" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-bold px-4 py-2 rounded-lg text-xs transition">
                                            Lihat Invoice / Cetak
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-12">
                            <i data-lucide="package-x" class="w-14 h-14 text-gray-300 mx-auto mb-3"></i>
                            <h3 class="text-lg font-bold text-gray-800 mb-1">Belum ada pesanan</h3>
                            <p class="text-gray-500 text-sm mb-5">Riwayat transaksi suku cadang Anda masih kosong.</p>
                            <a href="katalog.php" class="inline-block bg-purple-700 text-white px-6 py-2.5 rounded-xl font-bold text-sm">Belanja Sekarang</a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- TAB JADWAL SERVIS (BOOKING) -->
                <div id="tab-booking" class="tab-content <?= $active_tab === 'booking' ? 'active' : '' ?> bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 border-b pb-4">
                        <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                            <i data-lucide="calendar-check" class="text-purple-600"></i> Jadwal Reservasi Servis Saya
                        </h2>
                        <a href="booking_servis.php" class="bg-purple-700 hover:bg-purple-800 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition inline-flex items-center gap-1.5 w-max">
                            <i data-lucide="plus" class="w-4 h-4"></i> Booking Baru
                        </a>
                    </div>

                    <?php if (count($daftar_booking) > 0): ?>
                        <div class="space-y-4">
                            <?php foreach ($daftar_booking as $bk):
                                $bStatus = $bk['status'];
                                $bBadge = match ($bStatus) {
                                    'Selesai'           => 'bg-green-100 text-green-700',
                                    'Dikonfirmasi'      => 'bg-blue-100 text-blue-700',
                                    'Sedang Dikerjakan' => 'bg-purple-100 text-purple-700',
                                    'Dibatalkan'        => 'bg-red-100 text-red-700',
                                    default             => 'bg-yellow-100 text-yellow-800',
                                };
                                $canCancel = in_array($bStatus, ['Menunggu Konfirmasi', 'Dikonfirmasi'], true);
                            ?>
                            <div class="border border-gray-200 rounded-xl p-5 flex flex-col md:flex-row justify-between gap-4">
                                <div class="space-y-1">
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        <span class="font-mono text-xs font-bold bg-gray-100 text-gray-700 px-2.5 py-0.5 rounded"><?= e($bk['kode_booking']) ?></span>
                                        <span class="text-xs font-bold px-2.5 py-0.5 rounded-full <?= $bBadge ?>"><?= e($bStatus) ?></span>
                                    </div>
                                    <h3 class="font-bold text-gray-800 text-base"><?= e($bk['nama_layanan'] ?: 'Layanan Servis Bengkel') ?></h3>
                                    <p class="text-sm text-gray-600">
                                        <strong><?= e($bk['merk_tipe_motor']) ?></strong> • Plat: <span class="font-mono font-semibold"><?= e($bk['plat_nomor']) ?></span>
                                    </p>
                                    <p class="text-xs text-purple-700 font-semibold flex items-center gap-1.5 pt-1">
                                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                        Jadwal: <?= date('d M Y', strtotime($bk['tanggal_servis'])) ?>, Pukul <?= e($bk['jam_servis']) ?> WIB
                                        <?php if (!empty($bk['estimasi_harga'])): ?>
                                            • Est. Jasa: <?= format_rupiah($bk['estimasi_harga']) ?>
                                        <?php endif; ?>
                                    </p>
                                    <?php if (!empty($bk['keluhan'])): ?>
                                        <p class="text-xs text-gray-500 italic pt-1">Keluhan: "<?= e($bk['keluhan']) ?>"</p>
                                    <?php endif; ?>
                                </div>

                                <?php if ($canCancel): ?>
                                <div class="flex items-center">
                                    <form action="?tab=booking" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan jadwal servis ini?')">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="kode_booking" value="<?= e($bk['kode_booking']) ?>">
                                        <button type="submit" name="btn_batalkan_booking" value="1" class="border border-red-200 text-red-600 hover:bg-red-50 font-bold px-4 py-2 rounded-lg text-xs transition">
                                            Batalkan Jadwal
                                        </button>
                                    </form>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-12">
                            <i data-lucide="calendar-x" class="w-14 h-14 text-gray-300 mx-auto mb-3"></i>
                            <h3 class="text-lg font-bold text-gray-800 mb-1">Belum ada reservasi servis</h3>
                            <p class="text-gray-500 text-sm mb-5">Anda belum pernah menjadwalkan servis secara online.</p>
                            <a href="booking_servis.php" class="inline-block bg-purple-700 text-white px-6 py-2.5 rounded-xl font-bold text-sm">Booking Jadwal Servis</a>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </main>

    <script src="assets/js/main.js"></script>
</body>
</html>
