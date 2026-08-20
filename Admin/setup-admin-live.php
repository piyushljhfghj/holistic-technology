<?php
// Standalone Admin Setup for MilesWeb
// This file sets up an admin account in your live database
// DELETE THIS FILE after use for security

session_start();

// MilesWeb Database Credentials
$db_host = '45.199.139.15';
$db_user = 'htechllp1_8lI9';
$db_pass = 'rnen38#$#32D';
$db_name = 'htechllp1_Htechllp1_67NH';

$result = null;
$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        $message = ['type' => 'error', 'text' => 'All fields are required.'];
    } else {
        try {
            // Connect to database
            $mysqli = new mysqli($db_host, $db_user, $db_pass);
            if ($mysqli->connect_error) {
                throw new Exception('Database connection failed: ' . $mysqli->connect_error);
            }

            // Select database
            $mysqli->select_db($db_name);
            if ($mysqli->error) {
                throw new Exception('Could not select database: ' . $mysqli->error);
            }

            // Create admins table if it doesn't exist
            $create_table = "CREATE TABLE IF NOT EXISTS admins (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(150) NOT NULL UNIQUE,
                password_hash VARCHAR(255) NOT NULL,
                role VARCHAR(50) NOT NULL DEFAULT 'admin',
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

            if (!$mysqli->query($create_table)) {
                throw new Exception('Could not create admins table: ' . $mysqli->error);
            }

            // Hash password
            $password_hash = password_hash($password, PASSWORD_BCRYPT);

            // Insert or update admin
            $stmt = $mysqli->prepare(
                'INSERT INTO admins (name, email, password_hash, role) VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE name = ?, password_hash = ?, role = ?'
            );

            if (!$stmt) {
                throw new Exception('Prepare failed: ' . $mysqli->error);
            }

            $role = 'admin';
            $stmt->bind_param('sssssss', $name, $email, $password_hash, $role, $name, $password_hash, $role);

            if ($stmt->execute()) {
                $message = ['type' => 'success', 'text' => "Admin account created/updated! Login with email: $email"];
                $result = ['email' => $email, 'password' => $password];
            } else {
                throw new Exception('Execute failed: ' . $stmt->error);
            }

            $stmt->close();
            $mysqli->close();
        } catch (Exception $e) {
            $message = ['type' => 'error', 'text' => 'Error: ' . $e->getMessage()];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Setup - Holistic Technology</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-900 to-slate-800 min-h-screen flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-xl shadow-2xl border border-slate-200 overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-sky-600 to-sky-700 px-8 py-6">
                <h1 class="text-3xl font-black text-white">Admin Setup</h1>
                <p class="text-sky-100 text-sm mt-2">Create or update admin account</p>
            </div>

            <!-- Content -->
            <div class="p-8">
                <?php if ($message): ?>
                    <div class="mb-6 rounded-lg px-4 py-3 text-sm font-medium <?php echo $message['type'] === 'success'
                        ? 'bg-green-50 text-green-700 border border-green-200'
                        : 'bg-red-50 text-red-700 border border-red-200'; ?>">
                        <?php echo htmlspecialchars($message['text'], ENT_QUOTES, 'UTF-8'); ?>
                    </div>

                    <?php if ($result): ?>
                        <div class="mb-6 bg-sky-50 border border-sky-200 rounded-lg p-4">
                            <p class="text-sky-900 font-semibold mb-2">✅ Credentials:</p>
                            <p class="text-sm text-sky-800"><strong>Email:</strong> <?php echo htmlspecialchars($result['email']); ?></p>
                            <p class="text-sm text-sky-800"><strong>Password:</strong> <?php echo htmlspecialchars($result['password']); ?></p>
                            <p class="text-xs text-sky-600 mt-3">Go to <a href="login.php" class="underline font-bold">login.php</a> to sign in</p>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <form method="post" class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Admin Name</label>
                        <input type="text" name="name" required class="w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-100" placeholder="Mikunow Admin">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                        <input type="email" name="email" required class="w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-100" placeholder="admin@example.com">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                        <input type="password" name="password" required class="w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-100" placeholder="••••••••">
                    </div>

                    <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-bold py-3 rounded-lg transition duration-200 mt-6">
                        Create/Update Admin
                    </button>
                </form>

                <div class="mt-6 pt-6 border-t border-slate-200 text-xs text-slate-500 text-center">
                    <p>🔒 <strong>Security:</strong> Delete this file after use!</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
