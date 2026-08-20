<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../Backend/content.php';

ht_admin_require_login();

$message = '';
$error = '';
$editing = null;

if (isset($_GET['edit'])) {
    $editing = ht_find_content($_GET['edit']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (($_POST['action'] ?? '') === 'delete') {
            ht_delete_content($_POST['id'] ?? '');
            header('Location: index.php?message=deleted');
            exit;
        }

        $mediaPath = $_POST['existing_media_path'] ?? '';
        if (!empty($_FILES['media']['name'])) {
            $mediaPath = ht_upload_media($_FILES['media']);
        }

        ht_add_or_update_content([
            'page' => $_POST['page'] ?? 'home',
            'section' => $_POST['section'] ?? 'products',
            'type' => $_POST['type'] ?? 'image',
            'title' => $_POST['title'] ?? '',
            'subtitle' => $_POST['subtitle'] ?? '',
            'body' => $_POST['body'] ?? '',
            'media_path' => $mediaPath,
            'alt_text' => $_POST['alt_text'] ?? '',
            'button_text' => $_POST['button_text'] ?? '',
            'button_url' => $_POST['button_url'] ?? '',
            'sort_order' => $_POST['sort_order'] ?? 0,
            'is_active' => isset($_POST['is_active']),
        ], $_POST['id'] ?? null);

        header('Location: index.php?message=saved');
        exit;
    } catch (Throwable $exception) {
        $error = $exception->getMessage();
    }
}

if (isset($_GET['message'])) {
    $message = $_GET['message'] === 'deleted' ? 'Content deleted.' : 'Content saved.';
}

$items = ht_all_content();
$form = $editing ?: [
    'id' => '',
    'page' => 'home',
    'section' => 'products',
    'type' => 'image',
    'title' => '',
    'subtitle' => '',
    'body' => '',
    'media_path' => '',
    'alt_text' => '',
    'button_text' => '',
    'button_url' => '',
    'sort_order' => count($items) + 1,
    'is_active' => true,
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Content Admin - Holistic Technology</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-900">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-5 py-4 flex flex-wrap gap-4 items-center justify-between">
            <div>
                <p class="text-xs font-bold text-sky-700 uppercase tracking-widest">Admin Panel</p>
                <h1 class="text-2xl font-black">Manage Page Content</h1>
            </div>
            <div class="flex gap-3">
                <a href="inquiries.php" class="px-4 py-2 rounded-md bg-sky-50 text-sky-700 font-semibold hover:bg-sky-100">Inquiries</a>
                <a href="../index.php" class="px-4 py-2 rounded-md bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200">View Site</a>
                <a href="logout.php" class="px-4 py-2 rounded-md bg-red-600 text-white font-semibold hover:bg-red-700">Logout</a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-5 py-8 grid grid-cols-1 xl:grid-cols-12 gap-8">
        <section class="xl:col-span-4 bg-white rounded-lg border border-slate-200 shadow-sm p-6">
            <h2 class="text-xl font-black mb-5"><?php echo $editing ? 'Edit Content' : 'Add Content'; ?></h2>

            <?php if ($message): ?>
                <div class="mb-5 rounded-md bg-green-50 border border-green-200 text-green-700 px-4 py-3 text-sm"><?php echo ht_e($message); ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="mb-5 rounded-md bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm"><?php echo ht_e($error); ?></div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="id" value="<?php echo ht_e($form['id']); ?>">
                <input type="hidden" name="existing_media_path" value="<?php echo ht_e($form['media_path']); ?>">

                <div class="grid grid-cols-2 gap-4">
                    <label>
                        <span class="text-sm font-semibold">Page</span>
                        <select name="page" class="mt-2 w-full rounded-md border border-slate-300 px-3 py-2">
                            <?php foreach (['home', 'about', 'robotics', 'videos', 'contact'] as $page): ?>
                                <option value="<?php echo ht_e($page); ?>" <?php echo ($form['page'] === $page) ? 'selected' : ''; ?>><?php echo ht_e(ucfirst($page)); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>

                    <label>
                        <span class="text-sm font-semibold">Type</span>
                        <select name="type" class="mt-2 w-full rounded-md border border-slate-300 px-3 py-2">
                            <?php foreach (['image', 'video', 'text'] as $type): ?>
                                <option value="<?php echo ht_e($type); ?>" <?php echo ($form['type'] === $type) ? 'selected' : ''; ?>><?php echo ht_e(ucfirst($type)); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                </div>

                <label class="block">
                    <span class="text-sm font-semibold">Section Key</span>
                    <input name="section" value="<?php echo ht_e($form['section']); ?>" required class="mt-2 w-full rounded-md border border-slate-300 px-3 py-2">
                    <span class="text-xs text-slate-500">Examples: products, gallery, banner, testimonials</span>
                </label>

                <label class="block">
                    <span class="text-sm font-semibold">Title</span>
                    <input name="title" value="<?php echo ht_e($form['title']); ?>" required class="mt-2 w-full rounded-md border border-slate-300 px-3 py-2">
                </label>

                <label class="block">
                    <span class="text-sm font-semibold">Subtitle</span>
                    <input name="subtitle" value="<?php echo ht_e($form['subtitle']); ?>" class="mt-2 w-full rounded-md border border-slate-300 px-3 py-2">
                </label>

                <label class="block">
                    <span class="text-sm font-semibold">Body</span>
                    <textarea name="body" rows="4" class="mt-2 w-full rounded-md border border-slate-300 px-3 py-2"><?php echo ht_e($form['body']); ?></textarea>
                </label>

                <label class="block">
                    <span class="text-sm font-semibold">Upload Photo / Video</span>
                    <input name="media" type="file" accept="image/*,video/*" class="mt-2 w-full rounded-md border border-slate-300 px-3 py-2 bg-white">
                    <?php if (!empty($form['media_path'])): ?>
                        <span class="text-xs text-slate-500 break-all">Current: <?php echo ht_e($form['media_path']); ?></span>
                    <?php endif; ?>
                </label>

                <div class="grid grid-cols-2 gap-4">
                    <label>
                        <span class="text-sm font-semibold">Alt Text</span>
                        <input name="alt_text" value="<?php echo ht_e($form['alt_text']); ?>" class="mt-2 w-full rounded-md border border-slate-300 px-3 py-2">
                    </label>
                    <label>
                        <span class="text-sm font-semibold">Sort Order</span>
                        <input name="sort_order" type="number" value="<?php echo ht_e($form['sort_order']); ?>" class="mt-2 w-full rounded-md border border-slate-300 px-3 py-2">
                    </label>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <label>
                        <span class="text-sm font-semibold">Button Text</span>
                        <input name="button_text" value="<?php echo ht_e($form['button_text']); ?>" class="mt-2 w-full rounded-md border border-slate-300 px-3 py-2">
                    </label>
                    <label>
                        <span class="text-sm font-semibold">Button URL</span>
                        <input name="button_url" value="<?php echo ht_e($form['button_url']); ?>" class="mt-2 w-full rounded-md border border-slate-300 px-3 py-2">
                    </label>
                </div>

                <label class="inline-flex items-center gap-2 text-sm font-semibold">
                    <input type="checkbox" name="is_active" <?php echo !empty($form['is_active']) ? 'checked' : ''; ?>>
                    Active
                </label>

                <div class="flex gap-3 pt-2">
                    <button class="bg-sky-700 text-white px-5 py-3 rounded-md font-bold hover:bg-sky-800">
                        Save Content
                    </button>
                    <?php if ($editing): ?>
                        <a href="index.php" class="bg-slate-100 text-slate-700 px-5 py-3 rounded-md font-bold hover:bg-slate-200">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </section>

        <section class="xl:col-span-8 bg-white rounded-lg border border-slate-200 shadow-sm p-6 overflow-hidden">
            <h2 class="text-xl font-black mb-5">Existing Content</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-left">
                        <tr>
                            <th class="px-4 py-3">Preview</th>
                            <th class="px-4 py-3">Title</th>
                            <th class="px-4 py-3">Location</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Order</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td class="px-4 py-3 w-28">
                                    <?php if (($item['type'] ?? '') === 'video' && !empty($item['media_path'])): ?>
                                        <video src="<?php echo ht_e($item['media_path']); ?>" class="w-20 h-14 object-cover rounded bg-slate-900" muted></video>
                                    <?php elseif (!empty($item['media_path'])): ?>
                                        <img src="<?php echo ht_e($item['media_path']); ?>" alt="" class="w-20 h-14 object-cover rounded bg-slate-100">
                                    <?php else: ?>
                                        <div class="w-20 h-14 rounded bg-slate-100 flex items-center justify-center text-xs text-slate-400">Text</div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 font-semibold min-w-56">
                                    <?php echo ht_e($item['title'] ?? ''); ?>
                                    <?php if (empty($item['is_active'])): ?>
                                        <span class="ml-2 text-xs text-red-600">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-slate-600"><?php echo ht_e(($item['page'] ?? '') . ' / ' . ($item['section'] ?? '')); ?></td>
                                <td class="px-4 py-3 text-slate-600"><?php echo ht_e($item['type'] ?? ''); ?></td>
                                <td class="px-4 py-3 text-slate-600"><?php echo ht_e($item['sort_order'] ?? 0); ?></td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <a href="index.php?edit=<?php echo ht_e($item['id']); ?>" class="px-3 py-2 rounded bg-slate-100 font-semibold hover:bg-slate-200">Edit</a>
                                        <form method="post" onsubmit="return confirm('Delete this content item?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo ht_e($item['id']); ?>">
                                            <button class="px-3 py-2 rounded bg-red-50 text-red-700 font-semibold hover:bg-red-100">Delete</button>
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
