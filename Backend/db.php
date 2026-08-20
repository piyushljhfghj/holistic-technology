<?php

function ht_db_config()
{
    return [
        'host' => getenv('HT_DB_HOST') ?: 'localhost',
        'user' => getenv('HT_DB_USER') ?: 'root',
        'pass' => getenv('HT_DB_PASS') ?: '',
        'name' => getenv('HT_DB_NAME') ?: 'holistic_technology',
    ];
}

function ht_db_connection()
{
    $config = ht_db_config();
    $mysqli = new mysqli($config['host'], $config['user'], $config['pass']);

    if ($mysqli->connect_error) {
        throw new RuntimeException('Database connection failed.');
    }

    $mysqli->set_charset('utf8mb4');
    $database = preg_replace('/[^a-zA-Z0-9_]/', '', $config['name']);
    $mysqli->query("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $mysqli->select_db($database);

    ht_create_inquiries_table($mysqli);
    ht_create_admins_table($mysqli);
    ht_seed_default_admins($mysqli);

    return $mysqli;
}

function ht_create_inquiries_table($mysqli)
{
    $sql = "CREATE TABLE IF NOT EXISTS inquiries (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100),
        email VARCHAR(150),
        phone VARCHAR(30),
        subject VARCHAR(200),
        message TEXT,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    if (!$mysqli->query($sql)) {
        throw new RuntimeException('Could not create inquiries table.');
    }

    $columnCheck = $mysqli->query("SHOW COLUMNS FROM inquiries LIKE 'status'");
    if ($columnCheck && $columnCheck->num_rows === 0) {
        if (!$mysqli->query("ALTER TABLE inquiries ADD status VARCHAR(20) NOT NULL DEFAULT 'New' AFTER message")) {
            throw new RuntimeException('Could not add inquiry status column.');
        }
    }

    if ($columnCheck) {
        $columnCheck->free();
    }
}

function ht_create_admins_table($mysqli)
{
    $sql = "CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        role VARCHAR(50) NOT NULL DEFAULT 'admin',
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    if (!$mysqli->query($sql)) {
        throw new RuntimeException('Could not create admins table.');
    }
}

function ht_seed_default_admins($mysqli)
{
    $admins = [
        [
            'name' => 'Mikunow Admin',
            'email' => 'mikunow0000@gmail.com',
            'password_hash' => '$2y$10$I0URC0c0sbPiTHJ7ZH5esu2v4.UsVAESxL4o1VKXkoRiS5DdUjSUG',
            'role' => 'admin',
        ],
        [
            'name' => 'The 22 Yards Admin',
            'email' => 'the22yards006@gmail.com',
            'password_hash' => '$2y$10$Me1rV50UadeuaPIWldUU9uHFhkeux7R1hkBYGTGMWpKYC4cTGniaO',
            'role' => 'admin',
        ],
    ];

    $stmt = $mysqli->prepare('INSERT INTO admins (name, email, password_hash, role) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE name = VALUES(name), role = VALUES(role)');

    if (!$stmt) {
        throw new RuntimeException('Could not prepare admin seed.');
    }

    foreach ($admins as $admin) {
        $stmt->bind_param('ssss', $admin['name'], $admin['email'], $admin['password_hash'], $admin['role']);
        $stmt->execute();
    }

    $stmt->close();
}
