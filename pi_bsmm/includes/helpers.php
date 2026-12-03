<?php
/**
 * Fungsi Pembantu Umum & Keamanan Modul Pelanggan
 * Bengkel Siska Maju Motor
 */

function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function workshop_info(): array
{
    return [
        'nama'      => 'Bengkel Siska Maju Motor',
        'alamat'    => 'Jl. Raya Kalisuren No. 2, RT 01/RW 01, Kp. Berkat, Desa Kalisuren, Kec. Tajur Halang, Kab. Bogor, Jawa Barat 16320',
        'telp'      => '0821-2270-7303',
        'wa_number' => '6282122707303',
        'jam_buka'  => 'Setiap Hari: 08.00 - 17.00 WIB',
    ];
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function is_logged_in(): bool
{
    return !empty($_SESSION['customer_id']);
}

function require_login(string $redirectAfter = ''): int
{
    if (!is_logged_in()) {
        set_flash('auth', 'Silakan masuk ke akun Anda terlebih dahulu untuk melanjutkan.', 'warning');
        if ($redirectAfter !== '') {
            $_SESSION['redirect_after_login'] = safe_redirect_target($redirectAfter, 'index.php');
        }
        header('Location: login.php');
        exit;
    }
    return (int)$_SESSION['customer_id'];
}

function set_flash(string $key, string $message, string $type = 'success'): void
{
    $_SESSION['flash_' . $key] = [
        'message' => $message,
        'type'    => $type,
    ];
}

function get_flash(string $key): ?array
{
    $fullKey = 'flash_' . $key;
    if (!empty($_SESSION[$fullKey])) {
        $flash = $_SESSION[$fullKey];
        unset($_SESSION[$fullKey]);
        return $flash;
    }
    return null;
}

function format_rupiah($nominal): string
{
    return 'Rp ' . number_format((float)$nominal, 0, ',', '.');
}

function resolve_image_url(?string $imageUrl, string $fallback = 'assets/img/logo_web.png'): string
{
    $url = trim((string)($imageUrl ?? ''));
    if ($url === '' || $url === 'default.jpg') {
        return $fallback;
    }
    if (filter_var($url, FILTER_VALIDATE_URL)) {
        return $url;
    }
    if (str_starts_with($url, 'assets/')) {
        return $url;
    }
    $localPath = __DIR__ . '/../assets/img/' . $url;
    if (file_exists($localPath)) {
        return 'assets/img/' . $url;
    }
    return $fallback;
}

function safe_redirect_target(string $target, string $default = 'katalog.php'): string
{
    $target = trim($target);
    if ($target === '' || preg_match('#^(https?:)?//#i', $target) || str_contains($target, "\n") || str_contains($target, "\r")) {
        return $default;
    }

    $parts = parse_url($target);
    if ($parts === false || !empty($parts['host']) || !empty($parts['scheme'])) {
        return $default;
    }

    $path = ltrim($parts['path'] ?? '', '/');
    $allowedPages = [
        'index.php',
        'katalog.php',
        'promo.php',
        'kontak.php',
        'booking_servis.php',
        'profil_akun.php',
        'checkout.php',
    ];

    if (!in_array($path, $allowedPages, true)) {
        return $default;
    }

    return !empty($parts['query']) ? $path . '?' . $parts['query'] : $path;
}

function get_cart_count(PDO $pdo, ?int $customerId): int
{
    if (!$customerId) {
        return 0;
    }
    $stmt = $pdo->prepare('SELECT COALESCE(SUM(qty), 0) FROM keranjang WHERE customer_id = ?');
    $stmt->execute([$customerId]);
    return (int)$stmt->fetchColumn();
}

function get_shipping_options(): array
{
    return [
        'ambil' => [
            'label'       => 'Ambil di Bengkel (Siska Maju Motor)',
            'estimasi'    => 'Siap diambil di hari yang sama',
            'ongkir'      => 0,
        ],
        'reguler' => [
            'label'       => 'Reguler (JNE / J&T)',
            'estimasi'    => 'Estimasi 2-3 Hari Kerja',
            'ongkir'      => 15000,
        ],
        'express' => [
            'label'       => 'Kargo / Express',
            'estimasi'    => 'Estimasi 1-2 Hari Kerja',
            'ongkir'      => 25000,
        ],
    ];
}

function get_payment_methods(): array
{
    return [
        'Virtual Account BCA',
        'QRIS',
        'COD',
    ];
}

function validate_voucher(PDO $pdo, string $kode, int $subtotal): array
{
    $kode = strtoupper(trim($kode));
    if ($kode === '') {
        return ['valid' => false, 'diskon' => 0, 'kode' => null, 'message' => ''];
    }

    $stmt = $pdo->prepare('SELECT * FROM promos WHERE kode_voucher = ? AND is_active = 1 AND berlaku_hingga >= NOW() LIMIT 1');
    $stmt->execute([$kode]);
    $promo = $stmt->fetch();

    if (!$promo) {
        return ['valid' => false, 'diskon' => 0, 'kode' => null, 'message' => 'Kode voucher tidak ditemukan atau sudah kedaluwarsa.'];
    }

    if ($subtotal < (int)$promo['min_belanja']) {
        return [
            'valid'   => false,
            'diskon'  => 0,
            'kode'    => null,
            'message' => 'Minimal belanja untuk voucher ' . $kode . ' adalah ' . format_rupiah($promo['min_belanja']) . '.',
        ];
    }

    if ($promo['tipe_diskon'] === 'persen') {
        $diskon = (int)floor($subtotal * ((int)$promo['nilai_diskon'] / 100));
        if ((int)$promo['maks_diskon'] > 0) {
            $diskon = min($diskon, (int)$promo['maks_diskon']);
        }
    } else {
        $diskon = (int)$promo['nilai_diskon'];
    }

    $diskon = min($diskon, $subtotal);

    return [
        'valid'   => true,
        'diskon'  => $diskon,
        'kode'    => $promo['kode_voucher'],
        'message' => 'Voucher ' . $promo['kode_voucher'] . ' berhasil diterapkan (hemat ' . format_rupiah($diskon) . ').',
    ];
}

function get_service_time_slots(): array
{
    return ['08:30', '09:30', '10:30', '11:30', '13:00', '14:00', '15:00', '16:00'];
}
