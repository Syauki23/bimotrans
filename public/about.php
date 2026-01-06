<?php
require_once '../config/database.php';
$companyParams = []; // Fetch dynamic later if needed, hardcoded for consistency first or fetch from DB
try {
    $stmt = $pdo->query("SELECT * FROM company_profile LIMIT 1");
    $profile = $stmt->fetch();
} catch (PDOException $e) {
    $profile = ['about_text' => 'Default about text'];
}

include '../includes/header.php';
?>

<section class="section-padding"
    style="background-color: var(--primary-color); color: white; padding-top: 120px; padding-bottom: 60px;">
    <div class="container text-center">
        <h1 style="color: white;">Tentang Kami</h1>
        <p>Mengenal lebih dekat Bimo Trans</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="about-content">
            <div>
                <h2 class="mb-20">Visi & Misi</h2>
                <p class="mb-40">
                    <?= htmlspecialchars($profile['about_text'] ?? 'Bimo Trans adalah...') ?>
                </p>

                <h3 class="mb-10">Visi</h3>
                <p class="mb-20">Menjadi perusahaan logistik terdepan yang terintegrasi dan memberikan nilai tambah bagi
                    pelanggan.</p>

                <h3 class="mb-10">Misi</h3>
                <ul style="list-style: disc; margin-left: 20px;">
                    <li>Memberikan layanan prima dengan harga kompetitif.</li>
                    <li>Mengembangkan SDM yang profesional.</li>
                    <li>Menggunakan teknologi terkini untuk efisiensi operasional.</li>
                </ul>
            </div>
            <div>
                <img src="https://images.unsplash.com/photo-1566576912906-600aceebca9b?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80"
                    alt="Office" style="width:100%; border-radius:10px;">
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>