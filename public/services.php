<?php
require_once '../config/database.php';

try {
    $stmt = $pdo->query("SELECT * FROM services");
    $services = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "Error fetching services";
}

include '../includes/header.php';
?>

<section class="section-padding"
    style="background-color: var(--primary-color); color: white; padding-top: 120px; padding-bottom: 60px;">
    <div class="container text-center">
        <h1 style="color: white;">Layanan Kami</h1>
        <p>Solusi lengkap untuk kebutuhan distribusi logistik Anda</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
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
                    <!-- Optional: Add detail button -->
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>