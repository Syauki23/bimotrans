<?php
require_once '../config/database.php';

// Fetch specific services for homepage preview
try {
    $stmt = $pdo->query("SELECT * FROM services LIMIT 3");
    $services = $stmt->fetchAll();
} catch (PDOException $e) {
    $services = [];
}

include '../includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container hero-content">
        <div>
            <h1>Solusi Pengiriman Barang Antar Kota dan Antar Pulau</h1>
            <p>Kami memastikan barang Anda sampai di tujuan dengan aman dan tepat waktu menggunakan armada terintegrasi.
            </p>
            <div class="hero-buttons">
                <button onclick="openQuoteModal()" class="btn">Minta Penawaran</button>
                <a href="https://wa.me/6281234567890" class="btn btn-outline"><i class="fab fa-whatsapp"></i> Hubungi
                    Kami</a>
            </div>
        </div>
    </div>
</section>

<!-- About Preview -->
<section class="section-padding about-preview">
    <div class="container">
        <div class="about-content">
            <div>
                <img src="assets/images/logo2.png" alt="Logistics Team"
                    style="width:100%; border-radius:10px; box-shadow:0 10px 20px rgba(0,0,0,0.1);">
            </div>
            <div>
                <h4 style="color:var(--accent-color);">TENTANG BIMO TRANS</h4>
                <h2 class="mb-20">Mitra Logistik Terpercaya Sejak 2010</h2>
                <p class="mb-20">Kami adalah perusahaan logistik yang berfokus pada kepuasan pelanggan melalui layanan
                    pengiriman yang efisien dan transparan. Dengan dukungan armada yang lengkap dan tim profesional,
                    kami siap menangani kebutuhan distribusi bisnis Anda.</p>
                <ul class="mb-40" style="display:grid; gap:10px;">
                    <li><i class="fas fa-check-circle" style="color:var(--accent-color)"></i> Pengiriman Tepat Waktu
                    </li>
                    <li><i class="fas fa-check-circle" style="color:var(--accent-color)"></i> Tracking Real-time</li>
                    <li><i class="fas fa-check-circle" style="color:var(--accent-color)"></i> Harga Kompetitif</li>
                </ul>
                <a href="about.php" class="btn">Selengkapnya</a>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="section-padding" style="background-color:var(--bg-light);">
    <div class="container">
        <div class="text-center mb-40">
            <h4 style="color:var(--accent-color);">LAYANAN KAMI</h4>
            <h2>Solusi Logistik Komprehensif</h2>
        </div>

        <div class="services-grid">
            <?php foreach ($services as $service): ?>
                <div class="service-card text-center">
                    <div class="service-icon">
                        <i class="fas <?= htmlspecialchars($service['icon']) ?>"></i>
                    </div>
                    <h3>
                        <?= htmlspecialchars($service['title']) ?>
                    </h3>
                    <p class="mb-20">
                        <?= htmlspecialchars($service['description']) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center" style="margin-top:40px;">
            <a href="services.php" class="btn btn-outline"
                style="border-color:var(--accent-color); color:var(--accent-color);">Lihat Semua Layanan</a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section-padding" style="background-color:var(--primary-color); color:white; text-align:center;">
    <div class="container">
        <h2 class="mb-20" style="color:white;">Siap Mengirim Barang Anda?</h2>
        <p class="mb-40">Dapatkan penawaran harga terbaik untuk kebutuhan pengiriman Anda sekarang juga.</p>
        <button onclick="openQuoteModal()" class="btn">Minta Penawaran Gratis</button>
    </div>
</section>

<?php include '../includes/footer.php'; ?>