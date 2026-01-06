<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
check_auth();

$page_title = "Pengaturan Akun";
$msg = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current_pass = $_POST['current_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    // Check current password
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $user = $stmt->fetch();

    if ($current_pass === $user['password']) {
        if ($new_pass === $confirm_pass) {
            $new_hash = $new_pass; // No hash
            $update = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            if ($update->execute([$new_hash, $_SESSION['admin_id']])) {
                $msg = "Password berhasil diubah.";
            } else {
                $error = "Gagal mengupdate password.";
            }
        } else {
            $error = "Konfirmasi password baru tidak cocok.";
        }
    } else {
        $error = "Password saat ini salah.";
    }
}

include '../includes/admin_header.php';
?>

<div
    style="background:white; padding:30px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.05); max-width:600px;">
    <h3>Ganti Password</h3>

    <?php if ($msg): ?>
        <div style="background:#dcfce7; color:#166534; padding:10px; margin-bottom:20px; border-radius:5px;">
            <?= $msg ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div style="background:#fee2e2; color:#b91c1c; padding:10px; margin-bottom:20px; border-radius:5px;">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Password Saat Ini</label>
            <input type="password" name="current_password" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Password Baru</label>
            <input type="password" name="new_password" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Konfirmasi Password Baru</label>
            <input type="password" name="confirm_password" class="form-control" required>
        </div>
        <button type="submit" class="btn">Update Password</button>
    </form>
</div>

<?php include '../includes/admin_footer.php'; ?>