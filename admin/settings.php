<?php
require_once '../config.php';
require_once 'auth-check.php';

// Logika untuk menyimpan pengaturan saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['settings'])) {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO gateway_settings (gateway_code, setting_key, setting_value) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    
    foreach ($_POST['settings'] as $gateway_code => $gateway_settings) {
        foreach ($gateway_settings as $key => $value) {
            $stmt->execute([$gateway_code, $key, trim($value)]);
        }
    }
    $pdo->commit();
    $success_message = "Pengaturan berhasil disimpan!";
}

// Ambil semua pengaturan dari database untuk ditampilkan
$settings = [];
$stmt_select = $pdo->query("SELECT * FROM gateway_settings");
while ($row = $stmt_select->fetch(PDO::FETCH_ASSOC)) {
    $settings[$row['gateway_code']][$row['setting_key']] = $row['setting_value'];
}
?>
<h2>Pengaturan Payment Gateway</h2>
<?php if (isset($success_message)) { echo "<p class='success'>$success_message</p>"; } ?>

<form action="" method="POST">
    <?php foreach (SUPPORTED_GATEWAYS as $gateway): ?>
        <div class="gateway-settings-box">
            <h3><?php echo ucfirst($gateway); ?></h3>
            
            <label>
                <input type="hidden" name="settings[<?php echo $gateway; ?>][is_live]" value="0">
                <input type="checkbox" name="settings[<?php echo $gateway; ?>][is_live]" value="1" <?php echo (($settings[$gateway]['is_live'] ?? 0) == 1) ? 'checked' : ''; ?>>
                Aktifkan Mode Live
            </label>

            <label>API Key / Client ID (Sandbox)</label>
            <input type="text" name="settings[<?php echo $gateway; ?>][api_key_sandbox]" value="<?php echo htmlspecialchars($settings[$gateway]['api_key_sandbox'] ?? ''); ?>">

            <label>API Key / Client ID (Live)</label>
            <input type="text" name="settings[<?php echo $gateway; ?>][api_key_live]" value="<?php echo htmlspecialchars($settings[$gateway]['api_key_live'] ?? ''); ?>">
            
            <label>Secret Key / Server Key (Sandbox)</label>
            <input type="text" name="settings[<?php echo $gateway; ?>][secret_key_sandbox]" value="<?php echo htmlspecialchars($settings[$gateway]['secret_key_sandbox'] ?? ''); ?>">
            
            <label>Secret Key / Server Key (Live)</label>
            <input type="text" name="settings[<?php echo $gateway; ?>][secret_key_live]" value="<?php echo htmlspecialchars($settings[$gateway]['secret_key_live'] ?? ''); ?>">

            <?php if ($gateway === 'paypal'): ?>
                <label>Konversi Rate (1 USD = ? IDR)</label>
                <input type="number" step="0.01" name="settings[<?php echo $gateway; ?>][usd_rate]" value="<?php echo htmlspecialchars($settings[$gateway]['usd_rate'] ?? '15000'); ?>">
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    <button type="submit">Simpan Semua Pengaturan</button>
</form>