# BAB 3. ANALISIS DAN PERANCANGAN SISTEM

---

## 3.1 Profil Bengkel Siska Maju Motor

Bengkel Siska Maju Motor merupakan usaha ritel dan jasa perbengkelan sepeda motor yang beralamat di Jl. Raya Kalisuren No. 2, RT 01/RW 01, Kampung Berkat, Desa Kalisuren, Kecamatan Tajur Halang, Kabupaten Bogor, Jawa Barat 16320. Lokasi bengkel yang berada di tepi jalan raya utama dan dikelilingi kawasan permukiman membuat bengkel ini melayani pelanggan tetap maupun pengguna kendaraan bermotor dari wilayah sekitar setiap hari pada pukul 08.00–17.00 WIB.

Dalam operasionalnya, Bengkel Siska Maju Motor menjalankan dua layanan inti, yaitu penjualan berbagai jenis suku cadang (*sparepart*) sepeda motor secara eceran (meliputi oli mesin, oli samping, minyak rem, kampas rem, komponen kelistrikan seperti aki dan busi, bearing, seal, gasket, hingga aksesoris) serta jasa servis dan perawatan berkala sepeda motor matic, bebek, maupun sport.

Untuk mendukung transformasi digital secara menyeluruh, pengembangan sistem pada Bengkel Siska Maju Motor dibagi menjadi dua modul yang saling terintegrasi pada satu basis data tunggal bernama `inventorisparepart`, yaitu:
1. **Modul Admin (Back-End):** Dikelola oleh pengelola/admin bengkel untuk manajemen kategori, pengelolaan data suku cadang, pencatatan transaksi penjualan kasir, laporan keuangan, dan prediksi kebutuhan *restock*.
2. **Modul Pelanggan (Front-End — Fokus Penelitian Ini):** Berfungsi sebagai kanal layanan digital bagi pelanggan untuk melihat profil bengkel, menelusuri katalog dan stok suku cadang secara *real-time*, melakukan pemesanan melalui keranjang dan *checkout*, memanfaatkan promo/voucher, melacak status pesanan, serta melakukan reservasi jadwal servis secara daring (*online*).

---

## 3.2 Analisis Sistem Berjalan

Berdasarkan hasil observasi dan studi lapangan pada Bengkel Siska Maju Motor, alur layanan pelanggan saat ini masih berlangsung secara konvensional (tatap muka langsung di lokasi bengkel). Pelanggan yang ingin mengetahui ketersediaan suatu suku cadang atau menanyakan estimasi harga harus datang langsung ke bengkel atau menghubungi admin secara manual. Demikian pula untuk layanan servis kendaraan, pelanggan datang tanpa penjadwalan terstruktur sehingga antrean pengerjaan sering menumpuk pada jam sibuk atau menjelang hari libur.

Analisis kelemahan pada sistem layanan pelanggan yang sedang berjalan dirangkum pada **Tabel 3.1**.

**Tabel 3.1 Analisis Kelemahan Sistem Berjalan**

| No. | Aspek Analisis | Kondisi Sistem Berjalan | Dampak Terhadap Pelanggan & Bengkel |
| :-- | :--- | :--- | :--- |
| 1 | Informasi Ketersediaan Suku Cadang | Pelanggan harus datang langsung ke bengkel untuk mengecek stok barang. | Membuang waktu dan tenaga pelanggan apabila suku cadang yang dicari ternyata kosong. |
| 2 | Transparansi Harga & Spesifikasi | Daftar harga dan kecocokan tipe motor belum tersedia secara daring. | Pelanggan kesulitan membandingkan kebutuhan suku cadang sebelum melakukan pembelian. |
| 3 | Proses Pemesanan Barang | Pemesanan hanya dilayani secara langsung di toko. | Tidak ada pencatatan keranjang atau riwayat transaksi pribadi bagi pelanggan. |
| 4 | Antrean Layanan Servis | Pelanggan datang tanpa jadwal (*walk-in*) dan dicatat manual. | Terjadi penumpukan antrean pada akhir pekan dan periode ramai (seperti menjelang mudik). |
| 5 | Informasi Promo & Diskon | Informasi potongan harga hanya disampaikan secara lisan di tempat. | Pelanggan jarang mengetahui promo aktif sehingga efektivitas promosi kurang optimal. |

---

## 3.3 Analisis Sistem Usulan

Untuk mengatasi berbagai keterbatasan pada sistem berjalan, diusulkan pembangunan **Sistem Informasi Layanan Pelanggan dan Pemesanan Suku Cadang Berbasis Web pada Bengkel Siska Maju Motor**. Sistem usulan ini menghubungkan antarmuka pelanggan dengan basis data tunggal `inventorisparepart` sehingga setiap perubahan stok pada sisi admin langsung terlihat di katalog pelanggan, dan setiap pemesanan suku cadang oleh pelanggan otomatis memotong stok di tabel `spareparts` sekaligus tercatat ke dalam tabel transaksi keluar (`transactions_out`) milik admin.

Kebutuhan sistem usulan dijabarkan pada **Tabel 3.2**.

**Tabel 3.2 Analisis Kebutuhan Sistem Usulan**

| Kategori Kebutuhan | Rincian Spesifikasi |
| :--- | :--- |
| **Kebutuhan Fungsional** | 1. Halaman Beranda & Profil Bengkel yang menampilkan informasi bengkel, produk terbaru, dan kategori populer.<br>2. Katalog Suku Cadang interaktif dengan fitur filter kategori, tipe motor (`Matic`, `Bebek`, `Batangan`, `Universal`), dan pencarian *real-time*.<br>3. Registrasi dan Autentikasi Pelanggan (masuk, keluar, serta pembaruan biodata dan foto profil).<br>4. Keranjang Belanja & *Checkout* dengan validasi stok otomatis, pilihan pengiriman, penerapan kode voucher promo, pembuatan *invoice* PDF/cetak, serta pemotongan stok yang tersinkronisasi ke `transactions_out`.<br>5. Modul Reservasi Jadwal Servis Online dengan pemilihan paket layanan, merk/tipe motor, nomor polisi, tanggal, dan validasi kapasitas slot jam kedatangan.<br>6. Pelacakan riwayat pesanan dan jadwal servis pada halaman Profil Akun. |
| **Kebutuhan Non-Fungsional** | 1. **Keamanan:** Enkripsi kata sandi (`password_hash`/`bcrypt`), *prepared statements* PDO untuk mencegah *SQL Injection*, sanitasi keluaran (`htmlspecialchars`) untuk mencegah XSS, proteksi CSRF pada seluruh formulir, serta validasi berkas unggahan berbasis tipe MIME.<br>2. **Responsivitas:** Antarmuka adaptif untuk layar desktop, tablet, dan *smartphone* (dilengkapi menu navigasi *mobile*).<br>3. **Ketersediaan & Integrasi:** Berbagi satu basis data MySQL dengan modul Admin dan siap dideploy pada layanan *shared hosting* (ByetHost/VistaPanel). |
| **Pengguna Sistem** | 1. **Pengunjung Publik:** Dapat menelusuri beranda, profil bengkel, katalog suku cadang, promo, daftar layanan servis, dan halaman kontak.<br>2. **Pelanggan Terdaftar:** Memiliki seluruh akses pengunjung publik ditambah fitur keranjang, *checkout*, pelacakan pesanan, reservasi jadwal servis, dan pengelolaan profil akun.<br>3. **Admin Bengkel (Sistem Terhubung):** Menerima sinkronisasi pengurangan stok dan catatan transaksi keluar pada basis data bersama. |

---

## 3.4 Struktur Navigasi

Perancangan alur perpindahan antarmuka pada Modul Pelanggan menggunakan **Struktur Navigasi Campuran (*Composite*)**, yaitu penggabungan antara struktur navigasi *non-linear*, *hirarki*, dan *linear* (Handayani & Pratama, 2019):
1. **Non-Linear:** Diterapkan pada menu navigasi utama (*header*) sehingga pengguna dapat berpindah secara bebas antara halaman **Beranda**, **Katalog**, **Booking Servis**, **Promo**, dan **Kontak Kami**.
2. **Hirarki:** Diterapkan pada **Katalog** (induk kategori menuju produk spesifik) dan **Profil Akun** (induk akun menuju sub-tab Biodata, Keranjang Belanja, Pesanan Saya, dan Jadwal Servis).
3. **Linear:** Diterapkan secara bertahap pada alur transaksi **Keranjang $\rightarrow$ Checkout $\rightarrow$ Invoice (`pesanan_sukses.php`)** serta alur **Masuk/Daftar Akun**.

```mermaid
flowchart TD
    A["Beranda (index.php)"] --- B["Katalog Suku Cadang (katalog.php)"]
    A --- C["Booking Servis (booking_servis.php)"]
    A --- D["Promo & Voucher (promo.php)"]
    A --- E["Kontak Kami (kontak.php)"]
    A --- F["Masuk / Daftar (login.php / register.php)"]

    B --> B1["Filter Kategori & Tipe Motor"]
    B1 --> B2["Detail & Tambah ke Keranjang (keranjang_aksi.php)"]

    F --> G["Profil Akun (profil_akun.php)"]
    G --> G1["Tab Biodata & Foto Profil"]
    G --> G2["Tab Keranjang Belanja"]
    G --> G3["Tab Pesanan Saya"]
    G --> G4["Tab Jadwal Servis Saya"]

    G2 --> H["Checkout Pesanan (checkout.php)"]
    H --> I["Invoice & Cetak PDF (pesanan_sukses.php)"]
    C --> G4
```

> `[Masukkan Gambar Struktur Navigasi Campuran hasil Draw.io di sini]`

---

## 3.5 Perancangan Alur Proses (*Flowchart*)

### 3.5.1 *Flowchart* Sistem Utama Modul Pelanggan
Alur kerja utama sistem menggambarkan interaksi pengguna sejak membuka halaman beranda hingga memilih layanan belanja suku cadang atau reservasi servis.

```mermaid
flowchart TD
    Start(["Mulai"]) --> A["Akses Website Pelanggan (index.php)"]
    A --> B{"Pilih Menu Layanan?"}
    B -- "Katalog Suku Cadang" --> C["Tampilkan Katalog & Stok Real-Time (katalog.php)"]
    B -- "Promo & Voucher" --> D["Tampilkan Daftar Voucher Aktif (promo.php)"]
    B -- "Booking Servis" --> E["Tampilkan Layanan & Form Booking (booking_servis.php)"]
    B -- "Profil Akun" --> F{"Sudah Login?"}

    C --> G{"Tambah ke Keranjang?"}
    G -- "Ya" --> H{"Sudah Login?"}
    H -- "Belum" --> I["Arahkan ke Halaman Login (login.php)"]
    H -- "Sudah" --> J["Simpan ke Tabel keranjang & Cek Stok"]
    J --> K["Proses Checkout & Invoice"]

    E --> L{"Kirim Reservasi?"}
    L -- "Ya" --> M{"Sudah Login?"}
    M -- "Belum" --> I
    M -- "Sudah" --> N["Validasi Slot & Simpan ke booking_servis"]

    F -- "Belum" --> I
    F -- "Sudah" --> O["Tampilkan Dashboard Profil, Pesanan & Jadwal Servis"]

    K --> End(["Selesai"])
    N --> End
    O --> End
    D --> A
```

> `[Masukkan Gambar Flowchart Sistem Utama hasil Draw.io di sini]`

### 3.5.2 *Flowchart* Pemesanan & *Checkout* Suku Cadang (Sinkronisasi Stok)
Proses *checkout* merupakan inti integrasi antara Modul Pelanggan dan Modul Admin. Sistem mengunci baris data pada tabel `spareparts` di dalam transaksi basis data (`PDO::beginTransaction()`), memvalidasi stok aktual, menghitung ongkos kirim dan diskon voucher di sisi server, memotong stok, lalu menulis catatan penjualan ke tabel `transaksi`, `transaksi_detail`, `transactions_out`, dan `transactions`.

```mermaid
flowchart TD
    Start(["Mulai Checkout"]) --> A["Baca Item Keranjang Pelanggan"]
    A --> B{"Keranjang Kosong?"}
    B -- "Ya" --> C["Kembalikan ke Profil -> Tab Keranjang"]
    C --> End(["Selesai"])
    B -- "Tidak" --> D["Input Alamat, Opsi Pengiriman, Voucher & Metode Bayar"]
    D --> E["Validasi CSRF, Pengiriman & Voucher di Server"]
    E --> F{"Input Valid?"}
    F -- "Tidak" --> G["Tampilkan Pesan Kesalahan"] --> D
    F -- "Ya" --> H["Mulai Transaksi DB & Kunci Stok (FOR UPDATE)"]
    H --> I{"Stok >= Qty untuk Semua Item?"}
    I -- "Tidak" --> J["Rollback Transaksi & Tampilkan Peringatan Stok"] --> C
    I -- "Ya" --> K["Simpan Header ke Tabel transaksi & Detail ke transaksi_detail"]
    K --> L["Kurangi Stok pada Tabel spareparts (stok = stok - qty)"]
    L --> M["Sinkronkan Penjualan ke Tabel transactions_out & transactions (Admin)"]
    M --> N["Kosongkan Tabel keranjang Pelanggan"]
    N --> O["Commit Transaksi DB"]
    O --> P["Tampilkan Halaman Invoice & Cetak PDF (pesanan_sukses.php)"]
    P --> End
```

> `[Masukkan Gambar Flowchart Pemesanan & Checkout hasil Draw.io di sini]`

### 3.5.3 *Flowchart* Reservasi Jadwal Servis Online
Alur reservasi jadwal servis memastikan setiap kendaraan yang dipesan memiliki slot waktu yang belum penuh (maksimal 2 antrean per slot jam kedatangan) dan data kendaraan tervalidasi.

```mermaid
flowchart TD
    Start(["Mulai Booking Servis"]) --> A["Pelanggan Memilih Layanan, Motor, Plat Nomor, Tanggal & Jam"]
    A --> B{"Sudah Login?"}
    B -- "Belum" --> C["Simpan Tujuan & Arahkan ke login.php"]
    B -- "Sudah" --> D["Validasi CSRF, Format Plat & Rentang Tanggal (H s.d. H+30)"]
    D --> E{"Data Valid?"}
    E -- "Tidak" --> F["Tampilkan Pesan Validasi"] --> A
    E -- "Ya" --> G["Hitung Antrean Aktif pada Tanggal & Jam Terpilih"]
    G --> H{"Jumlah Antrean < 2?"}
    H -- "Tidak" --> I["Tampilkan Info Slot Penuh & Minta Pilih Jam Lain"] --> A
    H -- "Ya" --> J["Buat Kode Booking (SRV-YYYYMMDD-XXXX) & Simpan ke booking_servis"]
    J --> K["Arahkan ke Profil Akun -> Tab Jadwal Servis"]
    K --> End(["Selesai"])
```

> `[Masukkan Gambar Flowchart Reservasi Jadwal Servis hasil Draw.io di sini]`

---

## 3.6 *Data Flow Diagram* (DFD)

### 3.6.1 Diagram Konteks (DFD Level 0)
Diagram konteks menggambarkan batasan sistem informasi layanan pelanggan yang berinteraksi dengan dua entitas luar utama, yaitu **Pelanggan** sebagai pengguna layanan daring dan **Admin Bengkel** sebagai pengelola inventori dan operasional bengkel melalui basis data tunggal.

```mermaid
flowchart LR
    Pelanggan(["Pelanggan"])
    Admin(["Admin Bengkel"])
    Sistem(("0. Sistem Informasi Layanan\nPelanggan & Pemesanan\nSuku Cadang"))

    Pelanggan -- "Data Registrasi, Login, Filter Pencarian,\nData Keranjang & Checkout,\nData Reservasi Servis" --> Sistem
    Sistem -- "Informasi Profil Bengkel, Katalog & Stok,\nPromo, Invoice Pemesanan,\nKode & Status Booking Servis" --> Pelanggan

    Admin -- "Data Kategori, Data Sparepart & Stok,\nData Layanan Servis, Promo & Status" --> Sistem
    Sistem -- "Data Transaksi Keluar (transactions_out),\nMutasi Pengurangan Stok,\nDaftar Reservasi Servis Pelanggan" --> Admin
```

> `[Masukkan Gambar Diagram Konteks (DFD Level 0) hasil Draw.io di sini]`

### 3.6.2 DFD Level 1
DFD Level 1 memecah proses utama sistem menjadi lima sub-proses yang terhubung dengan *data store* pada basis data `inventorisparepart`.

```mermaid
flowchart TD
    Pelanggan(["Pelanggan"])
    Admin(["Admin Bengkel"])

    P1(("1.0\nAutentikasi &\nProfil Akun"))
    P2(("2.0\nKatalog, Promo &\nKeranjang Belanja"))
    P3(("3.0\nCheckout &\nInvoice Pesanan"))
    P4(("4.0\nReservasi\nJadwal Servis"))
    P5(("5.0\nSinkronisasi Stok &\nLaporan Admin"))

    D1[("D1: customers")]
    D2[("D2: categories & spareparts")]
    D3[("D3: keranjang")]
    D4[("D4: transaksi & transaksi_detail")]
    D5[("D5: transactions_out & transactions")]
    D6[("D6: layanan_servis & booking_servis")]
    D7[("D7: promos")]

    Pelanggan <--> P1
    P1 <--> D1

    Pelanggan <--> P2
    D2 --> P2
    D7 --> P2
    P2 <--> D3

    Pelanggan --> P3
    D1 --> P3
    D3 --> P3
    D7 --> P3
    P3 <--> D2
    P3 --> D4
    P3 --> P5
    P3 -- "Invoice & Status" --> Pelanggan

    Pelanggan <--> P4
    D6 <--> P4

    Admin <--> D2
    Admin <--> D6
    P5 --> D5
    D5 --> Admin
```

> `[Masukkan Gambar DFD Level 1 hasil Draw.io di sini]`

---

## 3.7 Perancangan Basis Data (ERD & Kamus Data)

### 3.7.1 *Entity Relationship Diagram* (ERD)
Basis data `inventorisparepart` dirancang menggunakan mesin penyimpanan `InnoDB` dengan *collation* `utf8mb4_unicode_ci` untuk mendukung integritas referensial (*foreign key*) antara modul Admin dan modul Pelanggan. Relasi antarentitas digambarkan pada diagram ERD berikut:

```mermaid
erDiagram
    categories ||--o{ spareparts : "mengelompokkan (1:N)"
    spareparts ||--o{ keranjang : "dimasukkan ke (1:N)"
    spareparts ||--o{ transaksi_detail : "tercatat pada (1:N)"
    spareparts ||--o{ transactions_out : "keluar melalui (1:N)"
    spareparts ||--o{ transactions : "mutasi pada (1:N)"
    customers ||--o{ keranjang : "memiliki (1:N)"
    customers ||--o{ transaksi : "melakukan (1:N)"
    customers ||--o{ booking_servis : "membuat (1:N)"
    transaksi ||--|{ transaksi_detail : "memiliki rincian (1:N)"
    layanan_servis ||--o{ booking_servis : "dipilih pada (1:N)"

    categories {
        int id PK
        varchar name
        text description
        timestamp created_at
    }
    spareparts {
        int id PK
        int category_id FK
        varchar merk_tipe_motor
        varchar spek
        decimal harga_modal
        decimal harga_jual
        int stok
        int min_stok
        varchar image_url
        timestamp created_at
    }
    customers {
        int id PK
        varchar nama_lengkap
        varchar email UK
        varchar password
        varchar no_telp
        text alamat_lengkap
        varchar foto_profil
        timestamp created_at
    }
    keranjang {
        int id PK
        int customer_id FK
        int sparepart_id FK
        int qty
        timestamp created_at
    }
    transaksi {
        int id PK
        varchar invoice UK
        int customer_id FK
        datetime tanggal
        varchar opsi_pengiriman
        int ongkir
        varchar kode_voucher
        int diskon
        int total_tagihan
        varchar metode_pembayaran
        varchar status
        text alamat_pengiriman
        text catatan
    }
    transaksi_detail {
        int id PK
        int transaksi_id FK
        int sparepart_id FK
        int qty
        int harga_satuan
    }
    transactions_out {
        int id PK
        int sparepart_id FK
        int quantity
        decimal selling_price
        date transaction_date
        varchar mechanic_name
        timestamp created_at
    }
    layanan_servis {
        int id PK
        varchar nama_layanan
        int estimasi_harga
        int estimasi_durasi
        text deskripsi
        tinyint is_active
    }
    booking_servis {
        int id PK
        varchar kode_booking UK
        int customer_id FK
        int layanan_id FK
        varchar merk_tipe_motor
        varchar plat_nomor
        date tanggal_servis
        varchar jam_servis
        text keluhan
        enum status
        timestamp created_at
    }
    promos {
        int id PK
        varchar kode_voucher UK
        varchar judul
        varchar badge_diskon
        text deskripsi
        enum tipe_diskon
        int nilai_diskon
        int min_belanja
        int maks_diskon
        datetime berlaku_hingga
        tinyint is_active
    }
```

> `[Masukkan Gambar ERD Lengkap hasil Draw.io di sini]`

### 3.7.2 Kamus Data Tabel MySQL Aktual (`inventorisparepart`)

Berikut adalah kamus data lengkap sesuai implementasi fisik pada berkas `database/inventorisparepart.sql`:

#### 1. Tabel `categories` (Kategori Suku Cadang — Bersama Admin & Pelanggan)
| Nama Kolom | Tipe Data | Ukuran | Kunci | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int` | - | `PK` | Identitas unik kategori (`AUTO_INCREMENT`). |
| `name` | `varchar` | 100 | - | Nama kategori suku cadang (mis. Oli Mesin, Bearing, Kelistrikan). |
| `description` | `text` | - | - | Deskripsi singkat kategori. |
| `created_at` | `timestamp` | - | - | Waktu pembuatan data kategori. |

#### 2. Tabel `spareparts` (Data Suku Cadang — Bersama Admin & Pelanggan)
| Nama Kolom | Tipe Data | Ukuran | Kunci | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int` | - | `PK` | Identitas unik suku cadang (`AUTO_INCREMENT`). |
| `category_id` | `int` | - | `FK` | Relasi ke `categories(id)` (`ON DELETE SET NULL`). |
| `merk_tipe_motor` | `varchar` | 255 | - | Peruntukan/merk tipe motor (Matic, Bebek, Batangan, Universal). |
| `spek` | `varchar` | 255 | - | Nama dan spesifikasi produk suku cadang. |
| `harga_modal` | `decimal` | 12,2 | - | Harga beli/modal bengkel. |
| `harga_jual` | `decimal` | 12,2 | - | Harga jual satuan kepada pelanggan. |
| `stok` | `int` | - | - | Jumlah stok tersedia saat ini (default `0`). |
| `min_stok` | `int` | - | - | Batas stok minimum untuk peringatan restok admin (default `5`). |
| `image_url` | `varchar` | 500 | - | Tautan atau nama berkas gambar produk untuk tampilan katalog. |
| `created_at` | `timestamp` | - | - | Waktu pencatatan barang. |

#### 3. Tabel `customers` (Akun Pelanggan)
| Nama Kolom | Tipe Data | Ukuran | Kunci | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int` | - | `PK` | Identitas unik pelanggan (`AUTO_INCREMENT`). |
| `nama_lengkap` | `varchar` | 150 | - | Nama lengkap pelanggan. |
| `email` | `varchar` | 100 | `UQ` | Alamat surel unik untuk proses login. |
| `password` | `varchar` | 255 | - | Kata sandi terenkripsi menggunakan algoritma *bcrypt* (`password_hash`). |
| `no_telp` | `varchar` | 20 | - | Nomor telepon/WhatsApp aktif pelanggan. |
| `alamat_lengkap` | `text` | - | - | Alamat pengiriman bawaan pelanggan. |
| `foto_profil` | `varchar` | 255 | - | Nama berkas foto profil pada `assets/uploads/`. |
| `created_at` | `timestamp` | - | - | Waktu registrasi akun. |

#### 4. Tabel `keranjang` (Keranjang Belanja Pelanggan)
| Nama Kolom | Tipe Data | Ukuran | Kunci | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int` | - | `PK` | Identitas unik baris keranjang. |
| `customer_id` | `int` | - | `FK, UQ` | Relasi ke `customers(id)` (`ON DELETE CASCADE`). |
| `sparepart_id` | `int` | - | `FK, UQ` | Relasi ke `spareparts(id)` (`ON DELETE CASCADE`), unik per pelanggan-barang. |
| `qty` | `int` | - | - | Kuantitas barang yang akan dipesan (default `1`). |
| `created_at` | `timestamp` | - | - | Waktu penambahan item ke keranjang. |

#### 5. Tabel `transaksi` (Header Pesanan Pelanggan)
| Nama Kolom | Tipe Data | Ukuran | Kunci | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int` | - | `PK` | Identitas unik transaksi pesanan. |
| `invoice` | `varchar` | 50 | `UQ` | Nomor faktur unik (format `INV-YYYYMMDD-XXXX`). |
| `customer_id` | `int` | - | `FK` | Relasi ke `customers(id)`. |
| `tanggal` | `datetime` | - | - | Waktu pembuatan pesanan (`CURRENT_TIMESTAMP`). |
| `opsi_pengiriman` | `varchar` | 80 | - | Nama layanan pengiriman (Ambil di Bengkel / Reguler / Kargo). |
| `ongkir` | `int` | - | - | Biaya ongkos kirim dalam Rupiah. |
| `kode_voucher` | `varchar` | 30 | - | Kode voucher promo yang dipakai (jika ada). |
| `diskon` | `int` | - | - | Nominal potongan diskon dari voucher. |
| `total_tagihan` | `int` | - | - | Total pembayaran akhir (`subtotal - diskon + ongkir`). |
| `metode_pembayaran` | `varchar` | 50 | - | Metode bayar (`Virtual Account BCA`, `QRIS`, `COD`). |
| `status` | `varchar` | 50 | - | Status pesanan (`Menunggu Pembayaran`, `Diproses`, `Dikirim`, `Selesai`). |
| `alamat_pengiriman` | `text` | - | - | Alamat tujuan pengiriman pesanan. |
| `catatan` | `text` | - | - | Catatan tambahan dari pelanggan. |

#### 6. Tabel `transaksi_detail` (Rincian Item Pesanan Pelanggan)
| Nama Kolom | Tipe Data | Ukuran | Kunci | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int` | - | `PK` | Identitas unik detail pesanan. |
| `transaksi_id` | `int` | - | `FK` | Relasi ke `transaksi(id)` (`ON DELETE CASCADE`). |
| `sparepart_id` | `int` | - | `FK` | Relasi ke `spareparts(id)`. |
| `qty` | `int` | - | - | Jumlah unit barang yang dibeli. |
| `harga_satuan` | `int` | - | - | Harga satuan barang saat transaksi terjadi. |

#### 7. Tabel `transactions_out` (Transaksi Keluar — Sinkronisasi ke Modul Admin)
| Nama Kolom | Tipe Data | Ukuran | Kunci | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int` | - | `PK` | Identitas unik catatan barang keluar. |
| `sparepart_id` | `int` | - | `FK` | Relasi ke `spareparts(id)`. |
| `quantity` | `int` | - | - | Jumlah barang keluar dari pemesanan pelanggan atau kasir. |
| `selling_price` | `decimal` | 12,2 | - | Harga jual satuan saat transaksi. |
| `transaction_date` | `date` | - | - | Tanggal transaksi keluar. |
| `mechanic_name` | `varchar` | 100 | - | Nama mekanik atau keterangan sumber `Pelanggan Web (INV-...)`. |
| `created_at` | `timestamp` | - | - | Waktu pencatatan ke sistem inventori. |

#### 8. Tabel `layanan_servis` (Master Paket Layanan Servis)
| Nama Kolom | Tipe Data | Ukuran | Kunci | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int` | - | `PK` | Identitas unik layanan servis. |
| `nama_layanan` | `varchar` | 120 | - | Nama paket layanan servis bengkel. |
| `estimasi_harga` | `int` | - | - | Perkiraan biaya jasa servis. |
| `estimasi_durasi` | `int` | - | - | Perkiraan lama pengerjaan dalam menit. |
| `deskripsi` | `text` | - | - | Rincian pekerjaan pada paket servis. |
| `is_active` | `tinyint` | 1 | - | Status ketersediaan layanan (`1` = aktif, `0` = nonaktif). |
| `created_at` | `timestamp` | - | - | Waktu pembuatan data layanan. |

#### 9. Tabel `booking_servis` (Reservasi Jadwal Servis Online)
| Nama Kolom | Tipe Data | Ukuran | Kunci | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int` | - | `PK` | Identitas unik reservasi servis. |
| `kode_booking` | `varchar` | 30 | `UQ` | Kode reservasi unik (format `SRV-YYYYMMDD-XXXX`). |
| `customer_id` | `int` | - | `FK` | Relasi ke `customers(id)` (`ON DELETE CASCADE`). |
| `layanan_id` | `int` | - | `FK` | Relasi ke `layanan_servis(id)` (`ON DELETE SET NULL`). |
| `merk_tipe_motor` | `varchar` | 120 | - | Merk dan tipe sepeda motor pelanggan. |
| `plat_nomor` | `varchar` | 20 | - | Nomor polisi kendaraan pelanggan. |
| `tanggal_servis` | `date` | - | - | Tanggal kedatangan servis yang dipesan. |
| `jam_servis` | `varchar` | 10 | - | Slot jam kedatangan (`08:30` s.d. `16:00`). |
| `keluhan` | `text` | - | - | Keluhan kendaraan atau catatan mekanik. |
| `status` | `enum` | - | - | `Menunggu Konfirmasi`, `Dikonfirmasi`, `Sedang Dikerjakan`, `Selesai`, `Dibatalkan`. |
| `created_at` | `timestamp` | - | - | Waktu pengajuan reservasi. |

#### 10. Tabel `promos` (Voucher & Diskon Pelanggan)
| Nama Kolom | Tipe Data | Ukuran | Kunci | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int` | - | `PK` | Identitas unik promo. |
| `kode_voucher` | `varchar` | 30 | `UQ` | Kode voucher unik yang dapat diterapkan saat *checkout*. |
| `judul` | `varchar` | 120 | - | Judul kampanye promo. |
| `badge_diskon` | `varchar` | 50 | - | Label potongan harga pada kartu promo. |
| `deskripsi` | `text` | - | - | Syarat singkat dan penjelasan promo. |
| `tipe_diskon` | `enum` | - | - | Jenis perhitungan diskon (`persen` atau `nominal`). |
| `nilai_diskon` | `int` | - | - | Besaran persentase atau nominal potongan. |
| `min_belanja` | `int` | - | - | Syarat minimum subtotal transaksi. |
| `maks_diskon` | `int` | - | - | Batas maksimum potongan untuk diskon persentase. |
| `berlaku_hingga` | `datetime` | - | - | Batas akhir masa berlaku voucher. |
| `gambar` | `varchar` | 255 | - | Path gambar banner promo. |
| `is_active` | `tinyint` | 1 | - | Status aktif promo. |
| `created_at` | `timestamp` | - | - | Waktu penambahan data promo. |

---

## 3.8 Perancangan Antarmuka (*Wireframe*)

Perancangan antarmuka (*low-fidelity wireframe*) disusun untuk memetakan tata letak komponen utama sebelum diimplementasikan ke dalam HTML5, CSS3, dan Tailwind CSS:

1. **Wireframe Halaman Beranda (`index.php`):**
   - *Header* di bagian atas memuat logo bengkel di kiri, tautan navigasi (*Beranda*, *Katalog*, *Booking Servis*, *Promo*, *Kontak Kami*), ikon keranjang, dan tombol akun di kanan (serta tombol *hamburger* untuk tampilan *mobile*).
   - Bagian *Hero Banner* terbagi dua kolom: judul, deskripsi singkat layanan bengkel, serta dua tombol CTA (*Belanja Suku Cadang* dan *Booking Jadwal Servis*) di kiri; gambar bengkel di kanan.
   - Bagian tengah memuat 3 kartu keunggulan layanan, diikuti *grid* etalase 12 produk terbaru di kolom kiri (3/4 lebar) dan daftar kategori populer serta kartu pintasan reservasi di kolom kanan (1/4 lebar).
   - `[Masukkan Gambar Wireframe Halaman Beranda]`

2. **Wireframe Halaman Katalog Suku Cadang (`katalog.php`):**
   - Tata letak dua kolom: *sidebar* filter di sisi kiri (kolom pencarian teks, *dropdown* kategori barang, dan tombol filter cepat tipe motor) serta *grid* kartu produk 3 kolom di sisi kanan dengan informasi kategori, peruntukan motor, sisa stok, harga, dan tombol *Keranjang* / *Beli Cepat*.
   - `[Masukkan Gambar Wireframe Halaman Katalog]`

3. **Wireframe Halaman Reservasi Jadwal Servis (`booking_servis.php`):**
   - Tata letak dua kolom: kolom kiri menampilkan daftar paket layanan servis beserta estimasi biaya dan durasi pengerjaan; kolom kanan menampilkan formulir reservasi (pilihan paket layanan, merk/tipe motor, plat nomor, pemilih tanggal, pilihan slot jam, kolom keluhan, dan tombol konfirmasi booking).
   - `[Masukkan Gambar Wireframe Halaman Booking Servis]`

4. **Wireframe Halaman Profil Akun, Keranjang & Riwayat (`profil_akun.php`):**
   - *Sidebar* profil di sisi kiri menampilkan foto profil, nama pelanggan, dan 4 tab menu vertikal (*Biodata Akun*, *Keranjang Belanja*, *Pesanan Saya*, *Jadwal Servis*). Konten di sisi kanan berubah dinamis sesuai tab yang dipilih.
   - `[Masukkan Gambar Wireframe Halaman Profil Akun & Keranjang]`

5. **Wireframe Halaman Checkout & Invoice (`checkout.php` & `pesanan_sukses.php`):**
   - Halaman *Checkout* terbagi menjadi area formulir (alamat, opsi pengiriman, kode voucher, metode pembayaran) di sisi kiri (2/3 lebar) dan ringkasan biaya belanja di sisi kanan (1/3 lebar).
   - Halaman *Invoice* berbentuk kartu terpusat (*printable area*) yang menampilkan status pembayaran, detail penerima, tabel rincian item, total tagihan, instruksi Virtual Account/QRIS, dan tombol cetak PDF.
   - `[Masukkan Gambar Wireframe Halaman Checkout & Invoice]`

6. **Wireframe Halaman Promo, Masuk/Daftar & Kontak (`promo.php`, `login.php`, `register.php`, `kontak.php`):**
   - Halaman Promo menampilkan *hero banner* kampanye diskon, rekomendasi produk pilihan, dan deretan kartu kode voucher dengan tombol salin.
   - Halaman Masuk dan Daftar menggunakan tata letak kartu terpusat dengan ikon masukan dan validasi pesan kesalahan di bawah formulir.
   - Halaman Kontak menampilkan dua kartu profil pengelola (IT Support & Admin/CS) dilengkapi tombol WhatsApp/Instagram serta panel alamat bengkel.
   - `[Masukkan Gambar Wireframe Halaman Promo, Auth & Kontak]`
