# BAB 4. IMPLEMENTASI DAN PENGUJIAN

---

## 4.1 Kebutuhan Perangkat Keras dan Perangkat Lunak

Tahap implementasi merupakan proses penerjemahan seluruh rancangan sistem pada Bab 3 ke dalam kode program serta basis data yang siap dijalankan. Untuk mendukung pengembangan dan pengujian Sistem Informasi Layanan Pelanggan dan Pemesanan Suku Cadang Berbasis Web pada Bengkel Siska Maju Motor, digunakan spesifikasi perangkat keras dan perangkat lunak sebagai berikut:

1. **Perangkat Keras (*Hardware*):**
   - Komputer/Laptop pengembang berbasis prosesor x64, memori RAM minimal 8 GB, serta penyimpanan SSD untuk menjalankan server web lokal, editor kode, dan peramban secara bersamaan. *(Sesuaikan detail tipe laptop dan spesifikasi perangkat pribadi penulis jika diperlukan).*
2. **Perangkat Lunak (*Software*):**
   - **Sistem Operasi:** Windows 11 64-bit.
   - **Lingkungan Server Lokal:** Laragon dengan layanan Apache HTTP Server, PHP versi 8.3.30, dan MySQL.
   - **Penyunting Kode:** Visual Studio Code (*code editor*).
   - **Bahasa & Pustaka Pemrograman:** PHP Native (PDO MySQL), HTML5, CSS3 (Tailwind CSS & `assets/css/style.css`), JavaScript (`assets/js/main.js`), serta ikon Lucide Icons.
   - **Alat Bantu Perancangan & Pengujian:** Draw.io untuk diagram perancangan, phpMyAdmin untuk manajemen basis data, dan Google Chrome untuk pengujian antarmuka desktop maupun responsivitas *mobile*.
   - **Lingkungan Produksi (*Hosting*):** Shared hosting ByetHost dengan panel kendali VistaPanel dan MariaDB/MySQL.

---

## 4.2 Implementasi Basis Data

Basis data tunggal bernama `inventorisparepart` diimplementasikan pada server MySQL menggunakan mesin penyimpanan `InnoDB` dengan *character set* `utf8mb4` dan *collation* `utf8mb4_unicode_ci` agar kompatibel baik pada MySQL 8.x di Laragon maupun MariaDB 10.x di *shared hosting* ByetHost. Berkas SQL final disimpan pada `database/inventorisparepart.sql` dan versi siap unggah pada `_deploy_ready/inventorisparepart_final.sql`.

Basis data tersebut mencakup **13 tabel terintegrasi**:
1. **Tabel Bersama Modul Admin & Pelanggan:** `users`, `categories`, `spareparts` (memuat 114 data suku cadang beserta `image_url`), `suppliers`, `transactions_out`, dan `transactions`.
2. **Tabel Khusus Modul Pelanggan:** `customers`, `keranjang`, `transaksi`, `transaksi_detail`, `layanan_servis` (6 paket layanan servis bengkel), `booking_servis`, dan `promos` (4 voucher promo aktif).

Dengan skema tersebut, setiap kali pelanggan menyelesaikan pemesanan di halaman *checkout*, sistem secara atomik mengurangi kolom `stok` pada tabel `spareparts` dan menambahkan baris baru pada tabel `transactions_out` serta `transactions`, sehingga data inventori dan laporan keuangan pada modul Admin selalu tersinkronisasi secara langsung.

> `[Masukkan Screenshot Struktur Basis Data inventorisparepart (13 Tabel) di phpMyAdmin]`

---

## 4.3 Implementasi Antarmuka Sistem

Seluruh rancangan *wireframe* telah diimplementasikan menjadi halaman web responsif menggunakan HTML5, CSS3, Tailwind CSS, dan PHP.

### 4.3.1 Halaman Beranda & Profil Bengkel (`index.php`)
Halaman Beranda dapat diakses secara publik tanpa keharusan *login* terlebih dahulu. Halaman ini menampilkan *header* navigasi responsif (dilengkapi laci menu *mobile*), *overlay* video intro pembuka yang dapat dilewati, *hero banner* profil Bengkel Siska Maju Motor dengan tombol cepat menuju Katalog Suku Cadang dan Booking Jadwal Servis, tiga kartu keunggulan layanan bengkel, etalase 12 suku cadang terbaru dari tabel `spareparts`, serta panel Kategori Populer di sisi kanan.

> `[Masukkan Screenshot Halaman Beranda (index.php) Tampilan Desktop]`
> `[Masukkan Screenshot Halaman Beranda (index.php) Tampilan Mobile]`

### 4.3.2 Halaman Katalog Suku Cadang (`katalog.php`)
Halaman Katalog menampilkan seluruh 114 data suku cadang dari tabel `spareparts` yang digabungkan (*JOIN*) dengan tabel `categories`. Pelanggan dapat melakukan penyaringan secara instan menggunakan kolom pencarian teks, *dropdown* kategori barang (termasuk mendukung tautan langsung `?kategori=<id>` dari halaman Beranda), serta tombol filter cepat tipe motor (`Semua`, `Matic`, `Bebek`, `Batangan`, `Universal`). Setiap kartu produk menampilkan kategori, peruntukan motor, sisa stok terkini, harga jual, serta tombol **Keranjang** dan **Beli Cepat** berbasis metode `POST` yang dilindungi token CSRF.

> `[Masukkan Screenshot Halaman Katalog Suku Cadang (katalog.php)]`

### 4.3.3 Halaman Masuk & Daftar Akun (`login.php` & `register.php`)
Halaman registrasi menyediakan formulir pendaftaran pelanggan baru (`nama`, `telp`, `email`, `password`, `alamat`) dengan validasi JavaScript di sisi klien maupun validasi PHP dan *hashing* kata sandi (`password_hash`) di sisi server. Halaman masuk memverifikasi kredensial menggunakan `password_verify()`, melakukan regenerasi ID sesi (`session_regenerate_id(true)`), dan mengarahkan pengguna kembali ke halaman layanan yang sebelumnya dituju.

> `[Masukkan Screenshot Halaman Login (login.php)]`
> `[Masukkan Screenshot Halaman Registrasi Akun (register.php)]`

### 4.3.4 Halaman Profil Akun, Keranjang & Riwayat (`profil_akun.php`)
Halaman Profil Akun dirancang dengan tata letak *sidebar* berisi 4 tab utama yang terkelola dalam satu halaman terpadu:
1. **Tab Biodata Akun:** Memungkinkan pembaruan nama, nomor telepon/WhatsApp, alamat pengiriman, serta unggah foto profil berformat JPG/PNG maksimal 2 MB dengan validasi MIME (`finfo_file`).
2. **Tab Keranjang Belanja:** Menampilkan daftar suku cadang di tabel `keranjang`, kontrol penyesuaian kuantitas (`+`/`-`) yang divalidasi terhadap batas stok aktual, tombol hapus item, serta ringkasan total belanja sementara.
3. **Tab Pesanan Saya:** Menampilkan riwayat transaksi dari tabel `transaksi` lengkap dengan nomor *invoice*, tanggal pemesanan (`tanggal`), status pesanan, tombol konfirmasi **Pesanan Diterima**, serta tautan cetak *invoice*.
4. **Tab Jadwal Servis:** Menampilkan riwayat reservasi servis dari tabel `booking_servis` beserta kode booking (`SRV-...`), kendaraan, jadwal kedatangan, status konfirmasi bengkel, dan tombol pembatalan jadwal.

> `[Masukkan Screenshot Halaman Profil Akun - Tab Keranjang (profil_akun.php?tab=keranjang)]`
> `[Masukkan Screenshot Halaman Profil Akun - Tab Pesanan & Jadwal Servis (profil_akun.php?tab=booking)]`

### 4.3.5 Halaman Checkout & Invoice (`checkout.php` & `pesanan_sukses.php`)
Halaman *Checkout* memuat ringkasan item keranjang, formulir alamat pengiriman dan catatan, pemilihan metode pengiriman (`Ambil di Bengkel`, `Reguler`, atau `Kargo/Express`), input penerapan kode voucher promo, serta metode pembayaran (`Virtual Account BCA`, `QRIS`, atau `COD`). Setelah pesanan dibuat, pelanggan diarahkan ke halaman *Invoice* (`pesanan_sukses.php`) yang menampilkan nomor faktur unik, batas waktu pembayaran, instruksi nomor VA atau kode QRIS, tombol simulasi konfirmasi bayar, tombol cetak PDF (`window.print()`), dan tautan bantuan langsung ke WhatsApp Admin bengkel.

> `[Masukkan Screenshot Halaman Checkout (checkout.php)]`
> `[Masukkan Screenshot Halaman Invoice / Pesanan Sukses (pesanan_sukses.php)]`

### 4.3.6 Halaman Reservasi Jadwal Servis Online (`booking_servis.php`)
Halaman ini menampilkan daftar paket layanan servis bengkel (`layanan_servis`) beserta estimasi biaya jasa dan durasi pengerjaan pada panel kiri, serta formulir pemesanan jadwal servis pada panel kanan. Sistem memvalidasi format nomor polisi, rentang tanggal kedatangan (hari ini hingga 30 hari ke depan), dan memeriksa kapasitas slot waktu (maksimal 2 antrean per slot jam) sebelum menyimpan kode booking unik ke tabel `booking_servis`.

> `[Masukkan Screenshot Halaman Reservasi Jadwal Servis (booking_servis.php)]`

### 4.3.7 Halaman Promo & Kontak Kami (`promo.php` & `kontak.php`)
Halaman Promo menampilkan kampanye diskon aktif, hitung mundur waktu promo, rekomendasi produk pilihan langsung dari basis data `spareparts`, serta kartu voucher promo dari tabel `promos` yang dilengkapi tombol salin kode untuk digunakan di halaman *Checkout*. Halaman Kontak Kami menampilkan profil tim pengembang dan Admin/CS bengkel beserta tautan WhatsApp, Instagram, dan alamat operasional bengkel.

> `[Masukkan Screenshot Halaman Promo (promo.php)]`
> `[Masukkan Screenshot Halaman Kontak Kami (kontak.php)]`

---

## 4.4 Potongan Listing Program Inti

Berikut adalah potongan kode inti dari modul pelanggan yang mengimplementasikan keamanan, sinkronisasi stok, dan reservasi servis.

### 4.4.1 Koneksi Basis Data & Keamanan Sesi (`config/koneksi.php`)
```php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

$pdo = new PDO($dsn, $db_config['user'], $db_config['pass'], $options);
```

### 4.4.2 Helper Keamanan XSS, CSRF & Validasi Voucher (`includes/helpers.php`)
```php
function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}
```

### 4.4.3 Transaksi Checkout Atomik & Sinkronisasi ke Modul Admin (`checkout.php`)
```php
$pdo->beginTransaction();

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
    $locked_items[] = ['prod_id' => (int)$sp['id'], 'qty' => $qty, 'harga_jual' => $harga];
}

// Simpan transaksi pelanggan, kurangi stok spareparts, dan sinkronkan ke transactions_out Admin
$stmt_stok = $pdo->prepare('UPDATE spareparts SET stok = stok - ? WHERE id = ? AND stok >= ?');
$stmt_trx_out = $pdo->prepare('INSERT INTO transactions_out (sparepart_id, quantity, selling_price, transaction_date, mechanic_name) VALUES (?, ?, ?, ?, ?)');

foreach ($locked_items as $li) {
    $stmt_detail->execute([$transaksi_id, $li['prod_id'], $li['qty'], $li['harga_jual']]);
    $stmt_stok->execute([$li['qty'], $li['prod_id'], $li['qty']]);
    $stmt_trx_out->execute([$li['prod_id'], $li['qty'], $li['harga_jual'], date('Y-m-d'), 'Pelanggan Web (' . $invoice . ')']);
}

$pdo->commit();
```

### 4.4.4 Validasi Slot & Penyimpanan Reservasi Servis (`booking_servis.php`)
```php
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
    $stmt_ins->execute([$kode_booking, $user_id, $layanan_id, $merk_motor, $plat_nomor, $tanggal, $jam, $keluhan, 'Menunggu Konfirmasi']);
}
```

### 4.4.5 Filter Katalog Real-Time di Sisi Klien (`assets/js/main.js`)
```javascript
const applyCatalogFilter = () => {
    const searchTerm = (searchInput ? searchInput.value : '').trim().toLowerCase();
    const selectedCatId = categorySelect ? categorySelect.value : '0';
    let visibleCount = 0;

    productCards.forEach((card) => {
        const title = card.getAttribute('data-title') || '';
        const category = card.getAttribute('data-category') || '';
        const categoryId = card.getAttribute('data-category-id') || '0';
        const motor = card.getAttribute('data-motor') || '';

        const matchCat = selectedCatId === '0' || categoryId === selectedCatId;
        const matchMotor = currentMotorFilter === 'all' || motor.includes(currentMotorFilter) || title.includes(currentMotorFilter);
        const matchSearch = searchTerm === '' || title.includes(searchTerm) || category.includes(searchTerm) || motor.includes(searchTerm);

        if (matchCat && matchMotor && matchSearch) {
            card.style.display = 'flex';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });
};
```

---

## 4.5 Implementasi Publikasi *Hosting* Website

Untuk mempublikasikan sistem agar dapat diakses secara daring oleh pelanggan serta berbagi satu basis data produksi dengan Modul Admin, disiapkan paket produksi pada direktori `_deploy_ready/`:
1. Mengunggah berkas aplikasi PHP dan aset ke direktori `htdocs/` melalui *File Manager* VistaPanel ByetHost beserta `.htaccess` untuk menonaktifkan indeks direktori dan melindungi berkas `.sql`/`.md`.
2. Mengimpor berkas `_deploy_ready/inventorisparepart_final.sql` ke dalam basis data MySQL melalui phpMyAdmin VistaPanel.
3. Menyalin `_deploy_ready/config.production.php` ke `config/config.production.php` serta menyesuaikan parameter `host`, `dbname`, `user`, dan `pass` dengan kredensial VistaPanel.

> `[Masukkan Screenshot Pengelolaan File & Impor Database di VistaPanel / ByetHost]`

---

## 4.6 Pengujian Sistem (*Black Box Testing* dengan Teknik *Equivalence Partitioning*)

Pengujian fungsional dilakukan menggunakan metode *Black Box Testing* dengan teknik *Equivalence Partitioning*, yaitu membagi setiap masukan formulir dan fitur sistem menjadi kelas partisi **Valid** (masukan sesuai aturan) dan **Tidak Valid** (masukan melanggar batas/format) untuk memastikan seluruh fungsi sistem merespons secara akurat.

**Tabel 4.1 Hasil Pengujian *Black Box Testing* dengan Teknik *Equivalence Partitioning***

| Kode Uji | Fitur / Modul | Kelas Partisi (*Equivalence Class*) | Skenario Masukan (*Input*) | Keluaran yang Diharapkan (*Expected Output*) | Hasil Pengujian | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **BB-01** | Registrasi Akun (`register.php`) | Valid | Nama $\ge 3$ karakter, No. WA diawali `08`/`62`, email unik valid, password $\ge 6$ karakter, alamat $\ge 10$ karakter. | Data tersimpan ke tabel `customers` dengan hash *bcrypt* dan muncul pesan sukses pendaftaran. | Sesuai harapan | **Berhasil** |
| **BB-02** | Registrasi Akun (`register.php`) | Tidak Valid (Email Duplikat / Format Salah) | Email sudah terdaftar atau format email/No. HP tidak sesuai atau password $< 6$ karakter. | Validasi JS/PHP menolak pengiriman dan menampilkan pesan kesalahan spesifik tanpa menyimpan data. | Sesuai harapan | **Berhasil** |
| **BB-03** | Masuk Akun (`login.php`) | Valid | Email terdaftar dan password benar beserta token CSRF valid. | Sesi `customer_id` dibuat dengan `session_regenerate_id(true)` dan diarahkan ke Beranda/halaman tujuan. | Sesuai harapan | **Berhasil** |
| **BB-04** | Masuk Akun (`login.php`) | Tidak Valid | Email tidak terdaftar atau password salah. | Sistem menolak akses dan menampilkan pesan *"Email atau password yang Anda masukkan tidak sesuai!"*. | Sesuai harapan | **Berhasil** |
| **BB-05** | Katalog & Filter (`katalog.php`) | Valid | Memilih kategori `Oli Mesin`, tombol tipe motor `Matic`, atau mengetik kata kunci `CASTROL`. | Daftar kartu produk tersaring instan sesuai kriteria dan penghitung jumlah produk diperbarui. | Sesuai harapan | **Berhasil** |
| **BB-06** | Katalog & Filter (`katalog.php`) | Tidak Valid (Nihil Hasil) | Mengetik kata kunci produk yang tidak tersedia di database (mis. `XYZ999`). | Jumlah tampil menjadi `0` dan muncul panel pesan *"Suku cadang tidak ditemukan"*. | Sesuai harapan | **Berhasil** |
| **BB-07** | Keranjang Belanja (`keranjang_aksi.php`) | Valid (Sudah Login, Stok Cukup) | Menekan tombol **Keranjang** / **+** pada barang dengan `stok > qty`. | Item masuk ke tabel `keranjang`, kuantitas bertambah, dan lencana jumlah keranjang di *header* terbarui. | Sesuai harapan | **Berhasil** |
| **BB-08** | Keranjang Belanja (`keranjang_aksi.php`) | Tidak Valid (Belum Login / Melebihi Stok) | Pengunjung belum login menekan **Keranjang**, atau menekan **+** saat `qty == stok`. | Pengunjung diarahkan ke `login.php`; jika melebihi stok, kuantitas tertahan dengan notifikasi batas stok. | Sesuai harapan | **Berhasil** |
| **BB-09** | Penerapan Voucher (`checkout.php`) | Valid | Memasukkan kode voucher aktif `MATIC20` dengan subtotal $\ge$ Rp 50.000. | Potongan diskon 20% (maks. Rp 25.000) terhitung di ringkasan tagihan. | Sesuai harapan | **Berhasil** |
| **BB-10** | Penerapan Voucher (`checkout.php`) | Tidak Valid | Kode voucher salah (`SALAH123`) atau subtotal di bawah `min_belanja`. | Diskon tetap Rp 0 dan muncul pesan penolakan voucher sesuai syarat minimum belanja. | Sesuai harapan | **Berhasil** |
| **BB-11** | Checkout & Sinkronisasi Stok (`checkout.php`) | Valid | Alamat $\ge 10$ karakter, opsi pengiriman & metode pembayaran valid, stok mencukupi. | Data tersimpan ke `transaksi` & `transaksi_detail`, stok `spareparts` berkurang, data tercatat ke `transactions_out`, keranjang kosong, dan tampil *Invoice*. | Sesuai harapan | **Berhasil** |
| **BB-12** | Checkout & Keamanan (`checkout.php`) | Tidak Valid (Manipulasi Ongkir / Stok Kurang) | Alamat $< 10$ karakter atau stok kurang saat transaksi diproses. | Transaksi di-*rollback*, stok tidak berubah, dan sistem menampilkan pesan kesalahan. | Sesuai harapan | **Berhasil** |
| **BB-13** | Invoice & Simulasi Bayar (`pesanan_sukses.php`) | Valid | Membuka invoice milik akun yang sedang login dan menekan **Simulasikan Pembayaran Berhasil** atau **Cetak Invoice**. | Status transaksi berubah menjadi `Diproses` dan dialog cetak PDF menampilkan faktur yang rapi. | Sesuai harapan | **Berhasil** |
| **BB-14** | Reservasi Jadwal Servis (`booking_servis.php`) | Valid | Memilih layanan aktif, merk motor $\ge 3$ karakter, plat nomor valid (mis. `B 4567 KLM`), tanggal $H$ s.d. $H+30$, slot jam tersedia ($< 2$ antrean). | Data tersimpan ke `booking_servis` dengan kode `SRV-...` berstatus `Menunggu Konfirmasi` dan tampil di tab Jadwal Servis. | Sesuai harapan | **Berhasil** |
| **BB-15** | Reservasi Jadwal Servis (`booking_servis.php`) | Tidak Valid | Tanggal lampau / format plat salah / memilih slot tanggal & jam yang sudah berisi 2 antrean aktif. | Sistem menolak pengajuan reservasi dan menampilkan peringatan validasi atau slot penuh. | Sesuai harapan | **Berhasil** |
| **BB-16** | Profil Akun & Unggah Foto (`profil_akun.php`) | Valid | Mengubah biodata valid, mengunggah foto JPG/PNG $\le 2$ MB, konfirmasi `Pesanan Diterima`, atau membatalkan booking berstatus awal. | Biodata & foto profil terbarui (foto lama terhapus), status pesanan menjadi `Selesai`, dan booking berubah menjadi `Dibatalkan`. | Sesuai harapan | **Berhasil** |
| **BB-17** | Unggah Foto Profil (`profil_akun.php`) | Tidak Valid | Mengunggah berkas selain JPG/PNG (mis. `.pdf`/`.php`) atau ukuran $> 2$ MB. | Sistem menolak unggahan melalui validasi MIME `finfo_file` dan ukuran berkas. | Sesuai harapan | **Berhasil** |

Berdasarkan **17 skenario pengujian** menggunakan *Black Box Testing* dengan teknik *Equivalence Partitioning* pada seluruh formulir dan fitur utama di Modul Pelanggan, seluruh skenario kelas valid maupun kelas tidak valid memberikan keluaran yang sesuai dengan rancangan fungsional dan standar keamanan aplikasi.
