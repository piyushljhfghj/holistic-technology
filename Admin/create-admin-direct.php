<?php
require_once __DIR__ . '/../Backend/db.php';

$email = 'mikunow0000@gmail.com';
$password = 'Mikunow2026Secure';
$name = 'Mikunow Admin';

$password_hash = password_hash($password, PASSWORD_BCRYPT);

try {
    $db = ht_db_connection();

    $stmt = $db->prepare('INSERT INTO admins (name, email, password_hash, role) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE password_hash = ?, name = ?');

    if (!$stmt) {
        die('Error: ' . $db->error);
    }

    $role = 'admin';
    $stmt->bind_param('ssssss', $name, $email, $password_hash, $role, $password_hash, $name);

    if ($stmt->execute()) {
        echo '<div style="background: #d1fae5; border: 1px solid #6ee7b7; color: #047857; padding: 20px; border-radius: 6px; font-family: Arial, sans-serif; text-align: center; margin: 50px; max-width: 500px; margin-left: auto; margin-right: auto;">';
        echo '<h2>✅ Success!</h2>';
        echo '<p>Admin account created/updated successfully!</p>';
        echo '<p><strong>Email:</strong> ' . htmlspecialchars($email) . '</p>';
        echo '<p><strong>Password:</strong> ' . htmlspecialchars($password) . '</p>';
        echo '<p><a href="login.php" style="display: inline-block; background: #047857; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; margin-top: 10px;">Go to Login</a></p>';
        echo '</div>';
    } else {
        echo '<div style="background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 20px; border-radius: 6px; font-family: Arial, sans-serif; text-align: center; margin: 50px;">';
        echo '<h2>❌ Error</h2>';
        echo '<p>' . htmlspecialchars($stmt->error) . '</p>';
        echo '</div>';
    }

    $stmt->close();
    $db->close();
} catch (Exception $e) {
    echo '<div style="background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 20px; border-radius: 6px; font-family: Arial, sans-serif; text-align: center; margin: 50px;">';
    echo '<h2>❌ Database Error</h2>';
    echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
    echo '</div>';
}
?>
