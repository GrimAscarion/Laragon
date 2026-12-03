<?php
/**
 * Konfigurasi Database Versi Production (ByetHost / VistaPanel / Shared Hosting)
 *
 * CARA PAKAI:
 * 1. Salin file ini ke folder: config/config.production.php di server hosting.
 * 2. Sesuaikan nilai host, dbname, user, dan pass sesuai data di VistaPanel -> MySQL Databases.
 * 3. Pastikan 'debug' tetap bernilai false di lingkungan production.
 */

return [
    'host'    => 'sqlXXX.byethost17.com', // Ganti dengan MySQL Host Name dari VistaPanel
    'dbname'  => 'b17_XXXXXXXX_inventorisparepart', // Ganti dengan nama database ByetHost
    'user'    => 'b17_XXXXXXXX', // Ganti dengan MySQL User Name dari VistaPanel
    'pass'    => 'PASSWORD_DATABASE_ANDA', // Ganti dengan password akun hosting / DB
    'port'    => '3306',
    'charset' => 'utf8mb4',
    'debug'   => false,
];
