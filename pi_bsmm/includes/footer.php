<?php $ws = workshop_info(); ?>
<footer class="bg-gray-900 text-white mt-auto pt-14 pb-8 border-t-4 border-yellow-500">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-10">

            <div class="lg:col-span-2">
                <div class="flex items-center gap-3 mb-4">
                    <img src="assets/img/logo_web.png" alt="<?= e($ws['nama']) ?>" class="h-12 bg-white px-2 py-1 rounded-lg">
                    <h3 class="text-2xl font-bold tracking-wide">SISKA MAJU<span class="text-yellow-400"> MOTOR</span></h3>
                </div>
                <p class="text-gray-400 leading-relaxed max-w-md mb-6 text-sm">
                    Bengkel resmi pelayanan servis sepeda motor dan penjualan suku cadang original terlengkap di Tajur Halang, Kabupaten Bogor. Cek ketersediaan stok suku cadang, pesan online, dan reservasi jadwal servis lebih mudah tanpa antre.
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="https://www.instagram.com/agpivt?igsh=MW50NXJleHp6cjc1ZA==" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 px-4 py-2 rounded-full bg-gray-800 text-gray-300 hover:bg-gradient-to-r hover:from-purple-600 hover:to-pink-500 hover:text-white transition-all shadow-lg text-sm font-medium border border-gray-700 hover:border-transparent">
                        <i data-lucide="instagram" class="w-4 h-4"></i> IG Developer
                    </a>
                    <a href="https://www.instagram.com/siska.njln_?igsh=MTBqcHJzamFycnlqeA==" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 px-4 py-2 rounded-full bg-gray-800 text-gray-300 hover:bg-gradient-to-r hover:from-purple-600 hover:to-pink-500 hover:text-white transition-all shadow-lg text-sm font-medium border border-gray-700 hover:border-transparent">
                        <i data-lucide="instagram" class="w-4 h-4"></i> IG Admin Bengkel
                    </a>
                    <a href="https://wa.me/<?= e($ws['wa_number']) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 px-4 py-2 rounded-full bg-gray-800 text-gray-300 hover:bg-green-600 hover:text-white transition-all shadow-lg text-sm font-medium border border-gray-700 hover:border-transparent">
                        <i data-lucide="message-circle" class="w-4 h-4"></i> WhatsApp Bengkel
                    </a>
                </div>
            </div>

            <div>
                <h4 class="text-lg font-bold mb-5 text-white border-l-4 border-purple-500 pl-3">Jelajahi</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="index.php" class="text-gray-400 hover:text-yellow-400 transition inline-flex items-center gap-2"><i data-lucide="chevron-right" class="w-4 h-4"></i> Beranda &amp; Profil Bengkel</a></li>
                    <li><a href="katalog.php" class="text-gray-400 hover:text-yellow-400 transition inline-flex items-center gap-2"><i data-lucide="chevron-right" class="w-4 h-4"></i> Katalog Suku Cadang</a></li>
                    <li><a href="booking_servis.php" class="text-gray-400 hover:text-yellow-400 transition inline-flex items-center gap-2"><i data-lucide="chevron-right" class="w-4 h-4"></i> Reservasi Jadwal Servis</a></li>
                    <li><a href="promo.php" class="text-gray-400 hover:text-yellow-400 transition inline-flex items-center gap-2"><i data-lucide="chevron-right" class="w-4 h-4"></i> Promo &amp; Voucher</a></li>
                    <li><a href="kontak.php" class="text-gray-400 hover:text-yellow-400 transition inline-flex items-center gap-2"><i data-lucide="chevron-right" class="w-4 h-4"></i> Kontak Kami</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-bold mb-5 text-white border-l-4 border-yellow-500 pl-3">Informasi Bengkel</h4>
                <ul class="space-y-4 text-sm">
                    <li class="flex items-start gap-3 text-gray-400">
                        <i data-lucide="map-pin" class="w-5 h-5 text-yellow-500 flex-shrink-0 mt-0.5"></i>
                        <span><?= e($ws['alamat']) ?></span>
                    </li>
                    <li class="flex items-center gap-3 text-gray-400">
                        <i data-lucide="phone" class="w-5 h-5 text-purple-400 flex-shrink-0"></i>
                        <span><?= e($ws['telp']) ?></span>
                    </li>
                    <li class="flex items-center gap-3 text-gray-400">
                        <i data-lucide="clock" class="w-5 h-5 text-green-400 flex-shrink-0"></i>
                        <span><?= e($ws['jam_buka']) ?></span>
                    </li>
                </ul>
            </div>

        </div>

        <div class="border-t border-gray-800 pt-6 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-gray-500 text-sm text-center md:text-left">
                &copy; <?= date('Y') ?> <span class="text-gray-300 font-semibold"><?= e($ws['nama']) ?></span>. Semua Hak Cipta Dilindungi.
            </p>
            <div class="text-xs text-gray-500">
                Sistem Informasi Layanan Pelanggan &amp; Pemesanan Suku Cadang
            </div>
        </div>
    </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
