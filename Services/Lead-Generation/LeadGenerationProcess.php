<?php
$steps = [
    [
        'step' => '01',
        'title' => 'Research',
        'desc' => 'We analyze your business, audience, and competitors to understand opportunities and create a strong foundation.',
        'icon' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'
    ],
    [
        'step' => '02',
        'title' => 'Targeting',
        'desc' => 'We identify the right audience segments using demographics and behavior to ensure accurate campaign reach.',
        'icon' => 'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7'
    ],
    [
        'step' => '03',
        'title' => 'Campaign',
        'desc' => 'We launch optimized marketing campaigns across platforms to attract potential customers and generate lead flow.',
        'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'
    ],
    [
        'step' => '04',
        'title' => 'Lead Delivery',
        'desc' => 'We deliver qualified leads directly to your system, ensuring fast follow-up and improved conversion opportunities.',
        'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'
    ]
];
?>

<section class="py-10 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 gap-6">
            <div class="max-w-xl">
                <h3 class="text-green-600 font-bold tracking-widest uppercase text-base mb-3">Our Process</h3>
                <h2 class="text-4xl md:text-4xl font-black text-slate-900">
                    How We Generate <span class="text-green-600">Leads</span>
                </h2>
            </div>
            <p class="text-slate-600 text-base max-w-md">
                A data-driven workflow designed to turn strangers into high-value customers for your brand.
            </p>
        </div>

        <!-- Workflow Steps -->
        <div class="relative">
            <!-- Connecting Line (Desktop) -->
            <!-- Connecting Line (Desktop) -->
<div class="hidden lg:block absolute top-[40px] left-0 w-full h-0.5 bg-emerald-200 z-0"></div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 relative z-10">
                <?php foreach ($steps as $item): ?>
                    <div class="flex flex-col items-center lg:items-start text-center lg:text-left group">
                        <!-- Step Number & Icon -->
                        <div class="relative mb-8">
                            <div class="w-16 h-16 bg-white border-4 border-green-50 rounded-full flex items-center justify-center shadow-xl group-hover:border-green-600 transition-colors duration-500">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="<?= $item['icon'] ?>"></path>
                                </svg>
                            </div>
                            <span class="absolute -top-2 -right-2 bg-green-600 text-white text-xs font-bold px-2 py-1 rounded-lg shadow-lg">
                                <?= $item['step'] ?>
                            </span>
                        </div>

                        <!-- Content -->
                        <h3 class="text-2xl font-bold text-slate-900 mb-4"><?= $item['title'] ?></h3>
                        <p class="text-slate-800 leading-relaxed ">
                            "<?= $item['desc'] ?>"
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>