<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
check_auth();

$page_title = "Dashboard";

// Stats
$stats = [];

// Unread Messages
$stmt = $pdo->query("SELECT COUNT(*) FROM messages WHERE status = 'new'");
$stats['unread_messages'] = $stmt->fetchColumn();

// New Quotes
$stmt = $pdo->query("SELECT COUNT(*) FROM quotes WHERE status = 'new'");
$stats['new_quotes'] = $stmt->fetchColumn();

// Total Services
$stmt = $pdo->query("SELECT COUNT(*) FROM services");
$stats['total_services'] = $stmt->fetchColumn();

// Total Quotes
$stmt = $pdo->query("SELECT COUNT(*) FROM quotes");
$stats['total_quotes'] = $stmt->fetchColumn();

include '../includes/admin_header.php';
?>

<div class="stat-grid">
    <div class="stat-card">
        <h3>Pesan Baru</h3>
        <div class="stat-number" style="color:var(--accent-color)">
            <?= $stats['unread_messages'] ?>
        </div>
        <p>Belum dibaca</p>
    </div>
    <div class="stat-card">
        <h3>Permintaan Penawaran</h3>
        <div class="stat-number" style="color: #10b981;">
            <?= $stats['new_quotes'] ?>
        </div>
        <p>Perlu diproses</p>
    </div>
    <div class="stat-card">
        <h3>Total Layanan</h3>
        <div class="stat-number" style="color: #6366f1;">
            <?= $stats['total_services'] ?>
        </div>
        <p>Layanan aktif</p>
    </div>
    <div class="stat-card">
        <h3>Total Request</h3>
        <div class="stat-number" style="color: #f59e0b;">
            <?= $stats['total_quotes'] ?>
        </div>
        <p>Semua waktu</p>
    </div>
</div>

<div class="table-container">
    <h3 class="mb-20">Pesan Masuk Terbaru</h3>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>Subjek/Pesan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5");
            while ($row = $stmt->fetch()):
                ?>
                <tr>
                    <td>
                        <?= date('d M Y', strtotime($row['created_at'])) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($row['name']) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars(substr($row['message'], 0, 50)) ?>...
                    </td>
                    <td>
                        <?php if ($row['status'] == 'new'): ?>
                            <span class="badge badge-new">Baru</span>
                        <?php else: ?>
                            <span class="badge badge-success">Dibaca</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="messages.php" class="btn btn-sm" style="padding:5px 10px; font-size:0.8rem;">Lihat</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/admin_footer.php'; ?>