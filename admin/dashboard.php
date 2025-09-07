<?php
require_once '../config.php';
require_once 'auth-check.php'; // Wajib ada untuk keamanan
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style> /* CSS untuk menu admin */ </style>
</head>
<body>
    <div class="admin-header">
        Selamat datang, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!
        <a href="logout.php">Logout</a>
    </div>
    <div class="admin-nav">
        <a href="dashboard.php">Dashboard</a>
        <a href="manage-plugins.php">Kelola Plugin</a>
        <a href="manage-licenses.php">Kelola Lisensi</a>
        <a href="generate-key.php">Buat Lisensi Manual</a>
        <a href="settings.php">Pengaturan Gateway</a>
    </div>
    <div class="admin-content">
        <h2>Dashboard</h2>
        <p>Pilih menu di atas untuk mulai mengelola lisensi.</p>
    </div>
</body>
</html>