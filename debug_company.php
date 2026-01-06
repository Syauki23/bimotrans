<?php
require_once 'config/database.php';

try {
    echo "<h1>Debug Company Profile</h1>";

    // Check count
    $stmt = $pdo->query("SELECT COUNT(*) FROM company_profile");
    echo "Total Rows: " . $stmt->fetchColumn() . "<br>";

    // Check all rows
    $stmt = $pdo->query("SELECT * FROM company_profile");
    $rows = $stmt->fetchAll();

    echo "<pre>";
    print_r($rows);
    echo "</pre>";

    // Attempt Insert if empty
    if (count($rows) == 0) {
        echo "Row is empty. Attempting to insert...<br>";
        $sql = "INSERT INTO company_profile (id, company_name, about_text, address, email, whatsapp, maps_link) VALUES 
        (1, 'Bimo Trans', 'Deskripsi Default', 'Alamat Default', 'email@test.com', '628123', 'http://maps')";
        $pdo->exec($sql);
        echo "Inserted default row with ID 1.<br>";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>