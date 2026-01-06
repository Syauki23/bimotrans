<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
check_auth();

$page_title = "Permintaan Penawaran";

// Handle Actions
if (isset($_POST['action'])) {
    if ($_POST['action'] == 'update_status' && isset($_POST['id']) && isset($_POST['status'])) {
        $stmt = $pdo->prepare("UPDATE quotes SET status = ? WHERE id = ?");
        $stmt->execute([$_POST['status'], $_POST['id']]);
    }
    if ($_POST['action'] == 'delete' && isset($_POST['id'])) {
        $stmt = $pdo->prepare("DELETE FROM quotes WHERE id = ?");
        $stmt->execute([$_POST['id']]);
    }
}

// Fetch Quotes
$stmt = $pdo->query("SELECT * FROM quotes ORDER BY created_at DESC");
$quotes = $stmt->fetchAll();

include '../includes/admin_header.php';
?>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pengirim</th>
                <th>Rute</th>
                <th>Detail Barang</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($quotes as $q): ?>
                <tr>
                    <td>
                        <?= date('d M Y', strtotime($q['created_at'])) ?>
                    </td>
                    <td>
                        <strong>
                            <?= htmlspecialchars($q['name']) ?>
                        </strong>
                    </td>
                    <td>
                        <small>Asal:</small>
                        <?= htmlspecialchars($q['origin']) ?><br>
                        <small>Tujuan:</small>
                        <?= htmlspecialchars($q['destination']) ?><br>
                        <span class="badge" style="background:#eee;">
                            <?= htmlspecialchars($q['service_type']) ?>
                        </span>
                    </td>
                    <td>
                        <?= htmlspecialchars($q['item_type']) ?><br>
                        <small>
                            <?= htmlspecialchars($q['item_type'] == $q['weight'] ? '' : $q['weight']) // Handle if I merged them or not ?>
                        </small>
                    </td>
                    <td>
                        <?php
                        $badgeClass = 'badge-new';
                        if ($q['status'] == 'processing')
                            $badgeClass = 'badge-warning';
                        if ($q['status'] == 'completed')
                            $badgeClass = 'badge-success';
                        ?>
                        <span class="badge <?= $badgeClass ?>">
                            <?= ucfirst($q['status']) ?>
                        </span>
                    </td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="id" value="<?= $q['id'] ?>">
                            <select name="status" onchange="this.form.submit()"
                                style="padding:5px; border-radius:4px; border:1px solid #ccc;">
                                <option value="new" <?= $q['status'] == 'new' ? 'selected' : '' ?>>Baru</option>
                                <option value="processing" <?= $q['status'] == 'processing' ? 'selected' : '' ?>>Proses
                                </option>
                                <option value="completed" <?= $q['status'] == 'completed' ? 'selected' : '' ?>>Selesai</option>
                            </select>
                        </form>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus data ini?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $q['id'] ?>">
                            <button type="submit" class="btn"
                                style="background-color:#ef4444; padding:5px 10px; font-size:12px;"><i
                                    class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/admin_footer.php'; ?>