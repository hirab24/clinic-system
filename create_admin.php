<?php
require 'config/db.php';

// Change these before running, then delete this file after use.
$username = 'admin';
$plainPassword = 'admin123';

$hash = password_hash($plainPassword, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("SELECT id FROM admin_users WHERE username = ?");
$stmt->execute([$username]);

if ($stmt->fetch()) {
    echo "An admin with username '$username' already exists.";
} else {
    $stmt = $pdo->prepare("INSERT INTO admin_users (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $hash]);
    echo "Admin created. Username: $username | Password: $plainPassword <br>";
    echo "<strong>Delete this file (create_admin.php) now for security.</strong>";
}
?>
