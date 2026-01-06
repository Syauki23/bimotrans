<?php
require_once 'config/database.php';

$username = 'bimotrans';
$password = 'bimotrans2026';
$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    // Check if user exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user) {
        // Update password
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
        $stmt->execute([$hash, $username]);
        echo "Password updated successfully for user '$username'.\n";
        echo "New Hash: $hash\n";
    } else {
        // Create user if not exists
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $hash]);
        echo "User '$username' created successfully.\n";
    }

    // Verify immediately
    if (password_verify($password, $hash)) {
        echo "Verification check: PASS\n";
    } else {
        echo "Verification check: FAIL\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>