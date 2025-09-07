<?php
require_once '../config.php';
require_once 'auth-check.php';

$generated_key = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $domain = trim($_POST['domain']);
    $expiry_date = $_POST['expiry_date'];
    $plugin_id = $_POST['plugin_id'];
    
    // Logika pembuatan kunci lisensi (enkripsi/hash)
    $data_to_encrypt = "$domain|$expiry_date|" . LICENSE_SECRET_KEY;
    $encrypted_data = openssl_encrypt($data_to_encrypt, 'aes-256-cbc', LICENSE_ENCRYPTION_KEY, 0, LICENSE_ENCRYPTION_IV);
    $generated_key = base64_encode($encrypted_data);

    // Simpan ke database tabel `licenses`
    $stmt = $pdo->prepare("INSERT INTO licenses (plugin_id, license_key, domain, expiry_date) VALUES (?, ?, ?, ?)");
    $stmt->execute([$plugin_id, $generated_key, $domain, $expiry_date]);
}

$plugins = $pdo->query("SELECT * FROM plugins")->fetchAll();
?>
<h2>Buat Lisensi Manual</h2>
<form action="" method="POST">
    <label>Pilih Plugin:</label>
    <select name="plugin_id" required>
        <?php foreach($plugins as $plugin): ?>
            <option value="<?php echo $plugin['id']; ?>"><?php echo htmlspecialchars($plugin['plugin_name']); ?></option>
        <?php endforeach; ?>
    </select>
    
    <label>Nama Domain:</label>
    <input type="text" name="domain" required>
    
    <label>Tanggal Kedaluwarsa:</label>
    <input type="date" name="expiry_date" required>
    
    <button type="submit">Buat Kunci</button>
</form>

<?php if ($generated_key): ?>
    <div class="result">
        <h3>Lisensi Berhasil Dibuat:</h3>
        <pre><?php echo htmlspecialchars($generated_key); ?></pre>
    </div>
<?php endif; ?>