<?php
$page_title = 'Reservasi Jadwal Servis Online - Bengkel Siska Maju Motor';
require_once 'includes/header.php';

$ws = workshop_info();
$layanan_list = $pdo->query('SELECT * FROM layanan_servis WHERE is_active = 1 ORDER BY id ASC')->fetchAll();
$time_slots = get_service_time_slots();
$min_date = date('Y-m-d');
$max_date = date('Y-m-d', strtotime('+30 days'));

$error = '';
$old = [
    'layanan_id'      => (int)($_POST['layanan_id'] ?? ($layanan_list[0]['id'] ?? 0)),
    'merk_tipe_motor' => trim($_POST['merk_tipe_motor'] ?? ''),
    'plat_nomor'      => strtoupper(trim($_POST['plat_nomor'] ?? '')),
    'tanggal_servis'  => trim($_POST['tanggal_servis'] ?? $min_date),
    'jam_servis'      => trim($_POST['jam_servis'] ?? $time_slots[0]),
    'keluhan'         => trim($_POST['keluhan'] ?? ''),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_logged_in()) {
        set_flash('auth', 'Silakan masuk ke akun Anda terlebih dahulu untuk mengirim reservasi servis.', 'warning');
        $_SESSION['redirect_after_login'] = 'booking_servis.php';
        header('Location: login.php');
        exit;
    }

    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Token keamanan formulir tidak valid. Silakan muat ulang halaman.';
    } else {
        $user_id = (int)$_SESSION['customer_id'];
        $layanan_id = $old['layanan_id'];
        $merk_motor = $old['merk_tipe_motor'];
        $plat_nomor = preg_replace('/\s+/', ' ', $old['plat_nomor']);
        $tanggal = $old['tanggal_servis'];
        $jam = $old['jam_servis'];
        $keluhan = $old['keluhan'];

        $stmt_lay = $pdo->prepare('SELECT id, nama_layanan FROM layanan_servis WHERE id = ? AND is_active = 1 LIMIT 1');
        $stmt_lay->execute([$layanan_id]);
        $layanan = $stmt_lay->fetch();

        if (!$layanan) {
            $error = 'Silakan pilih jenis layanan servis yang tersedia.';
        } elseif (mb_strlen($merk_motor) < 3) {
            $error = 'Merk & tipe motor wajib diisi minimal 3 karakter (contoh: Honda Vario 125).';
        } elseif (!preg_match('/^[A-Z0-9 ]{4,15}$/', $plat_nomor)) {
            $error = 'Format nomor polisi tidak valid (contoh: B 4567 KLM).';
        } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) || $tanggal < $min_date || $tanggal > $max_date) {
            $error = 'Tanggal servis harus antara hari ini hingga 30 hari ke depan.';
        } elseif (!in_array($jam, $time_slots, true)) {
            $error = 'Slot jam kedatangan yang dipilih tidak valid.';
        } else {
            // Cek kapasitas antrean pada tanggal & jam yang dipilih (maksimal 2 motor per slot jam)
            $stmt_cap = $pdo->prepare("
                SELECT COUNT(*) FROM booking_servis
                WHERE tanggal_servis = ? AND jam_servis = ? AND status != 'Dibatalkan'
            ");
            $stmt_cap->execute([$tanggal, $jam]);
            $slot_used = (int)$stmt_cap->fetchColumn();

            if ($slot_used >= 2) {
                $error = "Slot servis pada tanggal $tanggal pukul $jam WIB sudah penuh. Silakan pilih jam lain.";
            } else {
                $kode_booking = 'SRV-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
                $stmt_ins = $pdo->prepare('
                    INSERT INTO booking_servis (kode_booking, customer_id, layanan_id, merk_tipe_motor, plat_nomor, tanggal_servis, jam_servis, keluhan, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ');
                $stmt_ins->execute([
                    $kode_booking,
                    $user_id,
                    $layanan_id,
                    $merk_motor,
                    $plat_nomor,
                    $tanggal,
                    $jam,
                    $keluhan !== '' ? $keluhan : null,
                    'Menunggu Konfirmasi',
                ]);

                set_flash('booking', "Reservasi servis $kode_booking berhasil dibuat! Tim kami akan segera mengonfirmasi jadwal Anda.", 'success');
                header('Location: profil_akun.php?tab=booking');
                exit;
            }
        }
    }
}
?>

<main class="flex-grow container mx-auto px-4 py-8 md:py-12">

    <div class="mb-8">
        <span class="bg-purple-100 text-purple-800 text-xs font-bold px-3 py-1 rounded-full inline-flex items-center gap-1.5 mb-3">
            <i data-lucide="calendar-check" class="w-3.5 h-3.5"></i> Layanan Bengkel Online
        </span>
        <h1 class="text-3xl font-extrabold text-gray-800 mb-2">Reservasi Jadwal Servis Motor</h1>
        <p class="text-gray-600 text-sm md:text-base max-w-2xl">
            Hindari antrean panjang di bengkel dengan memesan jadwal kedatangan secara online. Pilih paket servis, tentukan tanggal, dan datang sesuai slot waktu Anda.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- Daftar Layanan & Estimasi -->
        <div class="lg:col-span-5 space-y-5">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i data-lucide="wrench" class="w-5 h-5 text-purple-600"></i> Paket Layanan &amp; Estimasi
                </h2>
                <div class="space-y-3">
                    <?php foreach ($layanan_list as $lay): ?>
                    <div class="p-4 rounded-xl border border-gray-100 bg-gray-50 hover:border-purple-200 transition">
                        <div class="flex justify-between items-start gap-2 mb-1">
                            <h3 class="font-bold text-gray-800 text-sm"><?= e($lay['nama_layanan']) ?></h3>
                            <span class="text-xs font-extrabold text-purple-700 bg-purple-100 px-2.5 py-0.5 rounded-full whitespace-nowrap">
                                <?= format_rupiah($lay['estimasi_harga']) ?>
                            </span>
                        </div>
                        <p class="text-xs text-gray-600 mb-2"><?= e($lay['deskripsi']) ?></p>
                        <p class="text-[11px] text-gray-500 font-medium flex items-center gap-1">
                            <i data-lucide="clock" class="w-3.5 h-3.5 text-yellow-600"></i> Estimasi pengerjaan: &plusmn; <?= (int)$lay['estimasi_durasi'] ?> menit
                        </p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="bg-purple-50 border border-purple-100 rounded-2xl p-5 text-sm text-purple-900">
                <p class="font-bold mb-1 flex items-center gap-2"><i data-lucide="info" class="w-4 h-4"></i> Catatan Operasional</p>
                <p class="text-xs text-purple-800 leading-relaxed">
                    <?= e($ws['nama']) ?> buka <?= e($ws['jam_buka']) ?>. Estimasi biaya di atas merupakan jasa servis (belum termasuk penggantian suku cadang tambahan jika diperlukan).
                </p>
            </div>
        </div>

        <!-- Form Booking Servis -->
        <div class="lg:col-span-7">
            <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-gray-100">
                <h2 class="text-xl font-bold text-gray-800 mb-6 border-b border-gray-100 pb-4">Formulir Reservasi Servis</h2>

                <?php if (!is_logged_in()): ?>
                    <div class="mb-6 bg-yellow-50 border border-yellow-200 text-yellow-900 p-4 rounded-xl text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-start gap-2.5">
                            <i data-lucide="lock" class="w-5 h-5 text-yellow-700 flex-shrink-0 mt-0.5"></i>
                            <span>Anda perlu masuk ke akun pelanggan untuk mengirim reservasi jadwal servis.</span>
                        </div>
                        <a href="login.php" class="bg-purple-700 text-white font-bold px-4 py-2 rounded-lg text-xs text-center whitespace-nowrap">Masuk Akun</a>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl text-sm flex items-start gap-2.5">
                        <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
                        <span><?= e($error) ?></span>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" class="space-y-5" id="bookingForm" novalidate>
                    <?= csrf_field() ?>

                    <div>
                        <label for="layanan_id" class="block text-sm font-semibold text-gray-700 mb-1.5">Pilih Paket Layanan Servis *</label>
                        <select id="layanan_id" name="layanan_id" required class="w-full bg-gray-50 border border-gray-200 text-gray-800 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm">
                            <?php foreach ($layanan_list as $lay): ?>
                                <option value="<?= (int)$lay['id'] ?>" <?= $old['layanan_id'] === (int)$lay['id'] ? 'selected' : '' ?>>
                                    <?= e($lay['nama_layanan']) ?> (Est. <?= format_rupiah($lay['estimasi_harga']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="merk_tipe_motor" class="block text-sm font-semibold text-gray-700 mb-1.5">Merk &amp; Tipe Motor *</label>
                            <input id="merk_tipe_motor" type="text" name="merk_tipe_motor" value="<?= e($old['merk_tipe_motor']) ?>" required minlength="3" placeholder="Contoh: Honda Vario 125" class="w-full bg-gray-50 border border-gray-200 text-gray-800 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm">
                        </div>
                        <div>
                            <label for="plat_nomor" class="block text-sm font-semibold text-gray-700 mb-1.5">Nomor Polisi (Plat) *</label>
                            <input id="plat_nomor" type="text" name="plat_nomor" value="<?= e($old['plat_nomor']) ?>" required placeholder="Contoh: B 4567 KLM" class="w-full bg-gray-50 border border-gray-200 text-gray-800 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm uppercase">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="tanggal_servis" class="block text-sm font-semibold text-gray-700 mb-1.5">Tanggal Kedatangan *</label>
                            <input id="tanggal_servis" type="date" name="tanggal_servis" value="<?= e($old['tanggal_servis']) ?>" min="<?= e($min_date) ?>" max="<?= e($max_date) ?>" required class="w-full bg-gray-50 border border-gray-200 text-gray-800 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm">
                        </div>
                        <div>
                            <label for="jam_servis" class="block text-sm font-semibold text-gray-700 mb-1.5">Jam Kedatangan (WIB) *</label>
                            <select id="jam_servis" name="jam_servis" required class="w-full bg-gray-50 border border-gray-200 text-gray-800 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm">
                                <?php foreach ($time_slots as $slot): ?>
                                    <option value="<?= e($slot) ?>" <?= $old['jam_servis'] === $slot ? 'selected' : '' ?>><?= e($slot) ?> WIB</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="keluhan" class="block text-sm font-semibold text-gray-700 mb-1.5">Keluhan / Catatan Tambahan (Opsional)</label>
                        <textarea id="keluhan" name="keluhan" rows="3" placeholder="Jelaskan keluhan motor Anda (misal: rem bunyi, tarikan berat, ganti oli sekalian)..." class="w-full bg-gray-50 border border-gray-200 text-gray-800 p-4 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm"><?= e($old['keluhan']) ?></textarea>
                    </div>

                    <p id="bookingClientError" class="hidden text-xs text-red-600 font-semibold"></p>

                    <button type="submit" class="w-full bg-purple-700 hover:bg-purple-800 text-white font-bold py-4 rounded-xl shadow-lg transition flex items-center justify-center gap-2 text-base">
                        <i data-lucide="calendar-plus" class="w-5 h-5"></i> Konfirmasi Booking Jadwal Servis
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('bookingForm');
    if (!form) return;

    form.addEventListener('submit', function(e) {
        const motor = document.getElementById('merk_tipe_motor').value.trim();
        const plat = document.getElementById('plat_nomor').value.trim().toUpperCase();
        const tgl = document.getElementById('tanggal_servis').value;
        const minDate = document.getElementById('tanggal_servis').min;
        const maxDate = document.getElementById('tanggal_servis').max;
        const errEl = document.getElementById('bookingClientError');

        let msg = '';
        if (motor.length < 3) {
            msg = 'Merk & tipe motor minimal 3 karakter.';
        } else if (!/^[A-Z0-9 ]{4,15}$/.test(plat)) {
            msg = 'Format nomor polisi tidak valid (hanya huruf, angka, spasi, 4-15 karakter).';
        } else if (!tgl || tgl < minDate || tgl > maxDate) {
            msg = 'Tanggal servis harus berada antara hari ini hingga 30 hari ke depan.';
        }

        if (msg) {
            e.preventDefault();
            errEl.textContent = msg;
            errEl.classList.remove('hidden');
        } else {
            errEl.classList.add('hidden');
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
