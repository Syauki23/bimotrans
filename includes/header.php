<?php
// Determine active page for nav styling
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bimo Trans - Solusi Pengiriman Logistik Terpercaya</title>
    <meta name="description" content="Jasa logistik pengiriman barang antar kota dan pulau. Cepat, Aman, Terpercaya.">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Favicon (Optional placeholder) -->
    <link rel="icon" href="assets/images/favicon.ico">
</head>

<body>

    <!-- Header -->
    <header>
        <div class="container">
            <nav>
                <div class="logo">
                    <i class="fas fa-truck-fast"></i>
                    Bimo<span>Trans</span>
                </div>

                <div class="menu-toggle" id="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>

                <ul class="nav-links">
                    <li><a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">Home</a></li>
                    <li><a href="about.php" class="<?= $current_page == 'about.php' ? 'active' : '' ?>">Tentang Kami</a>
                    </li>
                    <li><a href="services.php"
                            class="<?= $current_page == 'services.php' ? 'active' : '' ?>">Layanan</a></li>
                    <li><a href="contact.php" class="<?= $current_page == 'contact.php' ? 'active' : '' ?>">Kontak</a>
                    </li>
                    <li><a href="javascript:void(0)" onclick="openQuoteModal()" class="btn">Minta Penawaran</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Quote Modal -->
    <div id="quoteModal"
        style="display:none; position:fixed; z-index:2000; left:0; top:0; width:100%; height:100%; overflow:auto; background-color:rgba(0,0,0,0.5);">
        <div
            style="background-color:#fefefe; margin:10% auto; padding:20px; border:1px solid #888; width:90%; max-width:600px; border-radius:10px; position:relative;">
            <span onclick="document.getElementById('quoteModal').style.display='none'"
                style="color:#aaa; float:right; font-size:28px; font-weight:bold; cursor:pointer;">&times;</span>
            <h2 class="mb-20">Permintaan Penawaran</h2>
            <form action="process_quote.php" method="POST">
                <div class="form-group">
                    <label>Nama Lengkap / Perusahaan</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group" style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
                    <div>
                        <label>Asal</label>
                        <input type="text" name="origin" class="form-control" required>
                    </div>
                    <div>
                        <label>Tujuan</label>
                        <input type="text" name="destination" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Jenis Layanan</label>
                    <select name="service_type" class="form-control" required>
                        <option value="Darat">Pengiriman Darat</option>
                        <option value="Laut">Pengiriman Laut</option>
                        <option value="Udara">Pengiriman Udara</option>
                        <option value="Warehousing">Warehousing</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jenis Barang & Berat (kg)</label>
                    <input type="text" name="item_details" class="form-control" placeholder="Contoh: Elektronik, 50kg"
                        required>
                </div>
                <button type="submit" class="btn" style="width:100%">Kirim Permintaan</button>
            </form>
        </div>
    </div>

    <script>
        function openQuoteModal() {
            document.getElementById('quoteModal').style.display = 'block';
        }

        // Close modal when clicking outside
        window.onclick = function (event) {
            if (event.target == document.getElementById('quoteModal')) {
                document.getElementById('quoteModal').style.display = 'none';
            }
        }

        // Mobile Menu
        document.getElementById('mobile-menu').addEventListener('click', function () {
            document.querySelector('.nav-links').classList.toggle('active');
        });
    </script>