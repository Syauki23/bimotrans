<?php
require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $whatsapp = trim($_POST['whatsapp']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($whatsapp) && !empty($message)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO messages (name, email, whatsapp, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $whatsapp, $message]);
            header("Location: contact.php?status=success");
            exit;
        } catch (PDOException $e) {
            die("Error processing request.");
        }
    } else {
        header("Location: contact.php?error=empty_fields");
        exit;
    }
}
?>