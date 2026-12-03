<?php
require_once 'config/koneksi.php';
require_once 'includes/helpers.php';

$user_id = require_login('checkout.php');
$shipping_options = get_shipping_options();
$payment_methods = get_payment_methods();

$stmt_user = $pdo->prepare('SELECT * FROM customers WHERE id = ? LIMIT 1');
$stmt_user->execute([$user_id]);
$user = $stmt_user->fetch();

$stmt_keranjang = $pdo->prepare('
    SELECT k.id AS cart_id, k.qty, s.id AS prod_id, s.spek, s.merk_tipe_motor, s.harga_jual, s.image_url, s.stok
    FROM keranjang k
    JOIN spareparts s ON k.sparepart_id = s.id
    WHERE k.customer_id = ?
');
$stmt_keranjang->execute([$user_id]);
$keranjang_items = $stmt_keranjang->fetchAll();

if (count($keranjang_items) === 0) {
    set_flash('keranjang', 'Keranjang belanja Anda masih kosong.', 'warning');
    header('Location: profil_akun.php?tab=keranjang');
    exit;
}

$sub_total = 0;
foreach ($keranjang_items as $row) {
    $sub_total += ((int)$row['harga_jual'] * (int)$row['qty']);
}

$error = '';
$voucher_msg = '';
$voucher_valid = false;
$active_voucher_code = $_SESSION['checkout_voucher'] ?? '';
$diskon = 0;

if ($active_voucher_code !== '') {
    $vCheck = validate_voucher($pdo, $active_voucher_code, $sub_total);
    if ($vCheck['valid']) {
        $voucher_valid = true;
        $diskon = $vCheck['diskon'];
        $voucher_msg = $vCheck['message'];
    } else {
        unset($_SESSION['checkout_voucher']);
        $active_voucher_code = '';
    }
}

$selected_shipping = $_POST['opsi_pengiriman'] ?? 'reguler';
if (!isset($shipping_options[$selected_shipping])) {
    $selected_shipping = 'reguler';
}
$selected_payment = $_POST['metode_pembayaran'] ?? 'Virtual Account BCA';
$alamat_input = $_POST['alamat'] ?? ($user['alamat_lengkap'] ?? '');
$catatan_input = $_POST['catatan'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } elseif (isset($_POST['btn_apply_voucher'])) {
        $input_kode = strtoupper(trim($_POST['kode_voucher'] ?? ''));
        if ($input_kode === '') {
            unset($_SESSION['checkout_voucher']);
            $active_voucher_code = '';
            $diskon = 0;
            $voucher_msg = 'Kode voucher dihapus.';
        } else {
            $vCheck = validate_voucher($pdo, $input_kode, $sub_total);
            $voucher_msg = $vCheck['message'];
            $voucher_valid = $vCheck['valid'];
            if ($vCheck['valid']) {
                $_SESSION['checkout_voucher'] = $vCheck['kode'];
                $active_voucher_code = $vCheck['kode'];
                $diskon = $vCheck['diskon'];
            } else {
                unset($_SESSION['checkout_voucher']);
                $active_voucher_code = '';
                $diskon = 0;
            }
        }
    } elseif (isset($_POST['buat_pesanan'])) {
        $alamat_pengiriman = trim($alamat_input);
        $catatan = trim($catatan_input);
        $shipping_key = $_POST['opsi_pengiriman'] ?? '';
        $metode_pembayaran = $_POST['metode_pembayaran'] ?? '';
        $input_kode = strtoupper(trim($_POST['kode_voucher'] ?? $active_voucher_code));

        if (!isset($shipping_options[$shipping_key])) {
            $error = 'Pilihan metode pengiriman tidak valid.';
        } elseif (!in_array($metode_pembayaran, $payment_methods, true)) {
            $error = 'Pilihan metode pembayaran tidak valid.';
        } elseif ($shipping_key !== 'ambil' && mb_strlen($alamat_pengiriman) < 10) {
            $error = 'Mohon isi alamat pengiriman lengkap minimal 10 karakter.';
        } else {
            if ($shipping_key === 'ambil' && $alamat_pengiriman === '') {
                $alamat_pengiriman = 'Ambil di Bengkel Siska Maju Motor';
            }

            $ship = $shipping_options[$shipping_key];
            $ongkir = (int)$ship['ongkir'];
            $applied_code = null;
            $applied_diskon = 0;

            if ($input_kode !== '') {
                $vCheck = validate_voucher($pdo, $input_kode, $sub_total);
                if ($vCheck['valid']) {
                    $applied_code = $vCheck['kode'];
                    $applied_diskon = $vCheck['diskon'];
                }
            }

            try {
                $pdo->beginTransaction();

                // Kunci baris sparepart & validasi ulang stok aktual dari DB
                $locked_items = [];
                $server_subtotal = 0;
                $stmt_lock = $pdo->prepare('SELECT id, spek, harga_jual, stok FROM spareparts WHERE id = ? FOR UPDATE');

                foreach ($keranjang_items as $item) {
                    $stmt_lock->execute([$item['prod_id']]);
                    $sp = $stmt_lock->fetch();
                    $qty = (int)$item['qty'];

                    if (!$sp || $qty <= 0 || (int)$sp['stok'] < $qty) {
                        $sisa = $sp ? (int)$sp['stok'] : 0;
                        throw new RuntimeException('Stok "' . $item['spek'] . '" tidak mencukupi (tersisa ' . $sisa . ' unit).');
                    }

                    $harga = (int)round((float)$sp['harga_jual']);
                    $server_subtotal += ($harga * $qty);
                    $locked_items[] = [
                        'prod_id'    => (int)$sp['id'],
                        'qty'        => $qty,
                        'harga_jual' => $harga,
                    ];
                }

                // Hitung ulang diskon berdasarkan subtotal terkunci
                if ($applied_code !== null) {
                    $vFinal = validate_voucher($pdo, $applied_code, $server_subtotal);
                    $applied_diskon = $vFinal['valid'] ? $vFinal['diskon'] : 0;
                    $applied_code = $vFinal['valid'] ? $vFinal['kode'] : null;
                }

                $grand_total = max(0, $server_subtotal - $applied_diskon) + $ongkir;
                $invoice = 'INV-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));

                $stmt_transaksi = $pdo->prepare('
                    INSERT INTO transaksi (invoice, customer_id, opsi_pengiriman, ongkir, kode_voucher, diskon, total_tagihan, metode_pembayaran, status, alamat_pengiriman, catatan)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ');
                $stmt_transaksi->execute([
                    $invoice,
                    $user_id,
                    $ship['label'],
                    $ongkir,
                    $applied_code,
                    $applied_diskon,
                    $grand_total,
                    $metode_pembayaran,
                    'Menunggu Pembayaran',
                    $alamat_pengiriman,
                    $catatan !== '' ? $catatan : null,
                ]);
                $transaksi_id = (int)$pdo->lastInsertId();

                $stmt_detail = $pdo->prepare('INSERT INTO transaksi_detail (transaksi_id, sparepart_id, qty, harga_satuan) VALUES (?, ?, ?, ?)');
                $stmt_stok = $pdo->prepare('UPDATE spareparts SET stok = stok - ? WHERE id = ? AND stok >= ?');
                $stmt_trx_out = $pdo->prepare('INSERT INTO transactions_out (sparepart_id, quantity, selling_price, transaction_date, mechanic_name) VALUES (?, ?, ?, ?, ?)');
                $stmt_trx_log = $pdo->prepare('INSERT INTO transactions (sparepart_id, type, qty, harga, note) VALUES (?, ?, ?, ?, ?)');

                $today = date('Y-m-d');
                $ket_admin = 'Pelanggan Web (' . $invoice . ')';

                foreach ($locked_items as $li) {
                    $stmt_detail->execute([$transaksi_id, $li['prod_id'], $li['qty'], $li['harga_jual']]);

                    $stmt_stok->execute([$li['qty'], $li['prod_id'], $li['qty']]);
                    if ($stmt_stok->rowCount() === 0) {
                        throw new RuntimeException('Gagal memperbarui stok suku cadang.');
                    }

                    // Sinkronisasi ke tabel Admin Siska (transactions_out & transactions)
                    $stmt_trx_out->execute([$li['prod_id'], $li['qty'], $li['harga_jual'], $today, $ket_admin]);
                    $stmt_trx_log->execute([$li['prod_id'], 'keluar', $li['qty'], $li['harga_jual'], $ket_admin]);
                }

                $stmt_hapus_keranjang = $pdo->prepare('DELETE FROM keranjang WHERE customer_id = ?');
                $stmt_hapus_keranjang->execute([$user_id]);

                $pdo->commit();
                unset($_SESSION['checkout_voucher']);

                header('Location: pesanan_sukses.php?invoice=' . urlencode($invoice));
                exit;
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                error_log('Checkout error: ' . $e->getMessage());
                $error = $e instanceof RuntimeException ? $e->getMessage() : 'Terjadi kesalahan sistem saat memproses pesanan.';
            }
        }
    }
}

$ongkir_aktif = (int)$shipping_options[$selected_shipping]['ongkir'];
$grand_total_display = max(0, $sub_total - $diskon) + $ongkir_aktif;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Pemesanan - Bengkel Siska Maju Motor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="flex flex-col min-h-screen bg-gray-50">

    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex items-center justify-between">
            <a href="profil_akun.php?tab=keranjang" class="flex items-center gap-2 text-gray-600 font-semibold hover:text-purple-700 transition text-sm md:text-base">
                <i data-lucide="arrow-left" class="w-5 h-5"></i> Kembali ke Keranjang
            </a>
            <h1 class="text-lg md:text-xl font-bold text-gray-800">Checkout <span class="text-purple-700">Pesanan</span></h1>
        </div>
    </header>

    <main class="flex-grow container mx-auto px-4 py-8 max-w-5xl">

        <?php if ($error): ?>
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3.5 rounded-xl flex items-center gap-3 shadow-sm text-sm">
                <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0"></i>
                <span><?= e($error) ?></span>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="flex flex-col lg:flex-row gap-8" id="checkoutForm">
            <?= csrf_field() ?>

            <div class="lg:w-2/3 space-y-6">

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i data-lucide="map-pin" class="text-purple-600"></i> Alamat &amp; Penerima
                    </h2>
                    <div class="bg-purple-50 p-4 rounded-xl border border-purple-100 mb-4 text-sm">
                        <p class="font-bold text-gray-800"><?= e($user['nama_lengkap']) ?> <span class="font-normal text-gray-600">(<?= e($user['no_telp']) ?>)</span></p>
                    </div>
                    <label for="checkout_alamat" class="block text-sm font-semibold text-gray-700 mb-2">Detail Alamat Pengiriman</label>
                    <textarea id="checkout_alamat" name="alamat" rows="3" required class="w-full bg-gray-50 border border-gray-200 text-gray-800 p-4 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm"><?= e($alamat_input) ?></textarea>

                    <label for="checkout_catatan" class="block text-sm font-semibold text-gray-700 mt-4 mb-2">Catatan Pesanan (Opsional)</label>
                    <input id="checkout_catatan" type="text" name="catatan" value="<?= e($catatan_input) ?>" placeholder="Contoh: Sekalian pasang saat datang ke bengkel..." class="w-full bg-gray-50 border border-gray-200 text-gray-800 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm">
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i data-lucide="truck" class="text-purple-600"></i> Pilih Opsi Pengiriman
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <?php foreach ($shipping_options as $key => $opt): ?>
                        <label class="cursor-pointer h-full">
                            <input type="radio" name="opsi_pengiriman" value="<?= e($key) ?>" data-ongkir="<?= (int)$opt['ongkir'] ?>" <?= $selected_shipping === $key ? 'checked' : '' ?> onchange="updateTotal()" class="peer hidden">
                            <div class="border border-gray-200 rounded-xl p-4 peer-checked:border-purple-600 peer-checked:bg-purple-50 transition flex flex-col justify-between h-full">
                                <div>
                                    <div class="font-bold text-gray-800 text-sm"><?= e($opt['label']) ?></div>
                                    <div class="text-xs text-gray-500 mt-1"><?= e($opt['estimasi']) ?></div>
                                </div>
                                <div class="font-bold text-purple-700 mt-3 text-sm">
                                    <?= (int)$opt['ongkir'] === 0 ? 'Gratis' : format_rupiah($opt['ongkir']) ?>
                                </div>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i data-lucide="ticket" class="text-purple-600"></i> Kode Voucher Promo
                    </h2>
                    <div class="flex gap-2">
                        <input type="text" name="kode_voucher" value="<?= e($active_voucher_code) ?>" placeholder="Masukkan kode voucher (misal: MATIC20)" class="flex-grow bg-gray-50 border border-gray-200 px-4 py-2.5 rounded-xl text-sm uppercase font-mono focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <button type="submit" name="btn_apply_voucher" value="1" formnovalidate class="bg-gray-800 hover:bg-black text-white font-bold px-5 py-2.5 rounded-xl text-sm transition">
                            Terapkan
                        </button>
                    </div>
                    <?php if ($voucher_msg !== ''): ?>
                        <p class="text-xs mt-2 font-semibold <?= $voucher_valid ? 'text-green-600' : 'text-red-600' ?>"><?= e($voucher_msg) ?></p>
                    <?php endif; ?>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i data-lucide="credit-card" class="text-purple-600"></i> Pilih Metode Pembayaran
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <label class="cursor-pointer flex flex-col h-full">
                            <input type="radio" name="metode_pembayaran" value="Virtual Account BCA" <?= $selected_payment === 'Virtual Account BCA' ? 'checked' : '' ?> required class="peer hidden">
                            <div class="border border-gray-200 rounded-xl p-4 peer-checked:border-blue-500 peer-checked:bg-blue-50 transition flex flex-col h-full">
                                <div class="font-bold text-gray-800 text-sm mb-1">Virtual Account BCA</div>
                                <div class="text-xs text-gray-500">Transfer antar bank / m-BCA</div>
                            </div>
                        </label>
                        <label class="cursor-pointer flex flex-col h-full">
                            <input type="radio" name="metode_pembayaran" value="QRIS" <?= $selected_payment === 'QRIS' ? 'checked' : '' ?> class="peer hidden">
                            <div class="border border-gray-200 rounded-xl p-4 peer-checked:border-red-500 peer-checked:bg-red-50 transition flex flex-col h-full">
                                <div class="font-bold text-gray-800 text-sm mb-1">QRIS (Gopay / OVO / Dana / M-Banking)</div>
                                <div class="text-xs text-gray-500">Scan QR untuk verifikasi cepat</div>
                            </div>
                        </label>
                        <label class="cursor-pointer md:col-span-2">
                            <input type="radio" name="metode_pembayaran" value="COD" <?= $selected_payment === 'COD' ? 'checked' : '' ?> class="peer hidden">
                            <div class="border border-gray-200 rounded-xl p-4 peer-checked:border-gray-800 peer-checked:bg-gray-100 transition">
                                <div class="font-bold text-gray-800 text-sm">COD / Bayar Langsung di Tempat</div>
                                <div class="text-xs text-gray-500 mt-1">Bayar tunai saat kurir tiba atau langsung di kasir Bengkel Siska Maju Motor.</div>
                            </div>
                        </label>
                    </div>
                </div>

            </div>

            <div class="lg:w-1/3">
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 sticky top-24">
                    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i data-lucide="shopping-bag" class="text-purple-600"></i> Ringkasan Belanja
                    </h2>

                    <div class="space-y-4 mb-6 max-h-60 overflow-y-auto pr-2 custom-scrollbar">
                        <?php foreach ($keranjang_items as $item):
                            $img = resolve_image_url($item['image_url']);
                        ?>
                        <div class="flex gap-3 items-center border-b border-gray-50 pb-3">
                            <img src="<?= e($img) ?>" alt="<?= e($item['spek']) ?>" class="w-12 h-12 object-cover rounded-lg bg-gray-100 border border-gray-200 flex-shrink-0">
                            <div class="flex-grow min-w-0">
                                <h4 class="text-sm font-bold text-gray-800 truncate"><?= e($item['spek']) ?></h4>
                                <p class="text-xs text-gray-500"><?= (int)$item['qty'] ?> x <?= format_rupiah($item['harga_jual']) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <input type="hidden" id="sub_total" value="<?= $sub_total ?>">
                    <input type="hidden" id="diskon_val" value="<?= $diskon ?>">

                    <div class="border-t border-gray-200 pt-4 space-y-2 mb-5 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal Produk</span>
                            <span><?= format_rupiah($sub_total) ?></span>
                        </div>
                        <?php if ($diskon > 0): ?>
                        <div class="flex justify-between text-green-600 font-semibold">
                            <span>Diskon Voucher (<?= e($active_voucher_code) ?>)</span>
                            <span>- <?= format_rupiah($diskon) ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="flex justify-between text-gray-600">
                            <span>Ongkos Kirim</span>
                            <span id="display_ongkir"><?= $ongkir_aktif === 0 ? 'Gratis' : format_rupiah($ongkir_aktif) ?></span>
                        </div>
                    </div>

                    <div class="flex justify-between text-lg font-black text-gray-800 mb-6 bg-gray-50 p-4 rounded-xl border border-gray-200">
                        <span>Total Tagihan</span>
                        <span class="text-purple-700" id="display_grand_total"><?= format_rupiah($grand_total_display) ?></span>
                    </div>

                    <button type="submit" name="buat_pesanan" value="1" class="w-full bg-purple-700 hover:bg-purple-800 text-white font-bold py-4 rounded-xl shadow-lg transition text-base flex justify-center items-center gap-2">
                        Buat Pesanan Sekarang <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

        </form>
    </main>

    <script src="assets/js/main.js"></script>
    <script>
        function updateTotal() {
            const subTotal = parseInt(document.getElementById('sub_total').value, 10) || 0;
            const diskon = parseInt(document.getElementById('diskon_val').value, 10) || 0;
            const checked = document.querySelector('input[name="opsi_pengiriman"]:checked');
            const ongkir = checked ? (parseInt(checked.getAttribute('data-ongkir'), 10) || 0) : 0;

            const grandTotal = Math.max(0, subTotal - diskon) + ongkir;
            document.getElementById('display_ongkir').innerText = ongkir === 0 ? 'Gratis' : ('Rp ' + ongkir.toLocaleString('id-ID'));
            document.getElementById('display_grand_total').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');
        }
    </script>
</body>
</html>
