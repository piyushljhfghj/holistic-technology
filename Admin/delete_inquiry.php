<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../Backend/db.php';

ht_admin_require_login();

function ht_inquiry_redirect($query)
{
    header('Location: inquiries.php' . ($query ? '?' . $query : ''));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ht_inquiry_redirect('error=delete_failed');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    ht_inquiry_redirect('error=not_found');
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
        ht_inquiry_redirect('error=not_found');
    }

    $delete = $db->prepare('DELETE FROM inquiries WHERE id = ? LIMIT 1');
    if (!$delete) {
        throw new RuntimeException('Could not prepare inquiry deletion.');
    }

    $delete->bind_param('i', $id);
    $delete->execute();
    $deleted = $delete->affected_rows === 1;
    $delete->close();
    $db->close();

    ht_inquiry_redirect($deleted ? 'deleted=1' : 'error=delete_failed');
} catch (Throwable $exception) {
    ht_inquiry_redirect('error=delete_failed');
}

