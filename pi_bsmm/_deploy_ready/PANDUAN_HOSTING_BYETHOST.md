# Panduan Upload & Konfigurasi Hosting (ByetHost / VistaPanel)

Panduan ini menyiapkan Modul Pelanggan **Bengkel Siska Maju Motor** agar berjalan terintegrasi dengan Modul Admin dalam satu database tunggal `inventorisparepart`.

## 1. Isi Paket di Folder `_deploy_ready/`
1. `config.production.php` — template kredensial database production (salin ke `config/config.production.php` di server).
2. `inventorisparepart_final.sql` — skema database final (13 tabel terintegrasi + 114 data suku cadang + layanan servis + promo) yang aman diimpor ke phpMyAdmin ByetHost.
3. `.htaccess` — perlindungan direktori dan file `.sql` / `.md` di Apache.

## 2. Langkah Deployment di ByetHost / VistaPanel
1. **Login ke VistaPanel** (`cpanel.byethost.com` / panel domain Anda).
2. **Buat / Gunakan Database Tunggal**:
   - Buka menu **MySQL Databases**.
   - Catat **MySQL Host Name** (misal `sql302.byethost17.com`), **MySQL DB Name** (misal `b17_12345678_inventorisparepart`), dan **MySQL User Name** (misal `b17_12345678`).
3. **Impor Basis Data**:
   - Buka **phpMyAdmin** dari VistaPanel, klik nama database Anda di sidebar kiri.
   - Pilih tab **Import** -> pilih file `inventorisparepart_final.sql` -> klik **Go**.
   - Pastikan ke-13 tabel (`users`, `categories`, `spareparts`, `suppliers`, `transactions_out`, `transactions`, `customers`, `keranjang`, `transaksi`, `transaksi_detail`, `layanan_servis`, `booking_servis`, `promos`) berhasil dibuat tanpa error.
   > **Catatan jika database Admin Siska sudah ada sebelumnya:** Jangan timpa seluruh tabel; cukup jalankan bagian DDL `CREATE TABLE IF NOT EXISTS` untuk tabel baru (`customers`, `keranjang`, `transaksi`, `transaksi_detail`, `layanan_servis`, `booking_servis`, `promos`) serta `ALTER TABLE spareparts ADD COLUMN image_url VARCHAR(500) DEFAULT 'default.jpg';`.
4. **Unggah Berkas Program**:
   - Buka **Online File Manager** (atau gunakan FTP seperti FileZilla) dan masuk ke folder `htdocs/`.
   - Jika digabung dengan modul Admin Siska di satu domain:
     - Letakkan file Modul Pelanggan di `htdocs/` (atau `htdocs/pelanggan/`), dan pastikan modul Admin berada di `htdocs/admin/` (atau sesuai struktur yang disepakati) agar tidak menimpa `index.php`.
   - Pastikan folder `assets/uploads/` memiliki izin tulis (`CHMOD 755` atau `775`) untuk upload foto profil pelanggan.
5. **Aktifkan Konfigurasi Production**:
   - Salin `_deploy_ready/config.production.php` menjadi `config/config.production.php` di server hosting.
   - Edit `host`, `dbname`, `user`, dan `pass` sesuai kredensial VistaPanel Anda.
   - Salin `_deploy_ready/.htaccess` ke `htdocs/.htaccess` (dan pastikan folder `_deploy_ready/` tidak ikut diunggah ke public web root!).

## 3. Verifikasi Pasca-Deploy
- Buka `https://<domain-anda>/index.php` -> pastikan produk katalog dan kategori tampil.
- Lakukan registrasi & login pelanggan -> uji tambah ke keranjang -> checkout dengan voucher (`MATIC20`) -> pastikan stok di `spareparts` berkurang dan baris baru muncul di `transactions_out` (terbaca di Dashboard Admin Siska).
- Uji halaman `booking_servis.php` -> buat reservasi jadwal servis -> cek riwayatnya di `profil_akun.php?tab=booking`.
