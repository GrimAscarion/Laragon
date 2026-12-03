<?php
require_once 'config/koneksi.php';
require_once 'includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: katalog.php');
    exit;
}

$redirect = safe_redirect_target($_POST['redirect'] ?? 'katalog.php', 'katalog.php');

if (!is_logged_in()) {
    set_flash('auth', 'Silakan masuk ke akun Anda terlebih dahulu untuk menambahkan produk ke keranjang.', 'warning');
    $_SESSION['redirect_after_login'] = $redirect;
    header('Location: login.php');
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    set_flash('keranjang', 'Permintaan tidak valid (token keamanan kadaluarsa). Silakan coba lagi.', 'error');
    header('Location: ' . $redirect);
    exit;
}

$user_id = (int)$_SESSION['customer_id'];
$action = $_POST['action'] ?? '';

if ($action === 'add') {
    $sparepart_id = (int)($_POST['id'] ?? 0);
    if ($sparepart_id <= 0) {
        set_flash('keranjang', 'Produk tidak valid.', 'error');
        header('Location: ' . $redirect);
        exit;
    }

    $stmt_part = $pdo->prepare('SELECT id, spek, stok FROM spareparts WHERE id = ? LIMIT 1');
    $stmt_part->execute([$sparepart_id]);
    $part = $stmt_part->fetch();

    if (!$part) {
        set_flash('keranjang', 'Produk tidak ditemukan di database.', 'error');
        header('Location: ' . $redirect);
        exit;
    }

    if ((int)$part['stok'] <= 0) {
        set_flash('keranjang', 'Maaf, stok ' . $part['spek'] . ' sedang habis.', 'error');
        header('Location: ' . $redirect);
        exit;
    }

    $stmt_cek = $pdo->prepare('SELECT id, qty FROM keranjang WHERE customer_id = ? AND sparepart_id = ? LIMIT 1');
    $stmt_cek->execute([$user_id, $sparepart_id]);
    $existing = $stmt_cek->fetch();

    if ($existing) {
        $new_qty = (int)$existing['qty'] + 1;
        if ($new_qty > (int)$part['stok']) {
            set_flash('keranjang', 'Jumlah di keranjang sudah mencapai batas maksimal stok (' . $part['stok'] . ' unit).', 'warning');
            header('Location: ' . $redirect);
            exit;
        }
        $stmt_update = $pdo->prepare('UPDATE keranjang SET qty = ? WHERE id = ? AND customer_id = ?');
        $stmt_update->execute([$new_qty, $existing['id'], $user_id]);
    } else {
        $stmt_insert = $pdo->prepare('INSERT INTO keranjang (customer_id, sparepart_id, qty) VALUES (?, ?, 1)');
        $stmt_insert->execute([$user_id, $sparepart_id]);
    }

    set_flash('keranjang', $part['spek'] . ' berhasil ditambahkan ke keranjang!', 'success');
    header('Location: ' . $redirect);
    exit;
}

if ($action === 'delete') {
    $cart_id = (int)($_POST['id'] ?? 0);
    $stmt_delete = $pdo->prepare('DELETE FROM keranjang WHERE id = ? AND customer_id = ?');
    $stmt_delete->execute([$cart_id, $user_id]);

    set_flash('keranjang', 'Produk dihapus dari keranjang.', 'success');
    header('Location: profil_akun.php?tab=keranjang');
    exit;
}

if ($action === 'update') {
    $cart_id = (int)($_POST['id'] ?? 0);
    $op = $_POST['op'] ?? '';

    $stmt_cek = $pdo->prepare('
        SELECT k.id, k.qty, s.stok, s.spek
        FROM keranjang k
        JOIN spareparts s ON k.sparepart_id = s.id
        WHERE k.id = ? AND k.customer_id = ?
        LIMIT 1
    ');
    $stmt_cek->execute([$cart_id, $user_id]);
    $data = $stmt_cek->fetch();

    if ($data) {
        $qty = (int)$data['qty'];
        $stok = (int)$data['stok'];

        if ($op === 'plus') {
            if ($qty + 1 <= $stok) {
                $qty++;
                $stmt_update = $pdo->prepare('UPDATE keranjang SET qty = ? WHERE id = ? AND customer_id = ?');
                $stmt_update->execute([$qty, $cart_id, $user_id]);
            } else {
                set_flash('keranjang', 'Stok ' . $data['spek'] . ' hanya tersisa ' . $stok . ' unit.', 'warning');
            }
        } elseif ($op === 'min') {
            if ($qty > 1) {
                $qty--;
                $stmt_update = $pdo->prepare('UPDATE keranjang SET qty = ? WHERE id = ? AND customer_id = ?');
                $stmt_update->execute([$qty, $cart_id, $user_id]);
            }
        }
    }

    header('Location: profil_akun.php?tab=keranjang');
    exit;
}

header('Location: katalog.php');
exit;
