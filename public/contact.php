<?php
require_once '../config/database.php';
include '../includes/header.php';

$success_msg = "";
if (isset($_GET['status']) && $_GET['status'] == 'success') {
    $success_msg = "Pesan Anda telah terkirim! Kami akan segera menghubungi Anda.";
}
?>

<section class="section-padding"
    style="background-color: var(--primary-color); color: white; padding-top: 120px; padding-bottom: 60px;">
    <div class="container text-center">
        <h1 style="color: white;">Hubungi Kami</h1>
        <p>Kami siap membantu kebutuhan logistik Anda</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">

        <?php if ($success_msg): ?>
            <div
                style="background-color:#dcfce7; color:#166534; padding:15px; border-radius:5px; margin-bottom:30px; text-align:center;">
                <?= $success_msg ?>
            </div>
        <?php endif; ?>

        <div class="contact-wrapper">
            <!-- Contact Info -->
            <div>
                <h2 class="mb-20">Informasi Kontak</h2>
                <div class="mb-40">
                    <p class="mb-20"><i class="fas fa-map-marker-alt"
                            style="color:var(--accent-color); width:20px;"></i> Jl. Logistik Raya No. 123, Jakarta
                        Utara, DKI Jakarta</p>
                    <p class="mb-20"><i class="fas fa-phone" style="color:var(--accent-color); width:20px;"></i> +62 812
                        3456 7890</p>
                    <p class="mb-20"><i class="fas fa-envelope" style="color:var(--accent-color); width:20px;"></i>
                        info@bimotrans.com</p>
                    <p class="mb-20"><i class="fab fa-whatsapp" style="color:var(--accent-color); width:20px;"></i>
                        0812-3456-7890</p>
                </div>

                <!-- Google Maps Embed -->
                <div style="width: 100%; height: 300px; background-color: #eee; border-radius: 10px; overflow: hidden;">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126935.25363415053!2d106.77661271676635!3d-6.175392359999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta%2C%20Special%20Capital%20Region%20of%20Jakarta!5e0!3m2!1sen!2sid!4v1620000000000!5m2!1sen!2sid"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>

            <!-- Contact Form -->
            <div
                style="background: white; padding: 40px; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
                <h2 class="mb-20">Kirim Pesan</h2>
                <form action="process_contact.php" method="POST">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Nomor WhatsApp</label>
                        <input type="text" name="whatsapp" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Pesan</label>
                        <textarea name="message" class="form-control" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn" style="width: 100%;">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>