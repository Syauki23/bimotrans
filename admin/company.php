<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
check_auth();

$page_title = "Profil Perusahaan";

// Handle Submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['company_name'];
    $about = $_POST['about_text'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $whatsapp = $_POST['whatsapp'];
    $maps = $_POST['maps_link'];

    // Check if row exists
    $check = $pdo->query("SELECT count(*) FROM company_profile WHERE id=1")->fetchColumn();

    if ($check > 0) {
        $stmt = $pdo->prepare("UPDATE company_profile SET company_name=?, about_text=?, address=?, email=?, whatsapp=?, maps_link=? WHERE id=1");
        $stmt->execute([$name, $about, $address, $email, $whatsapp, $maps]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO company_profile (id, company_name, about_text, address, email, whatsapp, maps_link) VALUES (1, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $about, $address, $email, $whatsapp, $maps]);
    }

    $msg = "Profil berhasil diperbarui.";
}

// Fetch Data
$stmt = $pdo->query("SELECT * FROM company_profile WHERE id=1");
$profile = $stmt->fetch();
if (!$profile) {
    // Fallback if seed failed (should typically not happen if sql imported)
    $profile = ['company_name' => '', 'about_text' => '', 'address' => '', 'email' => '', 'whatsapp' => '', 'maps_link' => ''];
}

include '../includes/admin_header.php';
?>

<div style="background:white; padding:30px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.05);">
    <?php if (isset($msg)): ?>
        <div style="background:#dcfce7; color:#166534; padding:10px; margin-bottom:20px; border-radius:5px;">
            <?= $msg ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Nama Perusahaan</label>
            <input type="text" name="company_name" class="form-control"
                value="<?= htmlspecialchars($profile['company_name']) ?>" required>
        </div>

        <div class="form-group">
            <label>Deskripsi Singkat (Tentang Kami)</label>
            <textarea name="about_text" class="form-control" rows="5"
                required><?= htmlspecialchars($profile['about_text']) ?></textarea>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="address" class="form-control" rows="3"
                required><?= htmlspecialchars($profile['address']) ?></textarea>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($profile['email']) ?>"
                    required>
            </div>
            <div class="form-group">
                <label>WhatsApp (Format: 628...)</label>
                <input type="text" name="whatsapp" class="form-control"
                    value="<?= htmlspecialchars($profile['whatsapp']) ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label>Link Google Maps Embed (src="...")</label>
            <input type="text" name="maps_link" class="form-control"
                value="<?= htmlspecialchars($profile['maps_link']) ?>">
            <small>Copy URL inside src attribute from Google Maps Embed code.</small>
        </div>

        <button type="submit" class="btn">Simpan Perubahan</button>
    </form>
</div>

<?php include '../includes/admin_footer.php'; ?>