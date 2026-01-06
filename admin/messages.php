<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
check_auth();

$page_title = "Pesan Kontak";

// Handle Actions
if (isset($_POST['action'])) {
    if ($_POST['action'] == 'delete' && isset($_POST['id'])) {
        $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
        $stmt->execute([$_POST['id']]);
    }
    if ($_POST['action'] == 'mark_read' && isset($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE messages SET status = 'read' WHERE id = ?");
        $stmt->execute([$_POST['id']]);
    }
}

// Fetch Messages
$stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll();

include '../includes/admin_header.php';
?>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th width="15%">Tanggal</th>
                <th width="20%">Nama / Email</th>
                <th width="15%">WhatsApp</th>
                <th width="35%">Pesan</th>
                <th width="15%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($messages as $msg): ?>
                <tr style="<?= $msg['status'] == 'new' ? 'background-color:#f0f9ff;' : '' ?>">
                    <td>
                        <?= date('d M Y H:i', strtotime($msg['created_at'])) ?>
                    </td>
                    <td>
                        <strong>
                            <?= htmlspecialchars($msg['name']) ?>
                        </strong><br>
                        <small>
                            <?= htmlspecialchars($msg['email']) ?>
                        </small>
                    </td>
                    <td>
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $msg['whatsapp']) ?>" target="_blank"
                            style="color:green;">
                            <i class="fab fa-whatsapp"></i>
                            <?= htmlspecialchars($msg['whatsapp']) ?>
                        </a>
                    </td>
                    <td>
                        <?= nl2br(htmlspecialchars($msg['message'])) ?>
                    </td>
                    <td>
                        <?php if ($msg['status'] == 'new'): ?>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="action" value="mark_read">
                                <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                                <button type="submit" class="btn"
                                    style="padding:5px 10px; background-color:#10b981; font-size:12px;"
                                    title="Tandai Sudah Dibaca"><i class="fas fa-check"></i></button>
                            </form>
                        <?php endif; ?>

                        <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus pesan ini?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                            <button type="submit" class="btn"
                                style="padding:5px 10px; background-color:#ef4444; font-size:12px;" title="Hapus"><i
                                    class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/admin_footer.php'; ?>