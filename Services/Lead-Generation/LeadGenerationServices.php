<?php
$services = [
    [
        'title' => 'Facebook / Google Ads',
        'description' => 'Run targeted advertising campaigns to reach potential customers and generate consistent, high-quality leads for your business growth.',
        'icon' => 'M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122',
    ],
    [
        'title' => 'Landing Page Optimization',
        'description' => 'Design and optimize landing pages that improve conversions, capture user information, and turn visitors into valuable leads.',
        'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2-0 002-2V5a2 2-0 00-2-2H5a2 2-0 00-2 2v10a2 2-0 002 2z',
    ],
    [
        'title' => 'Email Marketing',
        'description' => 'Create personalized email campaigns that nurture prospects, build relationships, and encourage customers to take action.',
        'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2-0 002-2V7a2 2-0 00-2-2H5a2 2-0 00-2 2v10a2 2-0 002 2z',
    ],
    [
        'title' => 'Funnel Setup',
        'description' => 'Build structured sales funnels that guide potential customers through each stage, from awareness to conversion and retention.',
        'icon' => 'M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z',
    ],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Lead Gen Services - Green Edition</title>
</head>
<body class="bg-gray-50/50">

<section class="py-4 px-6 max-w-7xl mx-auto">
    <!-- Section Header -->
    <div class="text-center mb-6">
        <span class="px-4 py-1.5 rounded-full text-base font-medium bg-emerald-100 text-emerald-700 uppercase tracking-wider">
            What We Offer
        </span>
        <h2 class="mt-6 text-4xl md:text-4xl font-black text-slate-900 ">
            Lead Generation <span class="text-green-600">Services</span>
        </h2>
        <div class="mt-4 w-24 h-1.5 bg-emerald-500 mx-auto rounded-full"></div>
    </div>

    <!-- Services Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <?php foreach ($services as $service): ?>
            <div class="group relative bg-green-100 p-8 rounded-3xl border border-emerald-50 shadow-sm hover:shadow-xl hover:shadow-green-500/10 transition-all duration-300 hover:-translate-y-2">
                <!-- Icon container with gradient -->
                <div class="mb-6 inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-green-600 to-green-600 text-white shadow-lg group-hover:green-110 transition-transform duration-300">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $service['icon'] ?>"></path>
                    </svg>
                </div>

                <!-- Text Content -->
                <h3 class="text-xl font-bold text-slate-800 mb-4 group-hover:text-emerald-700 transition-colors">
                    <?= htmlspecialchars($service['title']) ?>
                </h3>
                <p class="text-slate-600 leading-relaxed text-sm">
                    <?= htmlspecialchars($service['description']) ?>
                </p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

</body>
</html>