<?php
require_once '../config/database.php';

$username = 'bimotrans';
$password = 'bimotrans2026';

echo "<div style='font-family:sans-serif; text-align:center; padding-top:50px;'>";

try {
    // 1. Cek apakah user ada
    $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $check->execute([$username]);

    if ($check->rowCount() > 0) {
        // 2. Update password ke PLAIN TEXT
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
        $stmt->execute([$password, $username]);
        echo "<h1 style='color:green'>Password Reset ke Plain Text Sukses! ✅</h1>";
    } else {
        // 3. Insert user baru PLAIN TEXT
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $password]);
        echo "<h1 style='color:green'>User Admin (Plain Text) Dibuat! ✅</h1>";
    }

    echo "<p>Username: <b>$username</b></p>";
    echo "<p>Password: <b>$password</b></p>";
    echo "<p style='color:red; font-size:12px;'>PERINGATAN: Sistem tidak menggunakan enkripsi password (tidak aman).</p>";
    echo "<br><br>";
    echo "<a href='../admin/login.php' style='background:#2563eb; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Login Sekarang</a>";

} catch (PDOException $e) {
    echo "<h1 style='color:red'>Error ❌</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}

echo "</div>";
?>