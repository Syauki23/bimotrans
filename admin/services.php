<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
check_auth();

$page_title = "Manajemen Layanan";
$action = $_GET['action'] ?? 'list';
$edit_id = $_GET['id'] ?? null;
$service_data = null;

// Handle Form Submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    // Default icon to fa-check if user asks to remove icon selection
    $icon = "fa-check"; 

    if (isset($_POST['update_id'])) {
        // Update
        $stmt = $pdo->prepare("UPDATE services SET title=?, description=?, icon=? WHERE id=?");
        $stmt->execute([$title, $description, $icon, $_POST['update_id']]);
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO services (title, description, icon) VALUES (?, ?, ?)");
        $stmt->execute([$title, $description, $icon]);
    }
    header("Location: services.php");
    exit;
}

// Handle Delete
if (isset($_GET['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM services WHERE id=?");
    $stmt->execute([$_GET['delete_id']]);
    header("Location: services.php");
    exit;
}

// Fetch Data for Edit
if ($action == 'edit' && $edit_id) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id=?");
    $stmt->execute([$edit_id]);
    $service_data = $stmt->fetch();
}

include '../includes/admin_header.php';
?>

<!-- Form Section (Visible only if add/edit) -->
<?php if ($action == 'add' || $action == 'edit'): ?>
    <div class="mb-40" style="background:white; padding:20px; border-radius:8px;">
        <h3>
            <?= $action == 'edit' ? 'Edit Layanan' : 'Tambah Layanan Baru' ?>
        </h3>
        <form method="POST">
            <?php if ($service_data): ?>
                <input type="hidden" name="update_id" value="<?= $service_data['id'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label>Nama Layanan</label>
                <input type="text" name="title" class="form-control" value="<?= $service_data['title'] ?? '' ?>" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control" rows="4"
                    required><?= $service_data['description'] ?? '' ?></textarea>
            </div>
            <!-- Icon input removed as per request -->
            <button type="submit" class="btn">Simpan</button>
            <a href="services.php" class="btn btn-outline" style="border-color:#ccc; color:#666;">Batal</a>
        </form>
    </div>
<?php else: ?>

    <div class="mb-20">
        <a href="services.php?action=add" class="btn"><i class="fas fa-plus"></i> Tambah Layanan</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nama Layanan</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM services");
                while ($row = $stmt->fetch()):
                    ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($row['title']) ?></strong></td>
                        <td>
                            <?= htmlspecialchars($row['description']) ?>
                        </td>
                        <td>
                            <a href="services.php?action=edit&id=<?= $row['id'] ?>" class="btn"
                                style="padding:5px 10px; font-size:12px; background-color:#f59e0b;"><i
                                    class="fas fa-edit"></i></a>
                            <a href="services.php?delete_id=<?= $row['id'] ?>" class="btn"
                                style="padding:5px 10px; font-size:12px; background-color:#ef4444;"
                                onclick="return confirm('Hapus layanan ini?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include '../includes/admin_footer.php'; ?>