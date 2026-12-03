<?php
require_once 'config/koneksi.php';
require_once 'includes/helpers.php';

$user_id = require_login();
$ws = workshop_info();

if (empty($_GET['invoice'])) {
    header('Location: profil_akun.php?tab=pesanan');
    exit;
}

$invoice = trim($_GET['invoice']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simulasi_bayar'])) {
    if (verify_csrf($_POST['csrf_token'] ?? '')) {
        $stmt = $pdo->prepare("UPDATE transaksi SET status = 'Diproses' WHERE invoice = ? AND customer_id = ? AND status = 'Menunggu Pembayaran'");
        $stmt->execute([$invoice, $user_id]);
    }
    header('Location: pesanan_sukses.php?invoice=' . urlencode($invoice));
    exit;
}

$stmt = $pdo->prepare('
    SELECT t.*, c.nama_lengkap, c.no_telp
    FROM transaksi t
    JOIN customers c ON t.customer_id = c.id
    WHERE t.invoice = ? AND t.customer_id = ?
    LIMIT 1
');
$stmt->execute([$invoice, $user_id]);
$transaksi = $stmt->fetch();

if (!$transaksi) {
    set_flash('keranjang', 'Data invoice pesanan tidak ditemukan.', 'error');
    header('Location: profil_akun.php?tab=pesanan');
    exit;
}

$stmt_detail = $pdo->prepare('
    SELECT td.qty, td.harga_satuan, s.spek, s.merk_tipe_motor
    FROM transaksi_detail td
    JOIN spareparts s ON td.sparepart_id = s.id
    WHERE td.transaksi_id = ?
');
$stmt_detail->execute([$transaksi['id']]);
$details = $stmt_detail->fetchAll();

$status_lower = strtolower($transaksi['status'] ?? '');
$is_lunas = in_array($status_lower, ['diproses', 'lunas', 'dikirim', 'selesai'], true);
$is_cod = stripos($transaksi['metode_pembayaran'], 'COD') !== false;

$tanggal_transaksi = $transaksi['tanggal'] ?? date('Y-m-d H:i:s');
$waktu_batas_bayar = date('d M Y, H:i', strtotime($tanggal_transaksi . ' +24 hours'));
$metode = $transaksi['metode_pembayaran'];
$nomor_va = '8077' . substr(preg_replace('/[^0-9]/', '', $transaksi['invoice']), -8);
$pesan_wa = 'Halo Admin ' . $ws['nama'] . ', saya ingin konfirmasi pesanan dengan Invoice: ' . $transaksi['invoice'];
$link_wa = 'https://wa.me/' . $ws['wa_number'] . '?text=' . urlencode($pesan_wa);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice <?= e($transaksi['invoice']) ?> - <?= e($ws['nama']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .dashed-border { border: 2px dashed #e5e7eb; }
        @media print {
            body { background: white !important; margin: 0; padding: 0; }
            .no-print { display: none !important; }
            .print-area { box-shadow: none !important; border: none !important; max-width: 100% !important; margin: 0 !important; padding: 0 !important; }
            * { print-color-adjust: exact !important; -webkit-print-color-adjust: exact !important; }
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen py-8 px-4">

    <div class="print-area bg-white max-w-2xl w-full rounded-3xl shadow-xl overflow-hidden border border-gray-100 relative">

        <div class="no-print">
            <?php if (!$is_lunas && !$is_cod): ?>
            <div class="bg-yellow-50 p-6 text-center border-b border-yellow-100">
                <h1 class="text-xl font-bold text-gray-800">Menunggu Pembayaran</h1>
                <p class="text-sm text-gray-500 mt-1">Selesaikan pembayaran sebelum:</p>
                <p class="text-lg font-black text-red-600 mt-2 flex items-center justify-center gap-2">
                    <i data-lucide="clock" class="w-5 h-5"></i> <?= e($waktu_batas_bayar) ?> WIB
                </p>
            </div>
            <?php else: ?>
            <div class="bg-green-50 p-8 text-center border-b border-green-100">
                <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg shadow-green-200">
                    <i data-lucide="check" class="w-8 h-8 text-white"></i>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">Pesanan Dikonfirmasi</h1>
                <p class="text-sm text-gray-600 mt-2">Status saat ini: <strong><?= e($transaksi['status']) ?></strong>. Terima kasih telah berbelanja di <?= e($ws['nama']) ?>.</p>
            </div>
            <?php endif; ?>
        </div>

        <div class="p-6 md:p-10">
            <div class="flex justify-between items-start border-b border-gray-200 pb-6 mb-6 gap-4">
                <div>
                    <img src="assets/img/logo_web.png" class="h-8 mb-2 no-print" alt="Logo">
                    <h2 class="text-2xl font-black text-gray-800 tracking-tight">INVOICE</h2>
                    <p class="text-gray-500 text-sm mt-1 font-mono"><?= e($transaksi['invoice']) ?></p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-gray-800"><?= e($ws['nama']) ?></p>
                    <p class="text-xs text-gray-500 mt-1 max-w-[240px]">Jl. Raya Kalisuren No. 2, Tajur Halang<br>Kabupaten Bogor, Jawa Barat 16320</p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row justify-between mb-8 gap-4">
                <div>
                    <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Diterbitkan untuk:</p>
                    <p class="text-sm font-bold text-gray-800"><?= e($transaksi['nama_lengkap']) ?></p>
                    <p class="text-sm text-gray-600"><?= e($transaksi['no_telp']) ?></p>
                    <p class="text-sm text-gray-600 max-w-[260px] mt-1"><?= e($transaksi['alamat_pengiriman']) ?></p>
                </div>
                <div class="sm:text-right">
                    <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Tanggal Pesanan:</p>
                    <p class="text-sm font-bold text-gray-800"><?= date('d M Y, H:i', strtotime($tanggal_transaksi)) ?> WIB</p>
                    <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mt-3 mb-1">Pengiriman &amp; Pembayaran:</p>
                    <p class="text-xs text-gray-700 font-semibold"><?= e($transaksi['opsi_pengiriman'] ?? 'Reguler') ?></p>
                    <p class="text-sm font-bold text-purple-700"><?= e($metode) ?></p>
                </div>
            </div>

            <table class="w-full text-left border-collapse mb-6">
                <thead>
                    <tr class="border-y border-gray-200 bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                        <th class="py-3 px-2 font-bold">Suku Cadang</th>
                        <th class="py-3 px-2 font-bold text-center">Qty</th>
                        <th class="py-3 px-2 font-bold text-right">Harga</th>
                        <th class="py-3 px-2 font-bold text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    <?php
                    $total_barang = 0;
                    foreach ($details as $d):
                        $sub = (int)$d['qty'] * (int)$d['harga_satuan'];
                        $total_barang += $sub;
                    ?>
                    <tr>
                        <td class="py-3 px-2 font-medium text-gray-800">
                            <?= e($d['spek']) ?>
                            <span class="block text-xs text-gray-400"><?= e($d['merk_tipe_motor']) ?></span>
                        </td>
                        <td class="py-3 px-2 text-center text-gray-600"><?= (int)$d['qty'] ?></td>
                        <td class="py-3 px-2 text-right text-gray-600"><?= format_rupiah($d['harga_satuan']) ?></td>
                        <td class="py-3 px-2 text-right font-bold text-gray-800"><?= format_rupiah($sub) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="flex justify-end border-t border-gray-200 pt-4">
                <div class="w-full sm:w-2/3 md:w-1/2 space-y-2 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Total Harga Produk</span>
                        <span><?= format_rupiah($total_barang) ?></span>
                    </div>
                    <?php if (!empty($transaksi['diskon']) && (int)$transaksi['diskon'] > 0): ?>
                    <div class="flex justify-between text-green-600 font-semibold">
                        <span>Diskon (<?= e($transaksi['kode_voucher']) ?>)</span>
                        <span>- <?= format_rupiah($transaksi['diskon']) ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="flex justify-between text-gray-600">
                        <span>Ongkos Kirim</span>
                        <span><?= format_rupiah($transaksi['ongkir'] ?? max(0, (int)$transaksi['total_tagihan'] - $total_barang)) ?></span>
                    </div>
                    <div class="flex justify-between text-lg font-black text-purple-700 bg-purple-50 p-3 rounded-lg mt-2">
                        <span>Total Tagihan</span>
                        <span><?= format_rupiah($transaksi['total_tagihan']) ?></span>
                    </div>
                </div>
            </div>

            <div class="no-print mt-10">
                <?php if (!$is_lunas && !$is_cod): ?>
                    <?php if (stripos($metode, 'Virtual Account') !== false): ?>
                        <div class="mb-6 text-center bg-blue-50 p-6 rounded-2xl border border-blue-100">
                            <p class="text-sm text-gray-600 mb-2">Transfer ke Nomor Virtual Account BCA:</p>
                            <div class="flex items-center justify-center gap-3 bg-white py-3 px-4 rounded-xl border border-gray-200 w-max mx-auto shadow-sm">
                                <span class="text-2xl font-black tracking-widest text-gray-800" id="va_number"><?= e($nomor_va) ?></span>
                                <button type="button" onclick="copyToClipboard('va_number', this)" class="text-blue-600 hover:text-blue-800 transition">
                                    <i data-lucide="copy" class="w-5 h-5"></i>
                                </button>
                            </div>
                        </div>
                    <?php elseif (stripos($metode, 'QRIS') !== false): ?>
                        <div class="mb-6 text-center bg-red-50 p-6 rounded-2xl border border-red-100">
                            <p class="text-sm text-gray-600 mb-4">Scan QR Code di bawah menggunakan e-Wallet / M-Banking</p>
                            <div class="dashed-border p-4 rounded-xl w-40 h-40 mx-auto bg-white shadow-sm flex items-center justify-center">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=130x130&data=<?= urlencode('Pembayaran SiskaMotor ' . $invoice) ?>" alt="QRIS Code">
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php if (!$is_lunas && !$is_cod): ?>
                    <form action="" method="POST" class="w-full sm:col-span-2">
                        <?= csrf_field() ?>
                        <button type="submit" name="simulasi_bayar" value="1" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl transition shadow text-center flex items-center justify-center gap-2">
                            <i data-lucide="check-circle" class="w-5 h-5"></i> Simulasikan Pembayaran Berhasil
                        </button>
                    </form>
                    <?php endif; ?>

                    <button type="button" onclick="window.print()" class="w-full bg-gray-900 hover:bg-black text-white font-bold py-3.5 rounded-xl transition flex items-center justify-center gap-2 shadow">
                        <i data-lucide="printer" class="w-4 h-4"></i> Cetak Invoice / PDF
                    </button>

                    <a href="profil_akun.php?tab=pesanan" class="w-full bg-purple-100 hover:bg-purple-200 text-purple-700 font-bold py-3.5 rounded-xl transition flex items-center justify-center gap-2 shadow-sm border border-purple-200">
                        <i data-lucide="package" class="w-4 h-4"></i> Lacak Pesanan Saya
                    </a>
                </div>

                <div class="mt-6 text-center">
                    <a href="<?= e($link_wa) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm text-green-600 font-semibold hover:underline">
                        <i data-lucide="message-circle" class="w-4 h-4"></i> Kendala Pembayaran? Hubungi Admin WhatsApp
                    </a>
                </div>
            </div>

        </div>
    </div>

    <script src="assets/js/main.js"></script>
    <script>
        function copyToClipboard(elementId, btn) {
            const text = document.getElementById(elementId).innerText;
            navigator.clipboard.writeText(text).then(function() {
                const icon = btn.innerHTML;
                btn.innerHTML = '<i data-lucide="check" class="w-5 h-5 text-green-600"></i>';
                if (typeof lucide !== 'undefined') lucide.createIcons();
                setTimeout(() => {
                    btn.innerHTML = icon;
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                }, 2000);
            });
        }
    </script>
</body>
</html>
