<?php
require_once __DIR__ . '/../Backend/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Setup - Holistic Technology</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-slate-100 min-h-screen flex items-center justify-center px-4">
        <main class="w-full max-w-md bg-white rounded-lg shadow-xl border border-slate-200 p-8">
            <div class="mb-8">
                <p class="text-sm font-bold text-sky-700 uppercase tracking-widest">Holistic Technology</p>
                <h1 class="text-3xl font-black text-slate-900 mt-2">Admin Setup</h1>
                <p class="text-sm text-slate-500 mt-2">Create or reset an admin account</p>
            </div>

            <form method="post" class="space-y-5">
                <label class="block">
                    <span class="text-sm font-semibold text-slate-700">Admin Name</span>
                    <input name="name" type="text" required class="mt-2 w-full rounded-md border border-slate-300 px-4 py-3 focus:border-sky-600 focus:outline-none">
                </label>

                <label class="block">
                    <span class="text-sm font-semibold text-slate-700">Email</span>
                    <input name="email" type="email" required class="mt-2 w-full rounded-md border border-slate-300 px-4 py-3 focus:border-sky-600 focus:outline-none">
                </label>

                <label class="block">
                    <span class="text-sm font-semibold text-slate-700">Password</span>
                    <input name="password" type="password" required class="mt-2 w-full rounded-md border border-slate-300 px-4 py-3 focus:border-sky-600 focus:outline-none">
                </label>

                <button class="w-full bg-sky-700 text-white font-bold rounded-md px-4 py-3 hover:bg-sky-800 transition">
                    Create/Update Admin
                </button>
            </form>
        </main>
    </body>
    </html>
    <?php
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

if ($name === '' || $email === '' || $password === '') {
    die('All fields are required.');
}

$password_hash = password_hash($password, PASSWORD_BCRYPT);

try {
    $db = ht_db_connection();
    $stmt = $db->prepare('INSERT INTO admins (name, email, password_hash, role) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE name = ?, password_hash = ?, role = ?');

    if (!$stmt) {
        die('Error preparing statement.');
    }

    $role = 'admin';
    $stmt->bind_param('sssssss', $name, $email, $password_hash, $role, $name, $password_hash, $role);
    $stmt->execute();
    $stmt->close();
    $db->close();

    echo '<div style="background: #d1fae5; border: 1px solid #6ee7b7; color: #047857; padding: 16px; border-radius: 6px; font-family: sans-serif; text-align: center;">';
    echo '<strong>Success!</strong> Admin account created/updated.<br>';
    echo 'Email: ' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '<br>';
    echo '<a href="login.php" style="color: #047857; text-decoration: underline;">Go to login</a>';
    echo '</div>';
} catch (Throwable $e) {
    echo '<div style="background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 16px; border-radius: 6px; font-family: sans-serif; text-align: center;">';
    echo '<strong>Error:</strong> ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    echo '</div>';
}
?>
