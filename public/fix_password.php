<?php
require_once '../config/database.php';

$username = 'bimotrans';
$password = 'bimotrans2026';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<div style='font-family:sans-serif; text-align:center; padding-top:50px;'>";

try {
    // 1. Cek apakah user ada
    $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $check->execute([$username]);

    if ($check->rowCount() > 0) {
        // 2. Update password
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
        $stmt->execute([$hash, $username]);
        echo "<h1 style='color:green'>Password Berhasil Diupdate! ✅</h1>";
    } else {
        // 3. Insert user baru jika hilang
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $hash]);
        echo "<h1 style='color:green'>User Admin Berhasil Dibuat! ✅</h1>";
    }

    echo "<p>Username: <b>$username</b></p>";
    echo "<p>Password: <b>$password</b></p>";
    echo "<br><br>";
    echo "<a href='../admin/login.php' style='background:#2563eb; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Pergi ke Halaman Login</a>";

} catch (PDOException $e) {
    echo "<h1 style='color:red'>Error ❌</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}

echo "</div>";
?>