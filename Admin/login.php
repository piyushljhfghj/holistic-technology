<?php
require_once __DIR__ . '/auth.php';

if (ht_admin_is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (ht_admin_login($_POST['email'] ?? '', $_POST['password'] ?? '')) {
        header('Location: index.php');
        exit;
    }

    $error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Holistic Technology</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center px-4">
    <main class="w-full max-w-md bg-white rounded-lg shadow-xl border border-slate-200 p-8">
        <div class="mb-8">
            <p class="text-sm font-bold text-sky-700 uppercase tracking-widest">Holistic Technology</p>
            <h1 class="text-3xl font-black text-slate-900 mt-2">Admin Login</h1>
            <p class="text-sm text-slate-500 mt-2">Sign in with your admin email and password.</p>
        </div>

        <?php if ($error): ?>
            <div class="mb-5 rounded-md bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form method="post" class="space-y-5">
            <label class="block">
                <span class="text-sm font-semibold text-slate-700">Email</span>
                <input name="email" type="email" required class="mt-2 w-full rounded-md border border-slate-300 px-4 py-3 focus:border-sky-600 focus:outline-none">
            </label>

            <label class="block">
                <span class="text-sm font-semibold text-slate-700">Password</span>
                <input name="password" type="password" required class="mt-2 w-full rounded-md border border-slate-300 px-4 py-3 focus:border-sky-600 focus:outline-none">
            </label>

            <button class="w-full bg-sky-700 text-white font-bold rounded-md px-4 py-3 hover:bg-sky-800 transition">
                Sign In
            </button>
        </form>
    </main>
</body>
</html>
