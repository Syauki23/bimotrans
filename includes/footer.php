<?php
// Fetch company profile for footer if not already fetched
// Assuming db connection is available via require_once '../config/database.php';
// But usually includes are partials. We'll verify DB connection in the main pages.
?>
<!-- Floating WhatsApp -->
<a href="https://wa.me/6281234567890" class="floating-wa" target="_blank" title="Hubungi Kami">
    <i class="fab fa-whatsapp"></i>
</a>

<footer>
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h3>Bimo Trans</h3>
                <p>Mitra logistik terpercaya untuk kebutuhan pengiriman bisnis Anda. Aman, Cepat, dan Terjangkau.</p>
            </div>
            <div class="footer-col">
                <h3>Layanan</h3>
                <ul>
                    <li><a href="services.php">Pengiriman Darat</a></li>
                    <li><a href="services.php">Pengiriman Laut</a></li>
                    <li><a href="services.php">Pengiriman Udara</a></li>
                    <li><a href="services.php">Warehousing</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Kontak</h3>
                <p><i class="fas fa-map-marker-alt"></i> Jl. Logistik Raya No. 123, Jakarta</p>
                <p><i class="fas fa-phone"></i> +62 812 3456 7890</p>
                <p><i class="fas fa-envelope"></i> info@bimotrans.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy;
                <?= date('Y') ?> Bimo Trans. All Rights Reserved.
            </p>
        </div>
    </div>
</footer>
</body>

</html>