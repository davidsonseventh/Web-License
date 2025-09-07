<?php
// Memuat file konfigurasi dan memulai session
require_once 'config.php';

// Ambil kunci lisensi yang disimpan di session setelah callback pembayaran
$license_key = $_SESSION['new_license_key'] ?? null;
$domain = $_SESSION['license_domain'] ?? null;

// Jika tidak ada kunci lisensi di session, berarti pengguna mengakses halaman ini secara ilegal
if (!$license_key || !$domain) {
    // Arahkan kembali ke halaman pembelian atau tampilkan pesan error
    header('Location: purchase.php');
    exit();
}

// Hapus data dari session setelah ditampilkan agar tidak bisa diakses lagi
unset($_SESSION['new_license_key']);
unset($_SESSION['license_domain']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembelian Lisensi Berhasil</title>
    <style>
        /* Tambahkan sedikit CSS untuk tampilan yang lebih baik */
        body { font-family: sans-serif; text-align: center; margin-top: 50px; }
        .license-box { border: 2px dashed #4CAF50; background-color: #f0fff0; padding: 20px; margin: 20px auto; max-width: 600px; }
        .license-key { font-family: monospace; background-color: #e9e9e9; padding: 10px; font-size: 1.2em; font-weight: bold; color: #d9534f; }
        .instructions { text-align: left; margin-top: 20px; }
    </style>
</head>
<body>

    <h1>✅ Pembayaran Berhasil!</h1>
    <p>Terima kasih telah melakukan pembelian. Lisensi Anda telah berhasil dibuat.</p>

    <div class="license-box">
        <p>Berikut adalah kunci lisensi Anda untuk domain <strong><?php echo htmlspecialchars($domain); ?></strong>:</p>
        <p class="license-key"><?php echo htmlspecialchars($license_key); ?></p>
        <p>Harap salin dan simpan kunci ini di tempat yang aman.</p>
    </div>

    <div class="instructions">
        <h4>Langkah Selanjutnya:</h4>
        <ol>
            <li>Salin kunci lisensi di atas.</li>
            <li>Buka dashboard WordPress Anda.</li>
            <li>Masuk ke menu <strong>PPOB Manager -> Pengaturan</strong>.</li>
            <li>Tempelkan kunci lisensi ke dalam kolom "Kode Lisensi" dan klik "Simpan Perubahan".</li>
        </ol>
    </div>

</body>
</html>