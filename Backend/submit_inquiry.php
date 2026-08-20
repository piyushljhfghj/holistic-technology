<?php
require_once __DIR__ . '/db.php';

function ht_redirect_contact($status, $reason = '')
{
    $query = 'contact=' . urlencode($status);
    if ($reason !== '') {
        $query .= '&reason=' . urlencode($reason);
    }

    header('Location: /ContactUsPage/ContactUsFiles.php?' . $query . '#contact-form');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ht_redirect_contact('error', 'invalid_request');
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');
$captchaInput = (string)($_POST['captcha_input'] ?? '');
$captchaAnswer = (string)($_POST['captcha_answer'] ?? '');

if ($name === '' || $email === '' || $phone === '' || $subject === '' || $message === '') {
    ht_redirect_contact('error', 'missing_fields');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    ht_redirect_contact('error', 'invalid_email');
}

if ($captchaInput === '' || $captchaAnswer === '' || (int)$captchaInput !== (int)$captchaAnswer) {
    ht_redirect_contact('error', 'captcha');
}

try {
    $db = ht_db_connection();
    $stmt = $db->prepare('INSERT INTO inquiries (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)');

    if (!$stmt) {
        throw new RuntimeException('Could not prepare inquiry save.');
    }

    $to = 'info@htechllp.com';
    $from = 'noreply@htechllp.com';
    $safeSubject = 'New Website Inquiry: ' . $subject;
    $body = "New inquiry from Holistic Technology website\n\n"
        . "Name: {$name}\n"
        . "Email: {$email}\n"
        . "Phone: {$phone}\n"
        . "Subject: {$subject}\n\n"
        . "Message:\n{$message}\n";
    $headers = [
        'From: Holistic Technology <' . $from . '>',
        'Reply-To: ' . $name . ' <' . $email . '>',
        'Content-Type: text/plain; charset=UTF-8',
    ];

    if (function_exists('mail')) {
        mail($to, $safeSubject, $body, implode("\r\n", $headers));
    }

    $stmt->bind_param('sssss', $name, $email, $phone, $subject, $message);
    $stmt->execute();
    $stmt->close();
    $db->close();

    ht_redirect_contact('success', 'saved');
} catch (Throwable $exception) {
    ht_redirect_contact('error', 'database');
}
