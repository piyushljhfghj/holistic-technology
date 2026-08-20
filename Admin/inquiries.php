<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../Backend/db.php';

ht_admin_require_login();

$inquiries = [];
$error = '';
$message = '';
$search = trim($_GET['search'] ?? '');

if (($_GET['deleted'] ?? '') === '1') {
    $message = 'Inquiry deleted successfully.';
} elseif (($_GET['updated'] ?? '') === '1') {
    $message = 'Inquiry status updated successfully.';
} elseif (($_GET['error'] ?? '') === 'not_found') {
    $error = 'Inquiry not found or already deleted.';
} elseif (($_GET['error'] ?? '') === 'delete_failed') {
    $error = 'Could not delete inquiry. Please try again.';
} elseif (($_GET['error'] ?? '') === 'status_failed') {
    $error = 'Could not update inquiry status. Please try again.';
}

try {
    $db = ht_db_connection();

    if ($search !== '') {
        $like = '%' . $search . '%';
        $stmt = $db->prepare('SELECT id, name, email, phone, subject, message, status, created_at FROM inquiries WHERE name LIKE ? OR email LIKE ? OR subject LIKE ? ORDER BY created_at DESC');

        if (!$stmt) {
            throw new RuntimeException('Could not prepare inquiry search.');
        }

        $stmt->bind_param('sss', $like, $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $result = $db->query('SELECT id, name, email, phone, subject, message, status, created_at FROM inquiries ORDER BY created_at DESC');
        $stmt = null;
    }

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $inquiries[] = $row;
        }
        $result->free();
    }

    if ($stmt) {
        $stmt->close();
    }

    $db->close();
} catch (Throwable $exception) {
    $error = 'Could not load inquiries. Please check MySQL connection.';
}

function ht_admin_e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inquiries - Holistic Technology</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-900">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-5 py-4 flex flex-wrap gap-4 items-center justify-between">
            <div>
                <p class="text-xs font-bold text-sky-700 uppercase tracking-widest">Admin Panel</p>
                <h1 class="text-2xl font-black">Contact Inquiries</h1>
            </div>
            <div class="flex gap-3">
                <a href="index.php" class="px-4 py-2 rounded-md bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200">Content</a>
                <a href="../index.php" class="px-4 py-2 rounded-md bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200">View Site</a>
                <a href="logout.php" class="px-4 py-2 rounded-md bg-red-600 text-white font-semibold hover:bg-red-700">Logout</a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-5 py-8">
        <?php if ($error): ?>
            <div class="mb-5 rounded-md bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
                <?php echo ht_admin_e($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($message): ?>
            <div class="mb-5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 text-sm">
                <?php echo ht_admin_e($message); ?>
            </div>
        <?php endif; ?>

        <section class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100">
                <form method="get" class="flex flex-col sm:flex-row gap-3">
                    <input
                        type="search"
                        name="search"
                        value="<?php echo ht_admin_e($search); ?>"
                        placeholder="Search by name, email, or subject"
                        class="w-full rounded-md border border-slate-300 px-4 py-3 text-sm focus:border-sky-600 focus:outline-none"
                    >
                    <div class="flex gap-3">
                        <button class="px-5 py-3 rounded-md bg-sky-700 text-white font-semibold hover:bg-sky-800 transition">Search</button>
                        <?php if ($search !== ''): ?>
                            <a href="inquiries.php" class="px-5 py-3 rounded-md bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200 transition">Clear</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-left">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Contact</th>
                            <th class="px-4 py-3">Subject</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Message</th>
                            <th class="px-4 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if (empty($inquiries)): ?>
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-slate-500">No inquiries found.</td>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($inquiries as $inquiry): ?>
                            <?php
                                $status = $inquiry['status'] ?: 'New';
                                $statusClass = 'bg-sky-50 text-sky-700 border-sky-100';
                                if ($status === 'Contacted') {
                                    $statusClass = 'bg-amber-50 text-amber-700 border-amber-100';
                                } elseif ($status === 'Closed') {
                                    $statusClass = 'bg-emerald-50 text-emerald-700 border-emerald-100';
                                }
                            ?>
                            <tr class="align-top">
                                <td class="px-4 py-3 whitespace-nowrap text-slate-500"><?php echo ht_admin_e($inquiry['created_at']); ?></td>
                                <td class="px-4 py-3 font-semibold"><?php echo ht_admin_e($inquiry['name']); ?></td>
                                <td class="px-4 py-3">
                                    <a class="text-sky-700 hover:underline" href="mailto:<?php echo ht_admin_e($inquiry['email']); ?>"><?php echo ht_admin_e($inquiry['email']); ?></a><br>
                                    <span class="text-slate-500"><?php echo ht_admin_e($inquiry['phone']); ?></span>
                                </td>
                                <td class="px-4 py-3 font-semibold"><?php echo ht_admin_e($inquiry['subject']); ?></td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex px-2.5 py-1 rounded-full border text-xs font-bold <?php echo ht_admin_e($statusClass); ?>">
                                        <?php echo ht_admin_e($status); ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 min-w-80 text-slate-600"><?php echo nl2br(ht_admin_e($inquiry['message'])); ?></td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-col gap-2 min-w-36">
                                        <?php if ($status !== 'Contacted'): ?>
                                            <form method="post" action="update_inquiry_status.php">
                                                <input type="hidden" name="id" value="<?php echo ht_admin_e($inquiry['id']); ?>">
                                                <input type="hidden" name="status" value="Contacted">
                                                <input type="hidden" name="search" value="<?php echo ht_admin_e($search); ?>">
                                                <button type="submit" class="w-full px-3 py-2 rounded-md bg-amber-500 text-white font-semibold hover:bg-amber-600 transition whitespace-nowrap">
                                                    Mark Contacted
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if ($status !== 'Closed'): ?>
                                            <form method="post" action="update_inquiry_status.php">
                                                <input type="hidden" name="id" value="<?php echo ht_admin_e($inquiry['id']); ?>">
                                                <input type="hidden" name="status" value="Closed">
                                                <input type="hidden" name="search" value="<?php echo ht_admin_e($search); ?>">
                                                <button type="submit" class="w-full px-3 py-2 rounded-md bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition whitespace-nowrap">
                                                    Mark Closed
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <form method="post" action="delete_inquiry.php" onsubmit="return confirm('Are you sure you want to delete this inquiry?');">
                                            <input type="hidden" name="id" value="<?php echo ht_admin_e($inquiry['id']); ?>">
                                            <button type="submit" class="w-full px-3 py-2 rounded-md bg-red-600 text-white font-semibold hover:bg-red-700 transition whitespace-nowrap">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
