<?php
// Quick test to verify database connection and login

$db_host = '45.199.139.15';
$db_user = 'htechllp1_8II9';
$db_pass = 'rnen38#$#32D';
$db_name = 'htechllp1_Htechllp1_67NH';

echo "<h2>Testing Admin Login</h2>";

// Test 1: Database connection
echo "<p><strong>Test 1: Database Connection</strong></p>";
$db = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($db->connect_error) {
    echo "❌ Connection failed: " . $db->connect_error;
    exit;
} else {
    echo "✅ Database connected successfully!";
}

// Test 2: Check if account exists
echo "<p><strong>Test 2: Check Account</strong></p>";
$email = 'anuragrai0920@gmail.com';
$stmt = $db->prepare('SELECT id, name, email, password_hash FROM admins WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();
$stmt->close();

if (!$admin) {
    echo "❌ Account not found for: $email";
} else {
    echo "✅ Account found!<br>";
    echo "Name: " . htmlspecialchars($admin['name']) . "<br>";
    echo "Email: " . htmlspecialchars($admin['email']) . "<br>";
    echo "Hash: " . htmlspecialchars(substr($admin['password_hash'], 0, 30)) . "...<br>";
}

// Test 3: Test password verification
echo "<p><strong>Test 3: Password Verification</strong></p>";
if ($admin) {
    $test_password = 'test123';
    if (password_verify($test_password, $admin['password_hash'])) {
        echo "✅ Password 'test123' verifies correctly!";
    } else {
        echo "❌ Password 'test123' does NOT verify";
    }
}

$db->close();
?>
