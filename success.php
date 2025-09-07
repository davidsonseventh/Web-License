<?php
require 'config.php';
// Anda perlu menginstal SDK Midtrans via Composer: composer require midtrans/midtrans-php
require_once 'vendor/autoload.php';

// 1. Ambil & validasi data dari form (domain, email, harga, durasi, dll)
// ...

// 2. Buat record transaksi di DB dengan status 'pending' & dapatkan $transaction_id
// ...

// 3. Inisialisasi Midtrans
$settings = get_gateway_settings('midtrans'); // Fungsi helper untuk ambil setting dari DB
\Midtrans\Config::$serverKey = $settings['is_live'] ? $settings['secret_key_live'] : $settings['secret_key_sandbox'];
\Midtrans\Config::$isProduction = (bool)$settings['is_live'];
\Midtrans\Config::$isSanitized = true;
\Midtrans\Config::$is3ds = true;

// 4. Siapkan parameter untuk Midtrans
$params = [
    'transaction_details' => [
        'order_id' => $transaction_id,
        'gross_amount' => $final_amount,
    ],
    'customer_details' => [
        'email' => $email,
        'phone' => $phone,
    ],
];

// 5. Dapatkan Snap Token dan arahkan pengguna
try {
    $snapToken = \Midtrans\Snap::getSnapToken($params);
    // Buat halaman pembayaran sederhana yang memuat Snap.js
    header('Location: /payment-page.php?token=' . $snapToken);
    exit();
} catch (Exception $e) {
    die('Error Midtrans: ' . $e->getMessage());
}
?>