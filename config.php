<?php
require 'config.php';
require_once 'vendor/autoload.php';

// Inisialisasi Midtrans (sama seperti di atas)
// ...

try {
    $notif = new \Midtrans\Notification();
} catch (Exception $e) {
    die('Gagal memproses notifikasi.');
}

$transaction = $notif->transaction_status;
$type = $notif->payment_type;
$order_id = $notif->order_id; // Ini adalah transaction_id kita
$fraud = $notif->fraud_status;

if ($transaction == 'capture' || $transaction == 'settlement') {
    // Verifikasi tanda tangan (signature key)
    // ...
    
    // Jika valid, update status transaksi menjadi 'completed'
    // ...
    
    // Ambil detail transaksi (domain, expiry_date) dari DB
    // ...

    // Buat kunci lisensi, simpan, dan kirim email ke pelanggan
    // ...
}
?>