<?php
session_start();

function ht_admin_is_logged_in()
{
    return !empty($_SESSION['ht_admin_logged_in']);
}

function ht_admin_require_login()
{
    if (!ht_admin_is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function ht_admin_login($email, $password)
{
    $email = strtolower(trim($email));
    if ($email === '' || $password === '') {
        return false;
    }

    try {
        // MilesWeb Database Credentials
        $db_host = '45.199.139.15';
        $db_user = 'htechllp1_8II9';
        $db_pass = 'rnen38#$#32D';
        $db_name = 'htechllp1_Htechllp1_67NH';

        $db = new mysqli($db_host, $db_user, $db_pass, $db_name);

        if ($db->connect_error) {
            error_log("DB Connection Error: " . $db->connect_error);
            return false;
        }

        $db->set_charset('utf8mb4');

        $stmt = $db->prepare('SELECT id, name, email, password_hash, role FROM admins WHERE email = ? LIMIT 1');

        if (!$stmt) {
            error_log("Prepare Error: " . $db->error);
            return false;
        }

        $stmt->bind_param('s', $email);

        if (!$stmt->execute()) {
            error_log("Execute Error: " . $stmt->error);
            return false;
        }

        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        $stmt->close();
        $db->close();

        if (!$admin) {
            error_log("Admin not found: $email");
            return false;
        }

        if (!password_verify($password, $admin['password_hash'])) {
            error_log("Password mismatch for: $email");
            return false;
        }

        $_SESSION['ht_admin_logged_in'] = true;
        $_SESSION['ht_admin_id'] = $admin['id'];
        $_SESSION['ht_admin_name'] = $admin['name'];
        $_SESSION['ht_admin_email'] = $admin['email'];
        $_SESSION['ht_admin_role'] = $admin['role'];

        return true;

    } catch (Throwable $e) {
        error_log("Exception: " . $e->getMessage());
        return false;
    }
}

function ht_admin_logout()
{
    $_SESSION = [];
    session_destroy();
}
