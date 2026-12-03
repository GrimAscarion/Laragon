<?php
$page_title = 'Kontak & Lokasi Bengkel - Siska Maju Motor';
require_once 'includes/header.php';
$ws = workshop_info();
?>

<main class="flex-grow container mx-auto px-4 py-12 md:py-16">
    <div class="w-full max-w-5xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Hubungi Tim &amp; Lokasi Bengkel</h1>
            <p class="text-base md:text-lg text-gray-600 max-w-2xl mx-auto">
                Hubungi tim kami untuk konsultasi suku cadang, konfirmasi jadwal servis, maupun dukungan teknis website <?= e($ws['nama']) ?>.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 md:p-10 flex flex-col items-center text-center hover:shadow-xl transition-all duration-300">
                <div class="w-28 h-28 rounded-full overflow-hidden mb-5 border-4 border-purple-100">
                    <img src="assets/img/agp.jpeg" alt="Profil Developer Angga" class="w-full h-full object-cover">
                </div>
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Angga Prawira</h2>
                <span class="text-xs font-bold text-purple-700 bg-purple-50 border border-purple-200 px-4 py-1.5 rounded-full mb-5">
                    Web Developer &amp; IT Support
                </span>
                <p class="text-gray-600 text-sm mb-6 flex-grow leading-relaxed">
                    Menemukan kendala teknis pada website, error saat checkout, atau memiliki masukan fitur layanan pelanggan? Silakan hubungi tim IT kami.
                </p>
                <a href="https://www.instagram.com/agpivt?igsh=MW50NXJleHp6cjc1ZA==" target="_blank" rel="noopener noreferrer" class="w-full bg-gradient-to-r from-purple-600 to-purple-800 hover:from-purple-700 hover:to-purple-900 text-white font-bold py-3.5 rounded-2xl transition flex items-center justify-center gap-2 shadow-md">
                    <i data-lucide="instagram" class="w-5 h-5"></i> DM Instagram
                </a>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 md:p-10 flex flex-col items-center text-center hover:shadow-xl transition-all duration-300">
                <div class="w-28 h-28 rounded-full overflow-hidden mb-5 border-4 border-yellow-100">
                    <img src="assets/img/siska.jpeg" alt="Profil Admin Siska" class="w-full h-full object-cover">
                </div>
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Siska Enjelina</h2>
                <span class="text-xs font-bold text-yellow-800 bg-yellow-50 border border-yellow-200 px-4 py-1.5 rounded-full mb-5">
                    Head Admin &amp; Customer Service
                </span>
                <p class="text-gray-600 text-sm mb-6 flex-grow leading-relaxed">
                    Konsultasi kecocokan suku cadang motor, konfirmasi pembayaran pesanan, serta pengaturan jadwal servis langsung bersama admin bengkel.
                </p>
                <div class="w-full grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <a href="https://wa.me/<?= e($ws['wa_number']) ?>" target="_blank" rel="noopener noreferrer" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3.5 rounded-2xl transition flex items-center justify-center gap-2 shadow-md text-sm">
                        <i data-lucide="message-circle" class="w-5 h-5"></i> WhatsApp
                    </a>
                    <a href="https://www.instagram.com/siska.njln_?igsh=MTBqcHJzamFycnlqeA==" target="_blank" rel="noopener noreferrer" class="bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-white font-bold py-3.5 rounded-2xl transition flex items-center justify-center gap-2 shadow-md text-sm">
                        <i data-lucide="instagram" class="w-5 h-5"></i> Instagram
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 md:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 flex items-center gap-2">
                    <i data-lucide="map-pin" class="w-5 h-5 text-purple-600"></i> Alamat Operasional <?= e($ws['nama']) ?>
                </h3>
                <p class="text-gray-600 text-sm mb-1"><?= e($ws['alamat']) ?></p>
                <p class="text-gray-500 text-sm font-medium"><?= e($ws['jam_buka']) ?> • Telp/WA: <?= e($ws['telp']) ?></p>
            </div>
            <a href="booking_servis.php" class="bg-purple-700 hover:bg-purple-800 text-white font-bold px-6 py-3 rounded-xl transition shadow flex-shrink-0 inline-flex items-center gap-2 text-sm">
                <i data-lucide="calendar-check" class="w-4 h-4"></i> Jadwalkan Kunjungan Servis
            </a>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
