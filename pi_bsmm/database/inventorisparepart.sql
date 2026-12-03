-- --------------------------------------------------------
-- Basis Data Terintegrasi: inventorisparepart
-- Sistem Informasi Bengkel Siska Maju Motor (Modul Admin & Pelanggan)
-- Kompatibel: MySQL 8.x (Laragon) & MariaDB 10.x (ByetHost/VistaPanel)
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+07:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;

-- Untuk penggunaan lokal (Laragon), uncomment 2 baris di bawah jika database belum dibuat:
-- CREATE DATABASE IF NOT EXISTS `inventorisparepart` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE `inventorisparepart`;

-- --------------------------------------------------------
-- 1. Tabel users (Admin / Staff - sinkron dengan Modul Admin)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('admin','staff') COLLATE utf8mb4_unicode_ci DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `users` (`id`, `username`, `email`, `password`, `google_id`, `role`, `created_at`) VALUES
	(1, 'admin', 'admin@siskamajumotor.com', '$2y$10$g27xBMI49yVpTcm948jiBupgZmm/bnpjtmkjjUuWUcLOipOws0WJS', NULL, 'admin', '2026-07-21 15:12:15');

-- --------------------------------------------------------
-- 2. Tabel categories (sinkron dengan Modul Admin: name, description)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
	(1, 'Oli Samping', 'Pelumas mesin motor 2-Tak', '2026-07-21 15:12:14'),
	(2, 'Oli Mesin', 'Oli mesin motor 2T, 4T, matic, dan racing', '2026-07-21 15:12:14'),
	(3, 'Minyak', 'Minyak rem dan cairan perawatan kendaraan', '2026-07-21 15:12:14'),
	(4, 'Mesin', 'Komponen mekanis dan engkol mesin', '2026-07-21 15:12:14'),
	(5, 'Aksesoris', 'Aksesoris, spion, ban, dan perlengkapan motor', '2026-07-21 15:12:14'),
	(6, 'Kelistrikan', 'Aki, busi, koil, dan soket kelistrikan', '2026-07-21 15:12:14'),
	(7, 'Gasket', 'Karet head dan paking mesin', '2026-07-21 15:12:14'),
	(8, 'PER', 'Per shock dan per kampas rem', '2026-07-21 15:12:14'),
	(9, 'Rem Cakram', 'Piringan cakram dan kampas rem', '2026-07-21 15:12:14'),
	(10, 'SEAL', 'Seal kruk as dan lem gasket', '2026-07-21 15:12:14'),
	(11, 'Bearing', 'Laher / bearing roda dan mesin', '2026-07-21 15:12:14');

-- --------------------------------------------------------
-- 3. Tabel spareparts (sinkron dengan Modul Admin + image_url untuk Pelanggan)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `spareparts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_id` int DEFAULT NULL,
  `merk_tipe_motor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `spek` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_modal` decimal(12,2) NOT NULL DEFAULT '0.00',
  `harga_jual` decimal(12,2) NOT NULL DEFAULT '0.00',
  `stok` int NOT NULL DEFAULT '0',
  `min_stok` int NOT NULL DEFAULT '5',
  `image_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT 'default.jpg',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_spareparts_category` (`category_id`),
  CONSTRAINT `fk_spareparts_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=115 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `spareparts` (`id`, `category_id`, `merk_tipe_motor`, `spek`, `harga_modal`, `harga_jual`, `stok`, `min_stok`, `image_url`, `created_at`) VALUES
	(1, 1, 'Motor 2T', 'CASTROL 2T', 46000.00, 54000.00, 10, 5, 'https://images.sip-scootershop.com/cdn-cgi/imagedelivery/7WkrUYN4GAew8Bx4sug9hQ/t9sQdk_x-kCNpNCix4tyUQ/2400x2400', '2026-07-21 15:12:15'),
	(2, 2, 'Bebek', 'CASTROL ACTIV 0,8L', 34000.00, 45000.00, 10, 5, 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full//catalog-image/101/MTA-101876518/castrol_oli_castrol_activ_20w40_0-8l_full02_l7xym634.jpg', '2026-07-21 15:12:15'),
	(3, 2, 'Matic', 'CASTROL ACTIV MATIC', 53000.00, 53000.00, 10, 5, 'https://img.lazcdn.com/g/p/9ae22dc449684afe8a709b0c53e2ddfa.jpg_720x720q80.jpg', '2026-07-21 15:12:15'),
	(4, 2, 'Motor 4T', 'CASTROL GO 0,8', 36000.00, 45000.00, 10, 5, 'https://down-id.img.susercontent.com/file/id-11134207-7rbk9-matjzvtjayamaa', '2026-07-21 15:12:15'),
	(5, 2, 'Matic', 'CASTROL MATIC', 42000.00, 54000.00, 10, 5, 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full//97/MTA-39624712/castrol_castrol_full01.jpg', '2026-07-21 15:12:15'),
	(6, 2, 'Bebek', 'CASTROL POWER 0,8L', 42000.00, 55000.00, 10, 5, 'https://down-id.img.susercontent.com/file/74c288d9b1c2468f6484601b61572ff3', '2026-07-21 15:12:15'),
	(7, 2, 'Bebek', 'CASTROL POWER 1L', 50000.00, 58000.00, 10, 5, 'https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/img/VqbcmM/2025/2/12/1e2d410e-4c3d-440c-825a-69a290e7c212.jpg~tplv-aphluv4xwc-resize-jpeg:700:0.jpg', '2026-07-21 15:12:15'),
	(8, 2, 'Bebek', 'ENDURO 0,8L', 39000.00, 47000.00, 10, 5, 'https://down-id.img.susercontent.com/file/id-11134207-7ra0l-mbdmc6euf5w914', '2026-07-21 15:12:15'),
	(9, 2, 'Bebek', 'ENDURO 1L', 45000.00, 53000.00, 10, 5, 'https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/6992a20704474c52a1b3516c768c22b9~tplv-aphluv4xwc-resize-jpeg:700:0.jpeg', '2026-07-21 15:12:15'),
	(10, 2, 'Matic', 'ENDURO MATIC 0,8L', 44000.00, 52000.00, 10, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQAP6x-lhnht42S7vLMWceEJtjh45Lmn7JLLBlLifVH28MTCA6y2EYCs5Y&s=10', '2026-07-21 15:12:15'),
	(11, 2, 'Matic', 'ENDURO MATIC 1L', 48000.00, 57000.00, 10, 5, 'https://down-id.img.susercontent.com/file/id-11134207-7rbk2-m7hpqex3os5xca', '2026-07-21 15:12:15'),
	(12, 2, 'Batangan', 'ENDURO RACING 1L', 56000.00, 63000.00, 10, 5, 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full//101/MTA-71541587/enduro_oli-pertamina-enduro-4t-racing-1l-sae-10w-40_full04.jpg', '2026-07-21 15:12:15'),
	(13, 2, 'Bebek 2T', 'EVALUBE 2T', 27000.00, 35000.00, 10, 5, 'https://down-id.img.susercontent.com/file/6a11639b2c2e4257f1941866909c0c4d', '2026-07-21 15:12:15'),
	(14, 2, 'Bebek 2T, Mesin Rumput', 'EVALUBE 2T PRO', 34000.00, 42000.00, 10, 5, 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full//93/MTA-4737404/evalube_evalube_2t_pro_synthetic_motor_oil_0_7_l__full00.jpg', '2026-07-21 15:12:15'),
	(15, 2, 'Matic', 'EVALUBE MATIC', 34000.00, 42000.00, 10, 5, 'https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/cee324811a4d46a58173e8fca6fd02b9~tplv-aphluv4xwc-resize-jpeg:700:0.jpeg', '2026-07-21 15:12:15'),
	(16, 2, 'Bebek SCOOTER, Mesin Rumput', 'EVALUBE SCOOTER 4T', 34000.00, 42000.00, 10, 5, 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full//95/MTA-39624610/evalube_evalube_full01.jpg', '2026-07-21 15:12:15'),
	(17, 2, 'Bebek 4T', 'EVALUBE 4T', 30000.00, 38000.00, 10, 5, 'https://images.tokopedia.net/img/cache/700/product-1/2020/8/6/18170234/18170234_7e94eb47-d8a8-422d-9730-1a7d31d0c65a_700_700.webp', '2026-07-21 15:12:15'),
	(18, 2, 'Bebek 4T', 'ENEOS 4T', 40000.00, 47000.00, 10, 5, 'https://eneos-website-dev.s3.amazonaws.com/product/1724921308_4T%20Touring%20SAE%2010W-40%20SL:MA.png', '2026-07-21 15:12:15'),
	(19, 2, 'Bebek', 'FEDERAL 0,8L', 38000.00, 46000.00, 10, 5, 'https://down-id.img.susercontent.com/file/id-11134207-8224r-mjl9pm8y88p2cc', '2026-07-21 15:12:15'),
	(20, 2, 'Batangan', 'FEDERAL 1L', 50000.00, 58000.00, 10, 5, 'https://sumberbaruban.com/wp-content/uploads/2025/02/RACING-MATIC-10W-40-1-Liter.jpg', '2026-07-21 15:12:15'),
	(21, 2, 'Matic', 'FEDERAL MATIC', 52000.00, 60000.00, 10, 5, 'https://federaloil.co.id/assets/captcha/product_image/2026/07/federal-matic-ultratec_600_600.png?v=12', '2026-07-21 15:12:15'),
	(22, 2, 'Batangan', 'FEDERAL RACING 1L', 53000.00, 65000.00, 10, 5, 'https://federaloil.co.id/assets/captcha/product_image/2025/01/FederalRacing-mn-10w40_300.png', '2026-07-21 15:12:15'),
	(23, 2, 'Bebek', 'FEDERAL XX 0,8L', 44000.00, 57000.00, 10, 5, 'https://sumberbaruban.com/wp-content/uploads/2025/02/9-01.jpg', '2026-07-21 15:12:15'),
	(24, 2, 'Batangan', 'FEDERAL XX 1L', 44000.00, 53000.00, 10, 5, 'https://federaloil.co.id/assets/captcha/product_image/2026/07/federal-ultratec-xx_600.png', '2026-07-21 15:12:15'),
	(25, 1, 'Bebek', 'INDEMITSU 2T', 54000.00, 65000.00, 10, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRxfNnSyT-5IwoyYLmnbdIC-LJHXuCj5iuOkIjT4y-fEUANbV5HjcEh3sUq&s=10', '2026-07-21 15:12:15'),
	(26, 2, 'Bebek', 'MESRAN 0,8L', 40000.00, 48000.00, 10, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQabgTb4p1nfzkZhHgQqWZt7LeicwM4-xdk7iVjW_dpObAoujhWH1OFg4Z_&s=10', '2026-07-21 15:12:15'),
	(27, 2, 'Bebek', 'MESRAN 1L', 42000.00, 51000.00, 10, 5, 'https://down-id.img.susercontent.com/file/d1ff3e96870335d0d9bcfe5624980c4a', '2026-07-21 15:12:15'),
	(28, 2, 'Bebek', 'MESRAN B', 40000.00, 45000.00, 10, 5, 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full//97/MTA-6696331/pertamina_pertamina_mesran_b40_sae_40_diesel_oil_galon_mobil_4_liter_-dijamin_asli-_full02_bqrpfmtm.jpg', '2026-07-21 15:12:15'),
	(29, 2, 'Matic', 'MOTUL MATIC 0,8L', 51000.00, 65000.00, 10, 5, 'https://down-id.img.susercontent.com/file/id-11134207-7qula-lkiyaj5elintdc', '2026-07-21 15:12:15'),
	(30, 2, 'Batangan', 'MOTUL 1L', 60000.00, 100000.00, 5, 5, 'https://cdn.ruparupa.io/fit-in/850x850/filters:format(webp)/filters:watermark(content.ruparupa.io,products/wm/rr.png,0,-0,0,100,100)/ruparupa-com/image/upload/Products/10071988_1.jpg', '2026-07-21 15:12:15'),
	(31, 2, 'Batangan', 'MPX 1 1L', 55000.00, 62000.00, 10, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR6Lt0Yd4OTQ5iAdFRPvLgPydIz1j0WaqTYJPPjfCJFjaPvwKGPxPi1aqid&s=10', '2026-07-21 15:12:15'),
	(32, 2, 'Bebek', 'MPX 1 0,8L', 49000.00, 56000.00, 10, 5, 'https://down-id.img.susercontent.com/file/id-11134207-7qul2-lgojv9te0g6j0d', '2026-07-21 15:12:15'),
	(33, 2, 'Matic', 'MPX 2 0,65L', 43000.00, 55000.00, 10, 5, 'https://www.hondacengkareng.com/wp-content/uploads/2023/03/MPX2.jpg', '2026-07-21 15:12:15'),
	(34, 2, 'Matic', 'MPX 2 0,8L', 52000.00, 60000.00, 10, 5, 'https://www.hondacengkareng.com/wp-content/uploads/2021/04/Oli-MPX2.jpg', '2026-07-21 15:12:15'),
	(35, 2, 'Batangan', 'PRIMA XP 1L', 45000.00, 53000.00, 10, 5, 'https://media.monotaro.id/mid01/big/Otomotif%2C%20Truk%20%26%20Sepeda%20Motor/Oli%2C%20Bahan%20Kimia%2C%20Perbaikan/Oli%20Otomotive/Oli%20Mesin/Pertamina%20%C3%8Bngine%20Oil%20Prima%20XP%20Min%2020W-50%20API%20SL%20(Oli%20Mesin)/g6P104857582-1.jpg', '2026-07-21 15:12:15'),
	(36, 2, 'Bebek', 'REPSOL 0,8L', 35000.00, 45000.00, 10, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRtCz6Kzje2gDcwfoFi_igB3in-KVZ8vflewcoZZNKTkLXCwbeLTzb9lzE&s=10', '2026-07-21 15:12:15'),
	(37, 2, 'Batangan', 'REPSOL 1L', 42000.00, 50000.00, 10, 5, 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full//catalog-image/96/MTA-139055260/br-m036969-02800_oli-mesin-motor-repsol-mxr-matic-platinum-10w-40-sn-mb-1-liter_full01-64b322e2.jpg', '2026-07-21 15:12:15'),
	(38, 2, 'Matic', 'REPSOL MATIC 0,8L', 35000.00, 43000.00, 10, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQoFElKAlW0S-thUbHkQItbFxPu-HKNo9GIZImbZNudDpEgjMEmiqxtuck&s=10', '2026-07-21 15:12:15'),
	(39, 1, 'Bebek 2T', 'SHEL 2T', 34000.00, 42000.00, 10, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ38BwiwJ9mRVQGkSmnp7HX4tmt6dbMtKMmRX74JuemXXMRtsa4W0jOwLZ1&s=10', '2026-07-21 15:12:15'),
	(40, 2, 'Bebek 8L', 'SHEL AX-7 0,8L', 52000.00, 60000.00, 10, 5, 'https://down-id.img.susercontent.com/file/id-11134207-7r992-lrnzriak8mqv23', '2026-07-21 15:12:15'),
	(41, 2, 'Batangan', 'SHEL AX-7 1L', 56000.00, 65000.00, 10, 5, 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full//catalog-image/102/MTA-117892362/shell_oli_shell_advance_ax7_matic_10w40_1lt_mb_full01_fgqi0d9f.jpg', '2026-07-21 15:12:15'),
	(42, 2, 'Matic', 'SHEL AX-7 MATIC 1L', 57000.00, 66000.00, 10, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSk3LHWZzMW5m3bdiMU3GAw0PdUniXmOe4nyUTVmCdXcoZZLSz9Joex2vo&s=10', '2026-07-21 15:12:15'),
	(43, 2, 'Bebek', 'SHEL AX-5 0,8L 2T', 42000.00, 50000.00, 10, 5, 'https://down-id.img.susercontent.com/file/2ef932ff25cc134ebaac02a204bad8f2', '2026-07-21 15:12:15'),
	(44, 2, 'Bebek', 'SHEL AX-5 0,8L 4T', 52000.00, 62000.00, 10, 5, 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full//95/MTA-53608225/shell_oli-shell-advance-ax5-0-8l_full01.jpg', '2026-07-21 15:12:15'),
	(45, 2, 'Batangan', 'SHEL AX-5 1L', 52000.00, 65000.00, 10, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQGRZbD7fIvFFL0CWs1Unc4DYDBqv4Dvj_7-B9z3gIqoQd4Sn3Yzba36FQ&s=10', '2026-07-21 15:12:15'),
	(46, 2, 'Matic', 'SHEL AX-5 MATIC', 41000.00, 50000.00, 10, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQN7UpZY4ozo4D8_n73L6L6I_bAfY1nJphp-8h7R_ba65fORMqFw-DV8G0&s=10', '2026-07-21 15:12:15'),
	(47, 2, 'Batangan', 'SHEL HELIX 1L', 73000.00, 85000.00, 5, 5, 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full//1109/shell_shell-helix-hx5-15w---50-engine-oil-pelumas-mesin--1-liter-_full03.jpg', '2026-07-21 15:12:15'),
	(48, 2, 'Bebek', 'SGO 0,8L', 36000.00, 46000.00, 10, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSJDPQxqJXpWonT7L34R8080VCRy5dKWvdJdDaKKCAp7Gb95dJ6SAah9nOR&s=10', '2026-07-21 15:12:15'),
	(49, 2, 'Batangan', 'SGO 1L', 44000.00, 53000.00, 10, 5, 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full/catalog-image/MTA-17931379/sgo_suzuki_sgo_ecstar_sae_20-50_4t_1_liter_-dijamin_asli-_full01_c0mpgkft.jpg', '2026-07-21 15:12:15'),
	(50, 2, 'Bebek', 'SPX 1 0,8L', 52000.00, 60000.00, 10, 5, 'https://www.hondacengkareng.com/wp-content/uploads/2021/04/AHM_SPX1_7-8.jpg', '2026-07-21 15:12:15'),
	(51, 2, 'Batangan', 'SPX 1 (1200mL)', 62000.00, 70000.00, 10, 5, 'https://www.hondacengkareng.com/wp-content/uploads/2018/01/Oli-SPX1-10W30-SLMA-12L-REP-082342MAK8LN0.jpg', '2026-07-21 15:12:15'),
	(52, 2, 'Matic', 'SPX 2 0,65L', 60000.00, 67000.00, 10, 5, 'https://www.hondacengkareng.com/wp-content/uploads/2023/03/SPX2.jpg-IMAGE.jpg', '2026-07-21 15:12:15'),
	(53, 2, 'Matic', 'SPX 2 0,8L', 62000.00, 69000.00, 10, 5, 'https://www.hondacengkareng.com/wp-content/uploads/2021/03/SPX2-1.jpg', '2026-07-21 15:12:15'),
	(54, 2, 'Bebek', 'TOP 1 0,8L', 35000.00, 42000.00, 10, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSKzF28DtU7mHwdWDvciTaZm_TiRlkqAVhYQNNkqyXhF1si21l4gHAuzeNk&s=10', '2026-07-21 15:12:15'),
	(55, 2, 'Batangan', 'TOP 1 1L', 35000.00, 43000.00, 10, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSINAtIbBy0_1TEPcr_IADFZ0wm2Wcm-uq5MBeC0R1GF2tYmO68NfA5Z3A&s=10', '2026-07-21 15:12:15'),
	(56, 2, 'Matic', 'TOP 1 MATIC', 35000.00, 42000.00, 10, 5, 'https://down-id.img.susercontent.com/file/id-11134207-7rbkd-may0j48i3muj96', '2026-07-21 15:12:15'),
	(57, 2, 'Bebek', 'YAMAHALUBE GOLD 0,8L', 45000.00, 54000.00, 10, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTeOyfYjRtQ_NdRYpDw6mw4qG48NqdoAChlpWclfs7wU2GMJzmNWig_n0QO&s=10', '2026-07-21 15:12:15'),
	(58, 2, 'Matic', 'YAMAHALUBE MATIC (KUNING)', 43000.00, 52000.00, 10, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSXu5RglUdWACrBayLX82YPmz61IC0w8k3DGcMYC7mEY3dHzFJn-4ayS2E&s=10', '2026-07-21 15:12:15'),
	(59, 2, 'Bebek', 'YAMAHALUBE SILVER', 43000.00, 52000.00, 10, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSbL1BirUx3uh2wH0Of8VS47pqVXjBmGkO3fZM2TS2BLIlYUjwKGXskhDcL&s=10', '2026-07-21 15:12:15'),
	(60, 2, 'Batangan', 'YAMAHALUBE SPORT 1L', 52000.00, 62000.00, 10, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRJk54QvEv--rV_iZ7LvdAokHXNJODwmh26rc9gYeueRg&s=10', '2026-07-21 15:12:15'),
	(61, 2, 'Matic', 'YAMAHALUBE SUPER MATIC 1L', 66000.00, 75000.00, 5, 5, 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full/MTA-0129102/yamalube_yamalube-super-matic-10w-40-oli-pelumas-motor--1-l-_full03.jpg', '2026-07-21 15:12:15'),
	(62, 2, 'Batangan', 'YAMAHALUBE SUPER SPORT 4T', 75000.00, 85000.00, 5, 5, 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full/catalog-image/114/MTA-155699565/yamaha_yamalube-super-sport_full01.jpg', '2026-07-21 15:12:15'),
	(63, 3, 'Universal', 'Minyak Rem', 5000.00, 10000.00, 25, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS5aynN8VHKnHWv_IeZ_U4cue1TByoN8hb-gA_94QgLZjeDsWV9vGFn7Ulh&s=10', '2026-07-21 15:12:15'),
	(64, 4, 'Force 1-F1ZR, GL 100-Pro, dll', 'Gasket Kanalpot', 2000.00, 5000.00, 30, 5, 'https://www.hondacengkareng.com/wp-content/uploads/2020/01/Gasket-Exh-Pipe-18291KVB900.jpg', '2026-07-21 15:12:15'),
	(65, 4, 'Mio sporty', 'As kick Selah 5TL', 10000.00, 25000.00, 5, 5, 'https://down-id.img.susercontent.com/file/id-11134207-7r98v-lvwlg2yaru7gfa', '2026-07-21 15:12:15'),
	(66, 5, 'Honda', 'Kaca Spion', 13000.00, 35000.00, 10, 5, 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full//100/MTA-4938724/best_seller_best_seller_kaca_spion_motor_for_yamaha_mio-_jupiter_z-_nouvo_full03_frk2v8sj.jpg', '2026-07-21 15:12:15'),
	(67, 6, 'Universal', 'Soket Fitting Lampu Sein', 2000.00, 15000.00, 30, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS8HIXzZwttx8dOtMiBGv1WXfxY4zuw6uu9IeGM5XpkSIaHpPexl9WP4AM&s=10', '2026-07-21 15:12:15'),
	(68, 7, 'Mio J 54P', 'Karet head', 5000.00, 20000.00, 10, 5, 'https://down-id.img.susercontent.com/file/id-11134207-7r98p-lo7qo4a80gei8e', '2026-07-21 15:12:15'),
	(69, 7, 'Vario 125 KZR', 'Karet Seal head', 5000.00, 20000.00, 10, 5, 'https://www.hondacengkareng.com/wp-content/uploads/2017/11/Gasket-Head-Cover-12391GGC900.jpg', '2026-07-21 15:12:15'),
	(70, 8, 'mio 5TL', 'Per As shock depan', 13000.00, 30000.00, 6, 5, 'https://www.hondacengkareng.com/wp-content/uploads/2019/05/51401KVY731.jpg', '2026-07-21 15:12:15'),
	(71, 9, 'Vario, Beat', 'Piringan disc KVB', 39000.00, 60000.00, 5, 5, 'https://www.hondacengkareng.com/wp-content/uploads/2017/10/Disk-FR-Brake-45351KVB931-600x600.jpg', '2026-07-21 15:12:15'),
	(72, 9, 'Jupiter Z, Jupiter MX', 'Piringan disc 5TP', 47000.00, 80000.00, 2, 5, 'https://down-id.img.susercontent.com/file/id-11134207-822wn-mnf9vy4tmz2a09', '2026-07-21 15:12:15'),
	(73, 9, 'King, Jupiter MX', 'Piringan disc 2PV', 74000.00, 120000.00, 2, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTmREH3nQgnYrxX_o1PSzNC_1ClMlGO7Y2UfQjTmWpb8pv0EkcoafjUFr0&s=10', '2026-07-21 15:12:15'),
	(74, 8, 'BEAT, VARIO, dll', 'Per Kampas Rem', 2000.00, 15000.00, 30, 5, 'https://www.hondacengkareng.com/wp-content/uploads/2019/12/Per-Kampas-Rem-Cakram-Spring-Pad-45108KVBT01.jpg', '2026-07-21 15:12:15'),
	(75, 10, 'BEAT POP, BEAT ESP', 'Seal Kruk As Kiri K44', 3000.00, 20000.00, 15, 5, 'https://id-live-01.slatic.net/p/484e0572c252d0d84353a208496d99f8.jpg', '2026-07-21 15:12:15'),
	(76, 6, 'VARIO 125/150, dll', 'AKI GTZ-7 S', 156000.00, 210000.00, 3, 5, 'https://down-id.img.susercontent.com/file/sg-11134201-22120-80k56vasjclv13', '2026-07-21 15:12:15'),
	(77, 6, 'Mio', 'Coil Penyalaan 5TL', 25000.00, 60000.00, 3, 5, 'https://img.lazcdn.com/g/p/43a8f1b9d89dbf43208f01162627066e.jpg_720x720q80.jpg', '2026-07-21 15:12:15'),
	(78, 4, 'VEGA R OLD', 'Selahan Engkol', 21000.00, 45000.00, 3, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQHiiw5NBWOS_A2tFZBj_itJipn6oxCwOVCmkh0nT98NtjZ6E5IVBNs-wxU&s=10', '2026-07-21 15:12:15'),
	(79, 6, 'Vario 125, SCOOPY FI, dll', 'AKI GTZ-6 V', 130000.00, 180000.00, 23, 5, 'https://www.hondacengkareng.com/wp-content/uploads/2017/11/Battery-GTZ6V-31500KZR602.jpg', '2026-07-21 15:12:15'),
	(80, 5, 'Universal', 'Bohlam LED Osram', 28000.00, 50000.00, 6, 5, 'https://down-id.img.susercontent.com/file/id-11134207-7rasm-m4m6bp865bne6b', '2026-07-21 15:12:15'),
	(81, 6, 'Mega PRO, Tiger', 'Busi NGK D8EA', 5000.00, 25000.00, 20, 5, 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full/catalog-image/MTA-17939473/ngk_ngk_d8ea_busi_motor_full01_md4szqcn.jpg', '2026-07-21 15:12:15'),
	(82, 3, 'Universal', 'WD-40 40ML', 40000.00, 60000.00, 5, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTVSXpyUe77YVYoClqCekqDkqE3Y3WtCxI8d5GwrYtNJKAjSK80SXvRmZQ&s=10', '2026-07-21 15:12:15'),
	(83, 10, 'Universal', 'Threebond 25gr', 9000.00, 16000.00, 20, 5, 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full/catalog-image/100/MTA-177472530/threebond_lem_gasket_threebond-treebond-3bond_25gr_tb_1104_eco_full01_bli51x6k.jpg', '2026-07-21 15:12:15'),
	(84, 6, 'MIO, JUPITER, dll', 'Busi Z9Y CHAMPIION', 5000.00, 25000.00, 20, 5, 'https://down-id.img.susercontent.com/file/id-11134207-7qukx-ljt82c6lknj677', '2026-07-21 15:12:15'),
	(85, 9, 'MIO, JUPITER MX', 'Kampas Rem Belakang 5MX', 31000.00, 60000.00, 20, 5, 'https://down-id.img.susercontent.com/file/84c949f8caf7ff5e89104c136cabd9ff', '2026-07-21 15:12:15'),
	(86, 6, 'MATIC & BEBEK', 'AKI GTZ-5 S', 120000.00, 170000.00, 3, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSBUtQ07M_98UX6ryLkpoMTbrcUI4yDEarcJjO9I7r6lTl7skQoVH6OYmhf&s=10', '2026-07-21 15:12:15'),
	(87, 5, 'Universal', 'AUTOSOL 15gr', 12000.00, 20000.00, 30, 5, 'https://down-id.img.susercontent.com/file/7cc917ab1a6237f4bf7afe2e485502d7', '2026-07-21 15:12:15'),
	(88, 5, 'Universal', 'Kawat Seling Gas', 3000.00, 10000.00, 20, 5, 'https://down-id.img.susercontent.com/file/sg-11134201-7rdvu-lxybof0at75277', '2026-07-21 15:12:15'),
	(89, 5, 'Vario 125', 'Ban Luar Honda (90/90-14)', 230000.00, 280000.00, 5, 5, 'https://down-id.img.susercontent.com/file/74208deccdb6aa1315ce10dbcb1c04ac', '2026-07-21 15:12:15'),
	(90, 11, 'Universal', 'Bearing NKN 6201 ZZ', 8000.00, 20000.00, 20, 5, 'https://down-id.img.susercontent.com/file/sg-11134201-7rbmv-llemrgvhqa0k8b', '2026-07-21 15:12:15'),
	(91, 11, 'Universal', 'Bearing NKN 6202 2RS', 12000.00, 25000.00, 20, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSab9PBmjYa_84jemTSgPwhVE3qoqcOiAR6c2N95KOaXzP_rZWCDkdhp4A&s=10', '2026-07-21 15:12:15'),
	(92, 11, 'Universal', 'Bearing NKN 6203 ZZ', 12000.00, 20000.00, 20, 5, 'https://down-id.img.susercontent.com/file/sg-11134201-7rbm9-lq4hrip2qhs443', '2026-07-21 15:12:15'),
	(93, 11, 'Universal', 'Bearing NKN 6201 2RS', 9000.00, 20000.00, 20, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTN3-FK-opr9TZs0JUJL-wSD_bQcSD6SBbS9fVlnhe1tvhaxd2Dl6xLeIty&s=10', '2026-07-21 15:12:15'),
	(94, 11, 'Universal', 'Bearing NKN 6301 2RS', 9000.00, 20000.00, 20, 5, 'https://down-id.img.susercontent.com/file/sg-11134201-7rbn7-llom4311n8xx39', '2026-07-21 15:12:15'),
	(95, 11, 'Universal', 'Bearing NKN 6004 ZZ', 12000.00, 20000.00, 10, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRlV9O-jYb0NOqKI6Kt95Qi5vZm-r0SYGE7gRbgwXDFXA&s=10', '2026-07-21 15:12:15'),
	(96, 11, 'Universal', 'Bearing NKN 6001 2RS', 8000.00, 20000.00, 20, 5, 'https://down-id.img.susercontent.com/file/id-11134207-81ztg-mf592ff3bbwp52', '2026-07-21 15:12:15'),
	(97, 11, 'Universal', 'Bearing NKN 6300 2RS', 12000.00, 20000.00, 10, 5, 'https://down-id.img.susercontent.com/file/id-11134207-7r98o-lzildiskv21466', '2026-07-21 15:12:15'),
	(98, 11, 'Universal', 'Bearing NKN 6206 2RS', 28000.00, 35000.00, 10, 5, 'https://down-id.img.susercontent.com/file/5edaed4c00e9483e254fba21678d140f', '2026-07-21 15:12:15'),
	(99, 11, 'Universal', 'Bearing NKN 6304 2RS', 22000.00, 30000.00, 10, 5, 'https://down-id.img.susercontent.com/file/19ac636ae20e0bc52aa4065a521eee92', '2026-07-21 15:12:15'),
	(100, 11, 'Universal', 'Bearing NKN 6205 ZZ', 20000.00, 30000.00, 10, 5, 'https://down-id.img.susercontent.com/file/sg-11134201-7rcck-lr5n5nyeqbbm22', '2026-07-21 15:12:15'),
	(101, 11, 'Universal', 'Bearing NKN 6300 ZZ', 11000.00, 20000.00, 10, 5, 'https://down-id.img.susercontent.com/file/sg-11134201-8259s-mg3fxhfa2k219c', '2026-07-21 15:12:15'),
	(102, 11, 'Universal', 'Bearing NKN 6301 ZZ', 11000.00, 20000.00, 10, 5, 'https://down-id.img.susercontent.com/file/sg-11134201-7rcdj-lsus1jp57lyt73', '2026-07-21 15:12:15'),
	(103, 11, 'Universal', 'Bearing NKN 6901 ZZ', 11000.00, 20000.00, 10, 5, 'https://down-id.img.susercontent.com/file/id-11134207-7rasj-m5yriksuu6c8d5', '2026-07-21 15:12:15'),
	(104, 11, 'Universal', 'Bearing KOYO 6302 RMX', 20000.00, 30000.00, 10, 5, 'https://down-id.img.susercontent.com/file/id-11134207-7r98q-lwz9fwu5fay618', '2026-07-21 15:12:15'),
	(105, 11, 'Universal', 'Bearing NKN 6000 ZZ', 7000.00, 20000.00, 20, 5, 'https://down-id.img.susercontent.com/file/id-11134207-7qul8-liuwy4ywd4yf07', '2026-07-21 15:12:15'),
	(106, 11, 'Universal', 'Bearing NKN 607 2RS (Mini)', 7000.00, 20000.00, 20, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTdE33ycRzyZmtumByr9CXQgO8HwBImkF-SJKWGwFNOBGCZ911IksFwKZAF&s=10', '2026-07-21 15:12:15'),
	(107, 11, 'Universal', 'Bearing NKN 629 2RS (Mini)', 7000.00, 20000.00, 20, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQXnn52kHZRDLfINiZIY3ZlCffMmJHHff7w-XkfAtXxTSoxjrcEXvsNkvQ&s=10', '2026-07-21 15:12:15'),
	(108, 11, 'Universal', 'Bearing HONDA 63000', 7000.00, 20000.00, 20, 5, 'https://down-id.img.susercontent.com/file/id-11134207-7r98x-lz5zx2h5q4f2d0', '2026-07-21 15:12:15'),
	(109, 11, 'Universal', 'Bearing ARTCO Gerobak', 7000.00, 20000.00, 20, 5, 'https://down-id.img.susercontent.com/file/id-11134207-8224q-mkxlv4myvojn3e', '2026-07-21 15:12:15'),
	(110, 11, 'Universal', 'Bearing HONDA 6202', 7000.00, 20000.00, 20, 5, 'https://down-id.img.susercontent.com/file/105e8553e6e3ea92a30ed1fd583efbe3', '2026-07-21 15:12:15'),
	(111, 11, 'Universal', 'Bearing HONDA 6300', 7000.00, 20000.00, 20, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSmTvoI2yblFsdGKeXDHCMGtNsw_65UcPrbdU9LY9U5z5mVGbCunIto8k0&s=10', '2026-07-21 15:12:15'),
	(112, 11, 'Universal', 'Bearing HONDA 6301 RS', 7000.00, 20000.00, 15, 5, 'https://down-id.img.susercontent.com/file/62d6d7c81c4e32ca399c84cdba870781', '2026-07-21 15:12:15'),
	(113, 11, 'Universal', 'Bearing HONDA 6201', 7000.00, 20000.00, 19, 5, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS5vGouJaqIrpde1BW7lqmOeCtxR5azNl_Nt0UC5PL6cBm-OYNXO1DQIwNA&s=10', '2026-07-21 15:12:15'),
	(114, 11, 'Universal', 'Bearing NKN 62/22 2RS', 17000.00, 25000.00, 15, 5, 'https://down-id.img.susercontent.com/file/sg-11134201-22120-j73xihji7qkvb0', '2026-07-21 15:12:15');

-- --------------------------------------------------------
-- 4. Tabel suppliers
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `suppliers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `suppliers` (`id`, `name`, `contact`, `address`, `created_at`) VALUES
	(1, 'Supplier A', '08123456789', 'Bogor', '2026-07-21 15:12:15'),
	(2, 'Supplier B', '08987654321', 'Jakarta Timur', '2026-07-21 15:12:15');

-- --------------------------------------------------------
-- 5. Tabel transactions_out (sinkron dengan Modul Admin Siska)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `transactions_out` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sparepart_id` int DEFAULT NULL,
  `quantity` int NOT NULL,
  `selling_price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `transaction_date` date NOT NULL,
  `mechanic_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_trxout_sparepart` (`sparepart_id`),
  CONSTRAINT `fk_trxout_sparepart` FOREIGN KEY (`sparepart_id`) REFERENCES `spareparts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `transactions_out` (`id`, `sparepart_id`, `quantity`, `selling_price`, `transaction_date`, `mechanic_name`, `created_at`) VALUES
	(1, 114, 1, 25000.00, '2026-07-23', 'Pelanggan Web (INV-20260723-788B)', '2026-07-23 15:06:32'),
	(2, 114, 1, 25000.00, '2026-07-23', 'Pelanggan Web (INV-20260723-D9AD)', '2026-07-23 15:08:57'),
	(3, 112, 4, 20000.00, '2026-07-23', 'Pelanggan Web (INV-20260723-640A)', '2026-07-23 16:12:03'),
	(4, 114, 1, 25000.00, '2026-07-25', 'Pelanggan Web (INV-20260725-F7A6)', '2026-07-25 12:31:56'),
	(5, 114, 1, 25000.00, '2026-07-25', 'Pelanggan Web (INV-20260725-B408)', '2026-07-25 12:40:16'),
	(6, 113, 1, 20000.00, '2026-07-25', 'Pelanggan Web (INV-20260725-FD92)', '2026-07-25 12:43:48'),
	(7, 114, 1, 25000.00, '2026-07-25', 'Pelanggan Web (INV-20260725-6701)', '2026-07-25 12:48:44'),
	(8, 112, 1, 20000.00, '2026-07-25', 'Pelanggan Web (INV-20260725-E357)', '2026-07-25 13:05:28');

-- --------------------------------------------------------
-- 6. Tabel transactions (log mutasi stok umum untuk kompatibilitas Admin)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `transactions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sparepart_id` int DEFAULT NULL,
  `type` enum('masuk','keluar') COLLATE utf8mb4_unicode_ci NOT NULL,
  `qty` int NOT NULL,
  `harga` decimal(12,2) NOT NULL DEFAULT '0.00',
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_trx_sparepart` (`sparepart_id`),
  CONSTRAINT `fk_trx_sparepart` FOREIGN KEY (`sparepart_id`) REFERENCES `spareparts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 7. Tabel customers (Modul Pelanggan)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `customers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_telp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_lengkap` text COLLATE utf8mb4_unicode_ci,
  `foto_profil` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_customers_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `customers` (`id`, `nama_lengkap`, `email`, `password`, `no_telp`, `alamat_lengkap`, `foto_profil`, `created_at`) VALUES
	(1, 'Budi Santoso', 'budi@example.com', '$2y$10$g27xBMI49yVpTcm948jiBupgZmm/bnpjtmkjjUuWUcLOipOws0WJS', '081234567890', 'Jl. Merdeka No.45, Jakarta', NULL, '2026-07-21 15:12:15'),
	(2, 'Angga Prawira', 'anggaprawira567@gmail.com', '$2y$10$m90br2RTENDXYsIxkXXOkufher0TCGb0AUKdjJIQ.ZNvChW.wEPum', '08561745303', 'Jl. Kayu Manis VII No. 17, Matraman, Jakarta Timur', 'profil_2_1783047604.jpg', '2026-07-21 15:12:15');

-- --------------------------------------------------------
-- 8. Tabel keranjang (Modul Pelanggan)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `keranjang` (
  `id` int NOT NULL AUTO_INCREMENT,
  `customer_id` int NOT NULL,
  `sparepart_id` int NOT NULL,
  `qty` int NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_keranjang_cust_part` (`customer_id`, `sparepart_id`),
  KEY `keranjang_cust` (`customer_id`),
  KEY `keranjang_part` (`sparepart_id`),
  CONSTRAINT `keranjang_cust` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `keranjang_part` FOREIGN KEY (`sparepart_id`) REFERENCES `spareparts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 9. Tabel transaksi (Header Pesanan Pelanggan)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `transaksi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `invoice` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` int NOT NULL,
  `tanggal` datetime DEFAULT CURRENT_TIMESTAMP,
  `opsi_pengiriman` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Reguler (JNE/J&T)',
  `ongkir` int NOT NULL DEFAULT '0',
  `kode_voucher` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `diskon` int NOT NULL DEFAULT '0',
  `total_tagihan` int NOT NULL,
  `metode_pembayaran` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Menunggu Pembayaran',
  `alamat_pengiriman` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_transaksi_invoice` (`invoice`),
  KEY `trans_cust` (`customer_id`),
  CONSTRAINT `trans_cust` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `transaksi` (`id`, `invoice`, `customer_id`, `tanggal`, `opsi_pengiriman`, `ongkir`, `kode_voucher`, `diskon`, `total_tagihan`, `metode_pembayaran`, `status`, `alamat_pengiriman`, `catatan`) VALUES
	(1, 'INV-20260723-788B', 2, '2026-07-23 15:06:32', 'Ambil di Bengkel', 0, NULL, 0, 25000, 'COD (Bayar di Bengkel)', 'Menunggu Pembayaran', 'Jl. Kayu Manis VII No. 17, Matraman, Jakarta Timur', NULL),
	(2, 'INV-20260723-D9AD', 2, '2026-07-23 15:08:57', 'Ambil di Bengkel', 0, NULL, 0, 25000, 'COD (Bayar di Bengkel)', 'Selesai', 'Jl. Kayu Manis VII No. 17, Matraman, Jakarta Timur', NULL),
	(3, 'INV-20260723-640A', 2, '2026-07-23 16:12:03', 'Ambil di Bengkel', 0, NULL, 0, 80000, 'QRIS', 'Menunggu Pembayaran', 'Jl. Kayu Manis VII No. 17, Matraman, Jakarta Timur', NULL),
	(4, 'INV-20260725-F7A6', 2, '2026-07-25 12:31:56', 'Reguler (JNE/J&T)', 15000, NULL, 0, 40000, 'QRIS', 'Menunggu Pembayaran', 'Jl. Kayu Manis VII No. 17, Matraman, Jakarta Timur', NULL),
	(5, 'INV-20260725-B408', 2, '2026-07-25 12:40:16', 'Reguler (JNE/J&T)', 15000, NULL, 0, 40000, 'Virtual Account BCA', 'Menunggu Pembayaran', 'Jl. Kayu Manis VII No. 17, Matraman, Jakarta Timur', NULL),
	(6, 'INV-20260725-FD92', 2, '2026-07-25 12:43:48', 'Kargo/Express', 25000, NULL, 0, 45000, 'COD', 'Menunggu Pembayaran', 'Jl. Kayu Manis VII No. 17, Matraman, Jakarta Timur', NULL),
	(7, 'INV-20260725-6701', 2, '2026-07-25 12:48:44', 'Kargo/Express', 25000, NULL, 0, 50000, 'Virtual Account BCA', 'Diproses', 'Jl. Kayu Manis VII No. 17, Matraman, Jakarta Timur', NULL),
	(8, 'INV-20260725-E357', 2, '2026-07-25 13:05:28', 'Reguler (JNE/J&T)', 15000, NULL, 0, 35000, 'QRIS', 'Diproses', 'Jl. Kayu Manis VII No. 17, Matraman, Jakarta Timur', NULL);

-- --------------------------------------------------------
-- 10. Tabel transaksi_detail (Detail Item Pesanan Pelanggan)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `transaksi_detail` (
  `id` int NOT NULL AUTO_INCREMENT,
  `transaksi_id` int NOT NULL,
  `sparepart_id` int NOT NULL,
  `qty` int NOT NULL,
  `harga_satuan` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `det_trans` (`transaksi_id`),
  KEY `det_part` (`sparepart_id`),
  CONSTRAINT `det_part` FOREIGN KEY (`sparepart_id`) REFERENCES `spareparts` (`id`),
  CONSTRAINT `det_trans` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `transaksi_detail` (`id`, `transaksi_id`, `sparepart_id`, `qty`, `harga_satuan`) VALUES
	(1, 1, 114, 1, 25000),
	(2, 2, 114, 1, 25000),
	(3, 3, 112, 4, 20000),
	(4, 4, 114, 1, 25000),
	(5, 5, 114, 1, 25000),
	(6, 6, 113, 1, 20000),
	(7, 7, 114, 1, 25000),
	(8, 8, 112, 1, 20000);

-- --------------------------------------------------------
-- 11. Tabel layanan_servis (Master Layanan Reservasi Servis)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `layanan_servis` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_layanan` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estimasi_harga` int NOT NULL DEFAULT '0',
  `estimasi_durasi` int NOT NULL DEFAULT '45',
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `layanan_servis` (`id`, `nama_layanan`, `estimasi_harga`, `estimasi_durasi`, `deskripsi`, `is_active`) VALUES
	(1, 'Servis Ringan / Tune Up Matic', 65000, 45, 'Pembersihan ruang bakar/injektor, cek busi, filter udara, rem, dan setel gas.', 1),
	(2, 'Servis Ringan Motor Bebek & Sport', 60000, 45, 'Pembersihan karburator/throttle body, setel rantai, cek busi, dan pengereman.', 1),
	(3, 'Paket Ganti Oli Mesin & Gardan', 20000, 20, 'Jasa penggantian oli mesin, oli gardan (matic), dan pengecekan tekanan ban.', 1),
	(4, 'Servis CVT & Pembersihan Injektor', 85000, 60, 'Pembersihan pulley, roller, v-belt, kampas ganda, dan kalibrasi injektor.', 1),
	(5, 'Ganti Kampas Rem & Kaki-Kaki', 45000, 40, 'Pengecekan piringan cakram, minyak rem, kampas rem depan/belakang, dan bearing roda.', 1),
	(6, 'Cek Kelistrikan & Penggantian Aki', 35000, 30, 'Pemeriksaan tegangan pengisian aki, kiprok, koil, busi, dan lampu kendaraan.', 1);

-- --------------------------------------------------------
-- 12. Tabel booking_servis (Reservasi Jadwal Servis Online)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `booking_servis` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_booking` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` int NOT NULL,
  `layanan_id` int DEFAULT NULL,
  `merk_tipe_motor` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plat_nomor` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_servis` date NOT NULL,
  `jam_servis` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keluhan` text COLLATE utf8mb4_unicode_ci,
  `status` enum('Menunggu Konfirmasi','Dikonfirmasi','Sedang Dikerjakan','Selesai','Dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Menunggu Konfirmasi',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_booking_kode` (`kode_booking`),
  KEY `fk_booking_customer` (`customer_id`),
  KEY `fk_booking_layanan` (`layanan_id`),
  CONSTRAINT `fk_booking_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_booking_layanan` FOREIGN KEY (`layanan_id`) REFERENCES `layanan_servis` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `booking_servis` (`id`, `kode_booking`, `customer_id`, `layanan_id`, `merk_tipe_motor`, `plat_nomor`, `tanggal_servis`, `jam_servis`, `keluhan`, `status`) VALUES
	(1, 'SRV-20261203-A1B2', 2, 1, 'Honda Vario 125', 'B 4567 KLM', '2026-12-10', '10:00', 'Tarikan awal agak berat dan perlu cek oli gardan.', 'Dikonfirmasi');

-- --------------------------------------------------------
-- 13. Tabel promos (Voucher & Promo Aktif)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `promos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_voucher` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `badge_diskon` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `tipe_diskon` enum('persen','nominal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'nominal',
  `nilai_diskon` int NOT NULL DEFAULT '0',
  `min_belanja` int NOT NULL DEFAULT '0',
  `maks_diskon` int NOT NULL DEFAULT '0',
  `berlaku_hingga` datetime NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'assets/img/matic20.png',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_promos_kode` (`kode_voucher`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `promos` (`id`, `kode_voucher`, `judul`, `badge_diskon`, `deskripsi`, `tipe_diskon`, `nilai_diskon`, `min_belanja`, `maks_diskon`, `berlaku_hingga`, `gambar`, `is_active`) VALUES
	(1, 'MATIC20', 'Diskon Belanja Suku Cadang Matic', 'Diskon 20%', 'Berlaku untuk pembelian oli dan suku cadang motor dengan minimal belanja Rp 50.000 (maks. potongan Rp 25.000).', 'persen', 20, 50000, 25000, '2027-12-31 23:59:59', 'assets/img/matic20.png', 1),
	(2, 'YAMALUBE3', 'Potongan Spesial Oli & Pelumas', 'Hemat Rp 15.000', 'Potongan langsung Rp 15.000 untuk pembelian pelumas atau sparepart dengan minimal belanja Rp 100.000.', 'nominal', 15000, 100000, 15000, '2027-12-31 23:59:59', 'assets/img/yamalube3.png', 1),
	(3, 'NEWCUST50', 'Cashback Pelanggan Baru', 'Potongan Rp 50.000', 'Potongan langsung Rp 50.000 untuk transaksi suku cadang dengan minimal belanja Rp 200.000.', 'nominal', 50000, 200000, 50000, '2027-12-31 23:59:59', 'assets/img/newcust50.png', 1),
	(4, 'MEGASISKA', 'Mega Promo Bengkel Siska', 'Diskon 15%', 'Diskon 15% hingga Rp 30.000 untuk semua pemesanan suku cadang secara online minimal belanja Rp 75.000.', 'persen', 15, 75000, 30000, '2027-12-31 23:59:59', 'assets/img/dashboard.png', 1);

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;