# BAB 5. PENUTUP DAN DRAF ABSTRAK

---

## 5.1 Simpulan

Berdasarkan hasil analisis, perancangan, implementasi, dan pengujian yang telah dilakukan, dapat ditarik simpulan yang menjawab seluruh tujuan penelitian pada Bab 1 sebagai berikut:

1. **Platform Informasi Profil Bengkel dan Transparansi Stok:** Sistem Informasi Layanan Pelanggan dan Pemesanan Suku Cadang Berbasis Web pada Bengkel Siska Maju Motor telah berhasil dibangun menggunakan bahasa pemrograman PHP, HTML5, CSS3, JavaScript, dan basis data MySQL (`inventorisparepart`). Sistem mampu menyajikan informasi profil bengkel, alamat operasional, layanan servis, serta ketersediaan stok 114 data suku cadang secara transparan dan *real-time* kepada publik tanpa harus datang langsung ke bengkel.
2. **Efisiensi Pemesanan Suku Cadang dan Sinkronisasi Basis Data Tunggal:** Fitur katalog suku cadang interaktif dengan filter kategori, tipe motor, dan pencarian cepat mempermudah pelanggan dalam menemukan barang yang dibutuhkan. Proses keranjang belanja hingga *checkout* dilengkapi validasi stok otomatis (*row locking*), penerapan kode voucher promo, pembuatan *invoice* siap cetak, serta pemotongan stok pada tabel `spareparts` yang langsung tercatat ke tabel `transactions_out` milik modul Admin sehingga data penjualan dan inventori tetap sinkron dalam satu basis data tunggal.
3. **Optimalisasi Antrean melalui Reservasi Jadwal Servis Online:** Modul `booking_servis.php` memfasilitasi pelanggan untuk memilih paket layanan servis, menginput data kendaraan dan keluhan, serta menentukan tanggal dan slot jam kedatangan dengan pembatasan kapasitas antrean per jam, sehingga membantu bengkel mendistribusikan beban kerja mekanik secara lebih teratur.
4. **Validasi Fungsionalitas dan Kesiapan Implementasi:** Hasil pengujian menggunakan metode *Black Box Testing* dengan teknik *Equivalence Partitioning* terhadap 17 skenario uji pada seluruh formulir dan fitur pelanggan (registrasi, login, filter katalog, keranjang, voucher, *checkout*, *invoice*, reservasi servis, dan pengelolaan profil akun) menunjukkan seluruh fungsi berjalan sesuai spesifikasi yang diharapkan (status **Berhasil**), serta telah dilengkapi paket konfigurasi produksi (`_deploy_ready/`) untuk publikasi ke *hosting*.

---

## 5.2 Saran

Untuk pengembangan Sistem Informasi Layanan Pelanggan pada Bengkel Siska Maju Motor di masa mendatang, beberapa saran yang dapat dipertimbangkan adalah sebagai berikut:

1. **Integrasi *Payment Gateway* Otomatis:** Menambahkan integrasi *payment gateway* resmi (seperti Midtrans atau Xendit) agar verifikasi pembayaran melalui Virtual Account, QRIS, maupun e-Wallet dapat terkonfirmasi secara otomatis (*real-time callback*) tanpa memerlukan verifikasi manual admin atau mode simulasi.
2. **Notifikasi Otomatis via WhatsApp Gateway / Email:** Mengintegrasikan layanan pengiriman pesan otomatis ketika status pesanan berubah (misalnya dari *Diproses* ke *Dikirim*) maupun sebagai pengingat jadwal kedatangan reservasi servis H-1 kepada pelanggan.
3. **Fitur Ulasan dan Riwayat Servis Berkala:** Menambahkan fitur penilaian (*rating*) terhadap kualitas layanan bengkel serta pengingat jadwal servis berkala berdasarkan kilometer atau tanggal servis terakhir kendaraan pelanggan.
4. **Pengembangan Aplikasi *Mobile*:** Mengembangkan sistem ke dalam bentuk aplikasi *mobile* berbasis Android atau iOS guna memberikan akses yang lebih cepat dan dukungan notifikasi *push* langsung di perangkat *smartphone* pelanggan.

---

## ABSTRAK

Angga Prawira, 10123155

RANCANG BANGUN SISTEM INFORMASI LAYANAN PELANGGAN DAN PEMESANAN SUKU CADANG BERBASIS WEB PADA BENGKEL SISKA MAJU MOTOR

Tulisan Ilmiah. Sistem Informasi. Fakultas Ilmu Komputer dan Teknologi Informasi. Universitas Gunadarma. 2026

Kata Kunci: Layanan Pelanggan, MySQL, Pemesanan Suku Cadang, PHP, Reservasi Servis

([xiii + ... + Lampiran]) *(Sesuaikan jumlah halaman romawi dan halaman isi setelah seluruh bab digabung ke dokumen `.docx`)*

Bengkel Siska Maju Motor masih melayani pengecekan suku cadang, pemesanan, serta pendaftaran servis secara manual tatap muka, sehingga pelanggan sering menghabiskan waktu untuk mengecek ketersediaan barang dan menghadapi penumpukan antrean servis pada waktu ramai. Penelitian ini bertujuan merancang dan membangun sistem informasi layanan pelanggan dan pemesanan suku cadang berbasis web yang terintegrasi dengan basis data inventori admin guna meningkatkan transparansi stok, mempermudah pemesanan daring, serta mengoptimalkan penjadwalan servis. Metode pengembangan sistem yang digunakan adalah model *Waterfall*, mencakup tahap analisis kebutuhan, perancangan menggunakan struktur navigasi campuran, *Flowchart*, *Data Flow Diagram* (DFD), dan *Entity Relationship Diagram* (ERD), implementasi menggunakan PHP, HTML5, CSS3, JavaScript, dan basis data MySQL (`inventorisparepart`), serta pengujian menggunakan metode *Black Box Testing* dengan teknik *Equivalence Partitioning*. Sistem yang dihasilkan menyediakan halaman profil bengkel, katalog suku cadang dengan filter kategori dan tipe motor, keranjang belanja, *checkout* dengan penerapan voucher dan cetak *invoice* yang secara otomatis memotong stok serta menyinkronkan catatan penjualan ke modul admin, serta fitur reservasi jadwal servis daring. Hasil pengujian *Black Box* terhadap 17 skenario uji menunjukkan seluruh fitur berjalan sesuai rancangan fungsional dan keamanan sistem.

Daftar Pustaka (2019 – 2026)

---

## ABSTRACT

Angga Prawira, 10123155

DESIGN AND DEVELOPMENT OF A WEB-BASED CUSTOMER SERVICE AND SPARE PART ORDERING INFORMATION SYSTEM AT SISKA MAJU MOTOR WORKSHOP

Scientific Writing. Information Systems. Faculty of Computer Science and Information Technology. Gunadarma University. 2026

Keywords: Customer Service, MySQL, PHP, Service Reservation, Spare Part Ordering

([xiii + ... + Appendix]) *(Adjust the Roman and body page counts after assembling the final `.docx` document)*

Siska Maju Motor Workshop still handles spare part inquiries, orders, and service registrations manually in person, causing customers to spend extra time checking part availability and facing long service queues during peak periods. This study aims to design and develop a web-based customer service and spare part ordering information system integrated with the administrator inventory database to improve stock transparency, streamline online ordering, and optimize service scheduling. The system was developed using the Waterfall model, covering requirements analysis, system design using a composite navigation structure, Flowcharts, Data Flow Diagrams (DFD), and an Entity Relationship Diagram (ERD), implementation using PHP, HTML5, CSS3, JavaScript, and a MySQL database (`inventorisparepart`), as well as functional evaluation using Black Box Testing with the Equivalence Partitioning technique. The resulting application provides a workshop profile page, an interactive spare part catalog with category and motorcycle-type filters, a shopping cart, a checkout flow with voucher support and printable invoices that automatically deduct stock and synchronize sales records with the administrator module, and an online service schedule reservation feature. Black Box Testing results across 17 test scenarios indicate that all customer-facing features operate accurately in accordance with functional and security requirements.

Bibliography (2019 – 2026)
