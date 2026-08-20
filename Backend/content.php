<?php

define('HT_BASE_PATH', dirname(__DIR__));
define('HT_DATA_FILE', HT_BASE_PATH . '/Data/content.json');
define('HT_UPLOAD_DIR', HT_BASE_PATH . '/Uploads/content');
define('HT_BASE_URL', '');

function ht_ensure_content_store()
{
    if (!is_dir(dirname(HT_DATA_FILE))) {
        mkdir(dirname(HT_DATA_FILE), 0775, true);
    }

    if (!is_dir(HT_UPLOAD_DIR)) {
        mkdir(HT_UPLOAD_DIR, 0775, true);
    }

    if (!file_exists(HT_DATA_FILE)) {
        file_put_contents(HT_DATA_FILE, json_encode([], JSON_PRETTY_PRINT));
    }
}

function ht_all_content()
{
    ht_ensure_content_store();

    $json = file_get_contents(HT_DATA_FILE);
    $items = json_decode($json, true);

    if (!is_array($items)) {
        return [];
    }

    usort($items, function ($a, $b) {
        $orderCompare = (int)($a['sort_order'] ?? 0) <=> (int)($b['sort_order'] ?? 0);
        if ($orderCompare !== 0) {
            return $orderCompare;
        }

        return strcmp($a['created_at'] ?? '', $b['created_at'] ?? '');
    });

    return $items;
}

function ht_save_content($items)
{
    ht_ensure_content_store();
    file_put_contents(HT_DATA_FILE, json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}

function ht_content_by_section($page, $section, $type = null)
{
    return array_values(array_filter(ht_all_content(), function ($item) use ($page, $section, $type) {
        if (($item['page'] ?? '') !== $page || ($item['section'] ?? '') !== $section) {
            return false;
        }

        if ($type !== null && ($item['type'] ?? '') !== $type) {
            return false;
        }

        return (bool)($item['is_active'] ?? true);
    }));
}

function ht_find_content($id)
{
    foreach (ht_all_content() as $item) {
        if (($item['id'] ?? '') === $id) {
            return $item;
        }
    }

    return null;
}

function ht_delete_content($id)
{
    $items = ht_all_content();
    $remaining = [];

    foreach ($items as $item) {
        if (($item['id'] ?? '') === $id) {
            continue;
        }

        $remaining[] = $item;
    }

    ht_save_content($remaining);
}

function ht_add_or_update_content($data, $id = null)
{
    $items = ht_all_content();
    $now = date('c');
    $record = [
        'id' => $id ?: uniqid('content_', true),
        'page' => trim($data['page'] ?? 'home'),
        'section' => trim($data['section'] ?? 'products'),
        'type' => trim($data['type'] ?? 'image'),
        'title' => trim($data['title'] ?? ''),
        'subtitle' => trim($data['subtitle'] ?? ''),
        'body' => trim($data['body'] ?? ''),
        'media_path' => trim($data['media_path'] ?? ''),
        'alt_text' => trim($data['alt_text'] ?? ''),
        'button_text' => trim($data['button_text'] ?? ''),
        'button_url' => trim($data['button_url'] ?? ''),
        'sort_order' => (int)($data['sort_order'] ?? 0),
        'is_active' => isset($data['is_active']) ? (bool)$data['is_active'] : true,
        'updated_at' => $now,
        'created_at' => $now,
    ];

    $updated = false;
    foreach ($items as $index => $item) {
        if (($item['id'] ?? '') === $record['id']) {
            $record['created_at'] = $item['created_at'] ?? $now;
            if ($record['media_path'] === '') {
                $record['media_path'] = $item['media_path'] ?? '';
            }
            $items[$index] = $record;
            $updated = true;
            break;
        }
    }

    if (!$updated) {
        $items[] = $record;
    }

    ht_save_content($items);

    return $record;
}

function ht_upload_media($file)
{
    ht_ensure_content_store();

    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return '';
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed. Please try again.');
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        'video/mp4' => 'mp4',
        'video/webm' => 'webm',
        'video/ogg' => 'ogv',
    ];

    $mime = mime_content_type($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Only JPG, PNG, WEBP, GIF, MP4, WEBM, and OGG files are allowed.');
    }

    $filename = date('YmdHis') . '-' . bin2hex(random_bytes(6)) . '.' . $allowed[$mime];
    $target = HT_UPLOAD_DIR . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('Could not save uploaded media.');
    }

    return HT_BASE_URL . '/Uploads/content/' . $filename;
}

function ht_e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

