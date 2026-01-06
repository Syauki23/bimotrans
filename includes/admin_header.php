<?php
// Ensure auth is checked before this header is included, or check here
if (!isset($_SESSION['admin_logged_in'])) {
    // Ideally this is handled by auth_check.php called before header
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Bimo Trans</title>
    <link rel="stylesheet" href="../public/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body style="background-color: #f1f5f9;">

    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3>Bimo Trans Admin</h3>
            </div>
            <div class="sidebar-menu">
                <a href="dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
                    <i class="fas fa-tachometer-alt" style="width:25px"></i> Dashboard
                </a>
                <a href="messages.php" class="<?= $current_page == 'messages.php' ? 'active' : '' ?>">
                    <i class="fas fa-envelope" style="width:25px"></i> Pesan Kontak
                </a>
                <a href="quotes.php" class="<?= $current_page == 'quotes.php' ? 'active' : '' ?>">
                    <i class="fas fa-file-invoice-dollar" style="width:25px"></i> Permintaan Penawaran
                </a>
                <a href="services.php" class="<?= $current_page == 'services.php' ? 'active' : '' ?>">
                    <i class="fas fa-truck" style="width:25px"></i> Manajemen Layanan
                </a>
                <a href="company.php" class="<?= $current_page == 'company.php' ? 'active' : '' ?>">
                    <i class="fas fa-building" style="width:25px"></i> Profil Perusahaan
                </a>
                <a href="settings.php" class="<?= $current_page == 'settings.php' ? 'active' : '' ?>">
                    <i class="fas fa-cog" style="width:25px"></i> Pengaturan
                </a>
                <a href="logout.php" style="color: #ef4444; margin-top: 20px;">
                    <i class="fas fa-sign-out-alt" style="width:25px"></i> Logout
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h2>
                    <?= $page_title ?? 'Dashboard' ?>
                </h2>
                <div>
                    Halo, <strong>
                        <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?>
                    </strong>
                </div>
            </div>