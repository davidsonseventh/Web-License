<?php
require_once '../config.php';
require_once 'auth-check.php';

// Logika untuk menyimpan plugin baru atau update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ... (kode untuk INSERT atau UPDATE ke tabel `plugins`)
}

// Ambil semua plugin dari database
$plugins = $pdo->query("SELECT * FROM plugins ORDER BY plugin_name ASC")->fetchAll();
?>
<h2>Kelola Plugin</h2>
<div class="plugin-form">
    <h3>Tambah/Edit Plugin</h3>
    <form action="" method="POST">
        <input type="hidden" name="plugin_id" value=""> <label>Nama Plugin</label>
        <input type="text" name="plugin_name" required>
        <label>Identifier Plugin (unik, cth: wppob-manager)</label>
        <input type="text" name="plugin_identifier" required>
        <label>Harga per Tahun (IDR)</label>
        <input type="number" name="price_per_year" required>
        <button type="submit">Simpan Plugin</button>
    </form>
</div>

<div class="plugin-list">
    <h3>Daftar Plugin</h3>
    <table>
        <thead>
            <tr>
                <th>Nama Plugin</th>
                <th>Identifier</th>
                <th>Harga per Tahun</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($plugins as $plugin): ?>
                <tr>
                    <td><?php echo htmlspecialchars($plugin['plugin_name']); ?></td>
                    <td><?php echo htmlspecialchars($plugin['plugin_identifier']); ?></td>
                    <td>Rp <?php echo number_format($plugin['price_per_year']); ?></td>
                    <td><a href="?edit=<?php echo $plugin['id']; ?>">Edit</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>