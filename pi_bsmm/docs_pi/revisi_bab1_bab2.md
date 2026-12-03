# REVISI KATA PENGANTAR, BAB 1, BAB 2, DAN DAFTAR PUSTAKA

> **Catatan Penyuntingan:**
> - Dokumen ini merupakan naskah hasil perbaikan dari `Penulisan Ilmiah_Angga Prawira_10123155_3KA16.docx` (hingga Subbab 2.20) yang diselaraskan dengan standar tata tulis Universitas Gunadarma dan gaya penulisan pembimbing pada `PI_SISKA ENJELINA_2026.pdf`.
> - Tanggal pada **Kata Pengantar** dibiarkan kosong (`Jakarta, ..........................`) sesuai permintaan penulis untuk diisi saat finalisasi.
> - **Periksa Konsistensi Pejabat Kampus:** Pada PI Siska Enjelina (2026) tercantum Dekan FIKTI **Prof. Dr. Tubagus Maulana Kusuma, S.Kom., MEngSc.** dan Ketua Prodi Sistem Informasi **Dr. Naeli Umniati, ST., MMSI.** Pastikan nama Dekan dan Kaprodi pada Kata Pengantar disesuaikan dengan data resmi terbaru saat pengajuan sidang.

---

## KATA PENGANTAR

Puji dan syukur penulis panjatkan ke hadirat Allah SWT, atas berkah rahmat dan karunia-Nya, serta doa dan motivasi dari berbagai pihak sehingga Penulisan Ilmiah yang berjudul *"Rancang Bangun Sistem Informasi Layanan Pelanggan dan Pemesanan Suku Cadang Berbasis Web pada Bengkel Siska Maju Motor"* ini dapat diselesaikan dengan baik.

Dalam segala kerendahan hati, penulis menyampaikan ucapan terima kasih yang sebesar-besarnya atas dorongan dan bantuan yang diterima selama penyusunan Penulisan Ilmiah ini kepada:

1. Prof. Dr. Hj. E. S. Margianti, SE., MM., selaku Rektor Universitas Gunadarma.
2. Prof. Dr. rer.nat. A. Benny Mutiara, selaku Dekan Fakultas Ilmu Komputer dan Teknologi Informasi Universitas Gunadarma *(sesuaikan jika menggunakan nama Dekan terbaru)*.
3. Dr. Setia Wirawan, S.Kom., MMSI., selaku Ketua Program Studi Sistem Informasi Universitas Gunadarma *(sesuaikan jika menggunakan nama Kaprodi terbaru)*.
4. Dr. Sri Nawangsari, SE., MM., M.I.Kom., selaku Kepala Subbagian Sidang Penulisan Ilmiah Fakultas Ilmu Komputer dan Teknologi Informasi Universitas Gunadarma.
5. Ibu Agry Alfiah, ST., MMSI., selaku dosen pembimbing yang telah banyak meluangkan waktu, memberikan bimbingan, arahan, serta saran yang sangat berharga selama penyusunan Penulisan Ilmiah ini.
6. Kedua orang tua, Bapak Gino Haryanto dan Ibu Titin Marsitin, atas segala doa, dukungan, dan restu yang diberikan sehingga Penulisan Ilmiah ini dapat terselesaikan.
7. Teman-teman kelas 3KA16 serta seluruh pihak lainnya yang telah ikut memberikan dukungan, baik secara langsung maupun tidak langsung.

Penulisan Ilmiah ini diharapkan dapat bermanfaat bagi aktivitas akademis Program Studi Sistem Informasi, Fakultas Ilmu Komputer dan Teknologi Informasi, Universitas Gunadarma. Penulis menyadari bahwa tulisan ini masih memiliki keterbatasan pengetahuan dan kemampuan, sehingga kritik serta saran yang membangun sangat diharapkan agar karya ini dapat memberikan manfaat bagi pembaca.

Jakarta, ..........................

Angga Prawira

---

## 1. PENDAHULUAN

### 1.1 Latar Belakang

Memasuki pertengahan dekade 2026, akselerasi teknologi informasi telah mencapai titik di mana setiap sektor industri dituntut untuk mengejawantahkan proses bisnisnya ke dalam ekosistem digital guna menjaga relevansi pasar (Tiert, Dharmawan, & Gondohanindijo, 2024). Sektor otomotif, khususnya layanan perbengkelan motor, tidak luput dari dinamika ini. Di Indonesia, meskipun pertumbuhan volume kendaraan bermotor terus meningkat secara signifikan, kualitas manajemen layanan pada bengkel-bengkel skala menengah ke bawah masih sering tertinggal (Mastan, 2021). Bengkel Siska Maju Motor yang berlokasi di Jl. Raya Kalisuren No. 2, Desa Kalisuren, Kecamatan Tajur Halang, Kabupaten Bogor, menjadi subjek dalam penelitian ini karena masih bergulat dengan keterbatasan operasional akibat sistem manajemen manual yang rentan terhadap kesalahan manusia (*human error*) dalam pencatatan stok maupun layanan pelanggan (Aryaputra & Hartomo, 2023).

Kesenjangan informasi antara pihak bengkel dan pelanggan menjadi kendala utama yang sangat terasa dalam aktivitas sehari-hari. Berdasarkan data riset terbaru di lapangan, ditemukan fakta bahwa sekitar 93,8% pelanggan masih harus mengandalkan kunjungan fisik secara langsung hanya untuk sekadar memvalidasi ketersediaan suku cadang tertentu (Ridwan, 2024). Praktik konvensional ini jelas menghabiskan banyak waktu dan tenaga pelanggan, yang pada gilirannya dapat mengikis loyalitas apabila barang yang dibutuhkan ternyata tidak tersedia (Mastan, 2021). Selain itu, Bengkel Siska Maju Motor kerap menghadapi lonjakan antrean yang tidak teratur, terutama pada periode krusial seperti menjelang mudik Lebaran, ketika volume pekerjaan teknisi dilaporkan meningkat sebesar 30–40% (Tribunnews Depok, 2024). Tanpa adanya sistem reservasi yang terukur, penumpukan pelanggan di area tunggu bengkel menjadi konsekuensi yang tidak terelakkan sehingga kenyamanan layanan menjadi terabaikan (Mastan, 2021).

Merespons problematika tersebut, penulis berinisiatif merancang sebuah sistem informasi layanan pelanggan berbasis web yang komprehensif. Platform ini dirancang untuk terintegrasi dengan sistem manajemen inventori bengkel melalui basis data tunggal `inventorisparepart`, sehingga data ketersediaan suku cadang yang ditampilkan kepada pelanggan selalu akurat dan mutakhir. Sistem ini dikembangkan untuk menjadi solusi integratif yang mampu menyajikan transparansi stok suku cadang serta rincian estimasi biaya secara *real-time* kepada pengguna akhir (Tiert et al., 2024). Melalui optimalisasi bahasa pemrograman PHP dan basis data MySQL, platform ini diharapkan mampu menghadirkan pengalaman bertransaksi yang modern, di mana pelanggan dapat melakukan pengecekan suku cadang, pemesanan daring, hingga reservasi jadwal servis hanya melalui perangkat digital (Wuladari & Fersellia, 2025). Transformasi digital ini diharapkan tidak hanya mengoptimalkan efisiensi kerja staf bengkel, tetapi juga meningkatkan kepercayaan pelanggan melalui layanan yang lebih responsif dan profesional (Fatahillah & Baihaqi, 2025).

### 1.2 Ruang Lingkup

Guna menjamin ketajaman analisis dan akurasi implementasi, penulis menetapkan ruang lingkup penelitian yang terfokus pada beberapa parameter berikut:

1. **Fungsionalitas Sistem:** Fokus utama pengembangan terletak pada modul pelanggan (*front-end*) yang mencakup visualisasi profil bengkel, katalog suku cadang interaktif dengan fitur filter dan pencarian, keranjang serta *checkout* pemesanan suku cadang, halaman promo dan voucher, pelacakan status pesanan, serta modul reservasi jadwal servis secara daring (*online*) (Wuladari & Fersellia, 2025).
2. **Konektivitas Data:** Situs web pelanggan ini dirancang untuk beroperasi menggunakan satu basis data tunggal (`inventorisparepart`) yang terintegrasi dengan modul admin guna memastikan sinkronisasi data stok barang dan pencatatan transaksi keluar terjadi secara otomatis.
3. **Spesifikasi Teknologi:** Pengembangan aplikasi dilakukan menggunakan Visual Studio Code sebagai penyunting kode dan Laragon sebagai lingkungan server lokal, dengan pemanfaatan PHP sebagai pengolah logika sisi server (*server-side*), HTML5, CSS3, dan JavaScript di sisi klien (*client-side*), serta MySQL sebagai sistem manajemen basis data (Ikhwan, Wiranata, & Amri, 2024).
4. **Batasan Pengujian:** Evaluasi keberhasilan sistem dilakukan melalui metode *Black Box Testing* dengan teknik *Equivalence Partitioning* yang menitikberatkan pada kesesuaian keluaran (*output*) terhadap masukan (*input*) fungsional pada seluruh formulir dan fitur pelanggan, tanpa melakukan audit terhadap struktur internal kode program (Yulianti et al., 2022).

### 1.3 Tujuan Penelitian

Adapun tujuan strategis yang ingin dicapai melalui rancang bangun sistem ini adalah:

1. Membangun platform informasi digital bagi Bengkel Siska Maju Motor yang mampu menyajikan informasi profil bengkel serta data ketersediaan suku cadang secara akurat dan transparan kepada publik.
2. Meningkatkan efisiensi proses pemesanan melalui penyediaan fitur katalog daring, keranjang belanja, dan *checkout* terintegrasi guna meminimalkan kebutuhan kunjungan fisik hanya untuk pengecekan stok (Mastan, 2021).
3. Mengoptimalkan manajemen operasional bengkel melalui fitur reservasi jadwal servis daring guna mendistribusikan antrean dan beban kerja teknisi secara lebih merata (Ridwan, 2024).
4. Menghasilkan dokumentasi teknis dan ilmiah yang valid mengenai implementasi sistem informasi berbasis web pada UMKM perbengkelan sebagai referensi pengembangan di masa mendatang (Mastan, 2021).

### 1.4 Metode Penelitian

Penulisan Ilmiah ini disusun berdasarkan kerangka kerja penelitian yang sistematis melalui pendekatan sebagai berikut (Sugiyono, 2022):

#### 1.4.1 Studi Pustaka
Penulis melakukan penelusuran literatur mendalam terhadap jurnal-jurnal teknologi informasi, buku referensi rekayasa perangkat lunak, serta artikel ilmiah terkini (2019–2026) untuk memastikan landasan teori yang digunakan tetap relevan dengan standar pengembangan sistem saat ini.

#### 1.4.2 Studi Lapangan
Kegiatan ini melibatkan observasi langsung dan wawancara dengan pihak pengelola Bengkel Siska Maju Motor untuk membedah alur kerja layanan yang berjalan saat ini serta memetakan kebutuhan fungsional dari sisi pelanggan.

#### 1.4.3 Metode Pengembangan Sistem
Penelitian ini mengimplementasikan model *Waterfall* sebagai kerangka *Software Development Life Cycle* (SDLC), yang meliputi tahapan sistematis mulai dari analisis kebutuhan, perancangan arsitektur dan basis data, pengkodean (*implementation*), pengujian (*testing*), hingga peluncuran dan pemeliharaan (Wau, 2022).

### 1.5 Sistematika Penulisan

Laporan Penulisan Ilmiah ini disusun secara terstruktur ke dalam lima bab utama untuk memberikan gambaran yang utuh mengenai proses penelitian (Universitas Gunadarma, 2025):

1. **BAB I PENDAHULUAN:** Memuat latar belakang masalah, ruang lingkup penelitian, tujuan penelitian, metode penelitian, serta sistematika penulisan laporan.
2. **BAB II TINJAUAN PUSTAKA:** Berisi uraian landasan teori yang menjadi dasar pengembangan sistem, mulai dari konsep sistem informasi, struktur navigasi, alat bantu pemodelan sistem, hingga teknologi pemrograman web yang digunakan (Sommerville, 2023).
3. **BAB III ANALISIS DAN PERANCANGAN SISTEM:** Menguraikan hasil analisis sistem berjalan, analisis sistem usulan, struktur navigasi, perancangan proses dan data menggunakan *Flowchart*, *Data Flow Diagram* (DFD), dan *Entity Relationship Diagram* (ERD), kamus data tabel MySQL, serta rancangan antarmuka (*wireframe*) (Ridwan, 2024).
4. **BAB IV IMPLEMENTASI DAN PENGUJIAN:** Mendokumentasikan realisasi basis data dan antarmuka program beserta potongan kode inti, serta memaparkan hasil pengujian fungsional sistem menggunakan metode *Black Box Testing* dengan teknik *Equivalence Partitioning* (Yulianti et al., 2022).
5. **BAB V PENUTUP:** Menyajikan simpulan yang menjawab seluruh tujuan penelitian serta memberikan saran konstruktif bagi pengembangan aplikasi selanjutnya.

---

## 2. TINJAUAN PUSTAKA

### 2.1 Sistem Informasi
Sistem informasi merupakan sebuah entitas yang terdiri atas komponen-komponen yang saling terintegrasi untuk mengumpulkan, mengolah, dan mendistribusikan data menjadi informasi yang bermanfaat bagi pengambilan keputusan dalam suatu organisasi (Stair & Reynolds, 2020). Di era transformasi digital 2026, sistem informasi berperan sebagai tulang punggung operasional yang menjamin keakuratan dan ketersediaan data secara *real-time* (Aryaputra & Hartomo, 2023). Pengembangan sistem informasi yang efektif harus mempertimbangkan aspek keamanan data dan kemudahan akses bagi pengguna agar tujuan strategis organisasi dapat tercapai secara optimal (Wau, 2022).

### 2.2 Uraian Singkat Bengkel Siska Maju Motor
Bengkel Siska Maju Motor adalah unit usaha mandiri yang menyediakan layanan pemeliharaan kendaraan bermotor dan penjualan berbagai komponen suku cadang. Sebagai bengkel yang beroperasi di wilayah yang kompetitif, tantangan utamanya adalah beralih dari pencatatan tradisional menuju digitalisasi data layanan (Aryaputra & Hartomo, 2023). Dengan diterapkannya sistem informasi berbasis web, bengkel ini diharapkan mampu meningkatkan kualitas pelayanan melalui sinkronisasi stok yang akurat antara modul admin dan tampilan katalog pelanggan, serta menyediakan kanal pemesanan dan reservasi servis secara daring (Fatahillah & Baihaqi, 2025).

### 2.3 Internet
Secara teknis, internet didefinisikan sebagai jaringan global yang menghubungkan berbagai perangkat komputer di seluruh dunia dengan menggunakan protokol standar *Transmission Control Protocol/Internet Protocol* (TCP/IP) (Wau, 2022). Keberadaan internet memungkinkan sebuah aplikasi web seperti sistem informasi bengkel ini untuk diakses oleh pelanggan kapan pun dan di mana pun tanpa batasan waktu operasional. Pemanfaatan koneksi internet yang stabil menjadi kunci utama dalam menjamin kelancaran pertukaran data antara pengguna akhir dan server basis data bengkel (Wau, 2022).

### 2.4 Website
*Website* adalah sekumpulan halaman informasi yang saling terhubung dalam satu domain internet yang dapat diakses melalui peramban web (Suharni et al., 2022). Dalam penelitian ini, *website* dikembangkan secara dinamis, yang berarti konten yang ditampilkan dapat berubah secara otomatis berdasarkan interaksi pengguna dengan basis data. Penggunaan *website* bagi Bengkel Siska Maju Motor berfungsi sebagai etalase digital interaktif yang memfasilitasi kebutuhan pelanggan mulai dari pencarian suku cadang, pemesanan, hingga reservasi jadwal servis (Wuladari & Fersellia, 2025).

### 2.5 SDLC (Software Development Life Cycle)
*Software Development Life Cycle* (SDLC) merupakan kerangka kerja yang sistematis untuk mengembangkan sebuah produk perangkat lunak berkualitas tinggi melalui serangkaian tahapan yang terukur. SDLC memberikan panduan bagi pengembang untuk melakukan perencanaan, analisis, perancangan, implementasi, hingga pemeliharaan sistem secara disiplin (Sommerville, 2023). Pemilihan model SDLC yang tepat akan sangat menentukan keberhasilan proyek dalam memenuhi spesifikasi kebutuhan pemilik usaha dan pengguna akhir (Wau, 2022).

### 2.6 Model Waterfall
Model *Waterfall* adalah pendekatan klasik dalam SDLC yang menerapkan proses pengembangan secara linear dan berurutan (Wau, 2022). Karakteristik utama model ini adalah setiap tahapan harus diselesaikan secara penuh dan divalidasi sebelum dapat melangkah ke tahap berikutnya, menyerupai aliran air terjun (Sommerville, 2023). Adapun tahapan-tahapan dalam model *Waterfall* meliputi (Sommerville, 2023; Wau, 2022):

#### 2.6.1 Requirement Analysis
Tahap identifikasi kebutuhan sistem secara menyeluruh melalui pengumpulan data dan wawancara dengan pihak pengguna serta pengelola bengkel.

#### 2.6.2 System Design
Tahap perancangan arsitektur perangkat lunak, struktur navigasi, pemodelan aliran data, skema basis data, serta rancangan antarmuka pengguna sebelum penulisan kode dimulai.

#### 2.6.3 Implementation
Tahap penerjemahan seluruh rancangan desain ke dalam kode program menggunakan bahasa pemrograman PHP, HTML, CSS, dan JavaScript serta pembuatan struktur basis data MySQL.

#### 2.6.4 Integration & Testing
Tahap penggabungan seluruh modul program dan pelaksanaan pengujian fungsionalitas secara menyeluruh untuk memastikan sistem bebas dari kesalahan logika (*bug*).

#### 2.6.5 Operation & Maintenance
Tahap pengoperasian sistem pada lingkungan produksi (*hosting*) serta pelaksanaan pemeliharaan maupun perbaikan atas kendala teknis yang muncul setelah sistem digunakan.

### 2.7 Struktur Navigasi
Struktur navigasi merupakan komponen krusial dalam desain antarmuka yang menggambarkan alur perpindahan antarhalaman dalam sebuah aplikasi web. Perancangan navigasi yang intuitif membantu pelanggan untuk memahami alur sistem dan tidak merasa tersesat saat mengeksplorasi fitur-fitur pada *website* (Handayani & Pratama, 2019).

#### 2.7.1 Struktur Navigasi Linear
Struktur linear adalah model alur yang paling sederhana, di mana halaman web disusun dalam satu urutan tunggal yang tetap (Handayani & Pratama, 2019). Pengguna hanya berpindah ke satu halaman sebelumnya atau sesudahnya secara berurutan. Struktur ini diterapkan pada alur *checkout* hingga halaman konfirmasi/invoice serta alur pengisian formulir reservasi servis agar data yang dimasukkan mengikuti prosedur yang benar.

#### 2.7.2 Struktur Navigasi Non-Linear
Struktur navigasi non-linear memungkinkan adanya percabangan alur secara bebas tanpa urutan yang kaku (Handayani & Pratama, 2019). Setiap halaman memiliki kedudukan yang setara sehingga pelanggan dapat langsung berpindah antarhalaman utama (Beranda, Katalog, Booking Servis, Promo, Kontak) tanpa harus melewati halaman perantara tertentu.

#### 2.7.3 Struktur Navigasi Hirarki
Struktur hirarki atau bercabang mengorganisasikan informasi ke dalam tingkatan-tingkatan tertentu dari *Master Page* (halaman induk) menuju *Slave Page* (halaman pendukung) (Handayani & Pratama, 2019). Contoh penerapannya pada sistem adalah pengelompokan kategori suku cadang dan menu Profil Akun yang membawahi sub-tab Biodata, Keranjang, Pesanan Saya, dan Jadwal Servis.

#### 2.7.4 Struktur Navigasi Campuran
Struktur navigasi campuran (*Composite*) merupakan penggabungan dari struktur linear, non-linear, dan hirarki guna menciptakan tingkat interaktivitas yang optimal (Handayani & Pratama, 2019). Model ini memungkinkan *website* pelanggan menyediakan akses bebas pada menu navigasi utama, sekaligus menjaga ketertiban alur berurutan pada proses *checkout* maupun reservasi servis.

### 2.8 Alat Bantu Pemodelan Sistem
Alat bantu pemodelan sistem digunakan untuk memvisualisasikan alur logika dan struktur data aplikasi sebelum memasuki tahap implementasi kode program (Wau, 2022).

#### 2.8.1 Flowchart
*Flowchart* adalah bagan alir yang menggunakan simbol-simbol standar untuk merepresentasikan urutan langkah logika dalam suatu proses atau algoritma (Sommerville, 2023). Dalam penelitian ini, *flowchart* digunakan untuk memodelkan logika keputusan pada alur pemesanan suku cadang, validasi stok, dan reservasi jadwal servis.

#### 2.8.2 Data Flow Diagram (DFD)
*Data Flow Diagram* (DFD) memfokuskan penggambaran aliran data dari entitas luar ke dalam sistem, penyimpanan data (*data store*), serta proses transformasinya secara visual (Wau, 2022). DFD membantu pengembang memetakan interaksi pertukaran data antara pelanggan, admin bengkel, dan basis data.

#### 2.8.3 Entity Relationship Diagram (ERD)
*Entity Relationship Diagram* (ERD) digunakan untuk memodelkan hubungan logis antar-entitas data dalam sebuah basis data relasional (Sommerville, 2023). Perancangan ERD yang terstruktur menjamin bahwa data pemesanan dan reservasi servis dapat terhubung secara akurat dengan identitas pelanggan serta ketersediaan stok suku cadang.

### 2.9 PHP (Hypertext Preprocessor)
PHP adalah bahasa pemrograman skrip yang diproses di sisi server (*server-side*) dan dirancang khusus untuk membangun aplikasi web yang dinamis (Tiert et al., 2024). PHP memiliki keunggulan dalam kecepatan pemrosesan data serta kompatibilitas yang sangat baik dengan basis data MySQL melalui ekstensi PDO maupun MySQLi. Dalam sistem ini, PHP bertugas mengolah autentikasi pelanggan, filter katalog, transaksi keranjang, pemotongan stok saat *checkout*, hingga pencatatan reservasi servis (Tiert et al., 2024).

### 2.10 MySQL
MySQL merupakan sistem manajemen basis data relasional (*Relational Database Management System*/RDBMS) yang menggunakan bahasa SQL untuk mengelola data secara terstruktur (Aryaputra & Hartomo, 2023). MySQL menjadi pilihan utama dalam pengembangan aplikasi web karena keandalannya dalam menangani kueri relasional dan mekanisme transaksi (*ACID transaction*) yang menjaga konsistensi stok barang. Seluruh data suku cadang, kategori, pelanggan, transaksi pemesanan, dan reservasi servis tersimpan di dalam basis data MySQL `inventorisparepart` (Aryaputra & Hartomo, 2023).

### 2.11 phpMyAdmin
phpMyAdmin adalah perangkat lunak berbasis web yang dikembangkan menggunakan bahasa PHP untuk mempermudah administrasi basis data MySQL melalui antarmuka grafis (Ikhwan et al., 2024). Pengembang dapat membuat tabel, mengatur relasi *foreign key*, serta melakukan ekspor dan impor berkas `.sql` baik pada server lokal maupun server *hosting* melalui platform ini (Ikhwan et al., 2024).

### 2.12 Basis Data
Basis data didefinisikan sebagai kumpulan data yang diorganisasikan secara sistematis dalam media penyimpanan digital agar mudah diakses, dikelola, dan diperbarui (Aryaputra & Hartomo, 2023). Perancangan basis data yang baik harus memenuhi prinsip normalisasi guna menghindari redundansi data yang dapat memboroskan ruang penyimpanan dan menimbulkan inkonsistensi informasi (Stair & Reynolds, 2020).

### 2.13 Visual Studio Code
Visual Studio Code (VS Code) adalah penyunting kode (*code editor*) lintas platform yang ringan serta dilengkapi ekosistem ekstensi yang kaya (Ikhwan et al., 2024). VS Code membantu penulis dalam menyusun skrip PHP, HTML, CSS, JavaScript, dan SQL secara lebih efisien melalui fitur *IntelliSense* dan penyorotan sintaks (*syntax highlighting*) (Ikhwan et al., 2024).

### 2.14 HTML (Hypertext Markup Language)
HTML adalah bahasa *markup* standar yang menjadi fondasi utama dalam menyusun struktur sebuah halaman *website* (Sommerville, 2023). HTML5 mendefinisikan elemen-elemen semantik konten seperti `header`, `nav`, `main`, `section`, dan `footer` agar halaman dapat dirender secara rapi oleh peramban web (Wau, 2022).

### 2.15 CSS (Cascading Style Sheets)
CSS berperan sebagai bahasa desain yang mengatur tampilan visual, tipografi, warna, dan tata letak elemen HTML agar terlihat profesional dan menarik (Rudjiono & Saputro, 2021). Dalam perancangan ini, CSS3 yang dipadukan dengan utilitas Tailwind CSS digunakan untuk menciptakan antarmuka yang responsif sehingga tampilan *website* tetap proporsional pada layar desktop maupun perangkat *mobile* (Rudjiono & Saputro, 2021).

### 2.16 JavaScript
JavaScript adalah bahasa pemrograman yang berjalan di sisi klien (*client-side*) untuk menghadirkan interaktivitas pada halaman web (Suharni et al., 2022). Pemanfaatan JavaScript pada sistem Bengkel Siska Maju Motor memungkinkan adanya pencarian dan filter katalog secara *real-time*, navigasi menu *mobile*, hitung mundur promo, serta validasi formulir di sisi klien sebelum data dikirim ke server (Suharni et al., 2022).

### 2.17 Draw.io
Draw.io (diagrams.net) merupakan perangkat lunak pemodelan diagram berbasis web yang menyediakan notasi standar lengkap untuk perancangan visual sistem. Alat ini digunakan oleh penulis untuk menyusun visualisasi teknis seperti struktur navigasi, *Flowchart*, DFD, dan ERD secara rapi dan sesuai kaidah dokumentasi ilmiah (Wau, 2022).

### 2.18 Hosting dan Domain
Layanan *hosting* menyediakan infrastruktur server agar *website* dapat diakses secara daring selama 24 jam penuh, sedangkan domain berfungsi sebagai alamat identitas unik dari *website* tersebut di internet (Hostinger, 2024). Dalam proyek ini, modul pelanggan dan modul admin dapat diintegrasikan dalam satu lingkungan *hosting* yang sama (seperti ByetHost/VistaPanel) sehingga keduanya berbagi satu pangkalan data MySQL tunggal.

### 2.19 Laragon
Laragon adalah lingkungan pengembangan lokal (*local development environment*) yang dirancang khusus untuk pengembangan aplikasi web secara cepat, ringan, dan terisolasi dari sistem operasi utama (Prayogi & Azizah, 2021). Laragon menyediakan paket layanan terintegrasi meliputi server web Apache, basis data MySQL, dan interpreter PHP yang memungkinkan penulis menguji seluruh fitur secara lokal sebelum dipublikasikan ke server *hosting* (Prayogi & Azizah, 2021).

### 2.20 Black Box Testing
*Black Box Testing* merupakan metodologi pengujian perangkat lunak yang berfokus pada evaluasi fungsionalitas sistem berdasarkan kesesuaian masukan (*input*) dan keluaran (*output*) tanpa memeriksa struktur internal kode program (Yulianti et al., 2022). Salah satu teknik yang diterapkan adalah *Equivalence Partitioning*, yaitu membagi domain data masukan menjadi kelas-kelas partisi valid dan tidak valid guna mengefisiensikan jumlah skenario pengujian (Yulianti et al., 2022).

---

## DAFTAR PUSTAKA (GABUNGAN & DISUSUN SESUAI GAYA PENULISAN PI SISKA)

> Seluruh 13 referensi dari `DAFTAR PUSTAKA.txt` dan 6 sitasi Bab 2 yang sebelumnya belum tercantum telah digabungkan, diurutkan secara alfabetis, dan diseragamkan formatnya mengikuti pedoman penulisan PI pembimbing.

Aryaputra, R. D., & Hartomo, K. D. 2023. Sistem Informasi Persediaan Suku Cadang Menggunakan Model Proses Scrum. *JATISI (Jurnal Teknik Informatika dan Sistem Informasi)*. Vol 10 No 1. Halaman 860–874.

Fatahillah, M. F., & Baihaqi, B. 2025. Rancang Bangun Sistem Informasi Manajemen Bengkel Berbasis Website Pada Bengkel Ahass Honda Engine Service di Aceh Timur. *Jurnal Sosial Teknologi*. Vol 5 No 9. Halaman 3717–3733. Diakses dari https://doi.org/10.59188/jurnalsostech.v5i9.32389

Handayani, V. R., & Pratama, N. P. 2019. Sistem Informasi Penjualan Gula Merah Serbuk Berbasis Web Pada Home Industri Gula Merah Serbuk Dalban Permana Purbalingga. *EVOLUSI: Jurnal Sains dan Manajemen*. Vol 7 No 2.

Hostinger. 2024. Pengertian Web Hosting dan Domain serta Cara Kerjanya. Diakses pada 3 Desember 2026, dari https://www.hostinger.co.id/tutorial/apa-itu-web-hosting

Ikhwan, A. I., Wiranata, A., & Amri, M. K. 2024. Perancangan Sistem Informasi Koperasi Simpan Pinjam Berbasis Website Pada Politeknik Penerbangan Medan. *Jurnal Ilmiah Ilmu dan Teknologi Rekayasa*. Vol 6 No 1. Halaman 46–53. Diakses dari https://doi.org/10.31962/jiitr.v6i1.180

Mastan, I. A. 2021. Perancangan Aplikasi Penjualan Toko Citra Baru Berbasis Aplikasi Mobile. *Journal of Business and Audit Information Systems*. Vol 4 No 1. Halaman 49–56. Diakses dari https://doi.org/10.30813/jbase.v4i1.2733

Prayogi, A. A., & Azizah, S. 2021. Analisis Penggunaan Laragon sebagai Local Server Development Tool. *Jurnal Informa*. Vol 8 No 1. Halaman 55–61.

Ridwan, A. N. S. 2024. Desain Aplikasi Layanan Reservasi Bengkel Motor Online Pilihan Tepat untuk Servis Tanpa Repot. *Uranus: Jurnal Ilmiah Teknik Elektro, Sains dan Informatika*. Vol 2 No 4. Halaman 273–289. Diakses dari https://doi.org/10.61132/uranus.v2i4.544

Rudjiono, D., & Saputro, H. 2021. Pengembangan Desain Website Sebagai Media Informasi dan Promosi (Studi Kasus: PT. Nada Surya Tunggal Kecamatan Pringapus). *Pixel: Jurnal Ilmiah Komputer Grafis*. Vol 13 No 2.

Sommerville, I. 2023. *Software Engineering* (Edisi Terbaru). London: Pearson Education.

Stair, R. M., & Reynolds, G. W. 2020. *Principles of Information Systems* (14th ed.). Boston: Cengage Learning.

Sugiyono. 2022. *Metode Penelitian Kuantitatif, Kualitatif, dan R&D*. Bandung: Alfabeta.

Suharni, Harlina, M. S., Susilowati, E., & Lintjewas, R. F. 2022. Implementasi Website Sistem Informasi Pariwisata Jimbaran Menggunakan Metode SDLC (System Development Life Cycle). *Jurnal Rekayasa Informasi*. Vol 11 No 1. Halaman 24–35. Diakses dari https://journal.istn.ac.id/index.php/rekayasainformasi/article/view/1226

Tiert, B. D., Dharmawan, A., & Gondohanindijo, J. 2024. Perancangan Sistem Informasi Berita Otomotif Berbasis Website Dengan PHP dan MySQL. *INTECOMS: Journal of Information Technology and Computer Science*. Vol 7 No 4. Halaman 1250–1256. Diakses dari https://doi.org/10.31539/intecoms.v7i4.10955

Tribunnews Depok. 2024, 4 April. Jelang Lebaran 2024, Bengkel Motor di Depok Sibuk Layani Calon Pemudik. Diakses pada 28 Juli 2026, dari https://depok.tribunnews.com/2024/04/04/jelang-lebaran-2024-bengkel-motor-di-depok-sibuk-layani-calon-pemudik

Universitas Gunadarma. 2025. *Pedoman Penulisan Ilmiah*. Depok: Universitas Gunadarma.

Wau, K. 2022. Pengembangan Sistem Informasi Persediaan Gudang Berbasis Website Dengan Metode Waterfall. *Jurnal Teknik, Komputer, Agroteknologi dan Sains (MAROSTEK)*. Vol 1 No 1. Halaman 10–23. Diakses dari https://doi.org/10.56248/marostek.v1i1.8

Wuladari, C., & Fersellia, F. 2025. Implementasi Sistem Informasi Manajemen Bengkel Berbasis Web untuk Peningkatan Efisiensi Operasional (Studi Kasus: Bengkel AA Motor). *INSOLOGI: Jurnal Sains dan Teknologi*. Vol 4 No 3. Halaman 551–562. Diakses dari https://doi.org/10.55123/insologi.v4i3.5587

Yulianti, Y., Desyani, T., Chaniago, R. R., Iswanto, H., Suroso, E., & Hermanto, T. S. 2022. Pengujian Aplikasi Sistem Informasi Akademik Berbasis Website Menggunakan Teknik Equivalence Partitioning dan Metode Black Box. *Jurnal Informatika Universitas Pamulang*. Vol 7 No 1. Halaman 145–150.
