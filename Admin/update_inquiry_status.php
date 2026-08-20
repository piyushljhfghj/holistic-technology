<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../Backend/db.php';

ht_admin_require_login();

function ht_status_redirect($query)
{
    header('Location: inquiries.php' . ($query ? '?' . $query : ''));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ht_status_redirect('error=status_failed');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = trim($_POST['status'] ?? '');
$search = trim($_POST['search'] ?? '');
$allowedStatuses = ['Contacted', 'Closed'];

if (!$id || $id < 1 || !in_array($status, $allowedStatuses, true)) {
    ht_status_redirect('error=status_failed');
}

try {
    $db = ht_db_connection();

    $check = $db->prepare('SELECT id FROM inquiries WHERE id = ? LIMIT 1');
    if (!$check) {
        throw new RuntimeException('Could not prepare inquiry lookup.');
    }

    $check->bind_param('i', $id);
    $check->execute();
    $result = $check->get_result();
    $exists = $result && $result->fetch_assoc();
    $check->close();

    if (!$exists) {
        $db->close();
        ht_status_redirect('error=not_found');
    }

    $update = $db->prepare('UPDATE inquiries SET status = ? WHERE id = ? LIMIT 1');
    if (!$update) {
        throw new RuntimeException('Could not prepare status update.');
    }

    $update->bind_param('si', $status, $id);
    $update->execute();
    $updated = $update->affected_rows >= 0;
    $update->close();
    $db->close();

    $query = $updated ? 'updated=1' : 'error=status_failed';
    if ($search !== '') {
        $query .= '&search=' . urlencode($search);
    }

    ht_status_redirect($query);
} catch (Throwable $exception) {
    ht_status_redirect('error=status_failed');
}

