<?php
require_once __DIR__ . '/../Backend/db.php';

echo '<pre style="background: #f5f5f5; padding: 20px; border-radius: 6px; font-family: monospace;">';
echo "Testing Database Connection...\n\n";

try {
    $db = ht_db_connection();
    echo "✅ Database connection successful!\n";
    echo "Database: " . (getenv('HT_DB_NAME') ?: 'holistic_technology') . "\n\n";

    // Check admins table
    $result = $db->query("SELECT id, name, email, role FROM admins");
    if ($result) {
        echo "✅ Admins table found!\n";
        echo "Current admins:\n";
        while ($admin = $result->fetch_assoc()) {
            echo "  - " . $admin['name'] . " (" . $admin['email'] . ") - " . $admin['role'] . "\n";
        }
    } else {
        echo "❌ Error reading admins table: " . $db->error . "\n";
    }

    $db->close();
} catch (Exception $e) {
    echo "❌ Database Error: " . $e->getMessage() . "\n";
}

echo '</pre>';
?>
