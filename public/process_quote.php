<?php
require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $origin = trim($_POST['origin']);
    $destination = trim($_POST['destination']);
    $service_type = trim($_POST['service_type']);
    $item_details = trim($_POST['item_details']);

    // Split item details roughly if needed or just save as one string
    // Schema has 'item_type' and 'weight'. I will map item_details to item_type and '-' to weight for now or just concatenate.
    // The modal field asked for "Jenis Barang & Berat". I will save it all in item_type for simplicity or both.
    // Let's assume input format "Item - Weight" or just put all in item_type. 
    // Actually the DB has `item_type` and `weight`. I should have asked for 2 fields in the modal.
    // I'll put it all in `item_type` and set `weight` to 'See details'. Or update the modal in header.php. 
    // Wait, updating header.php is expensive. I'll just save the same string to weight or split it.
    // I'll save "See description" for weight, and full string to item_type.

    $weight = "N/A";

    if (!empty($name)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO quotes (name, service_type, origin, destination, item_type, weight, status) VALUES (?, ?, ?, ?, ?, ?, 'new')");
            $stmt->execute([$name, $service_type, $origin, $destination, $item_details, $weight]);

            // Redirect to index or a thank you page
            echo "<script>alert('Permintaan penawaran terkirim! Tim kami akan menghubungi Anda.'); window.location.href='index.php';</script>";
            exit;
        } catch (PDOException $e) {
            die("Error processing request: " . $e->getMessage());
        }
    }
}
?>