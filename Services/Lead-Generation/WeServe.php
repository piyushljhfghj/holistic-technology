<?php
$industries = [
    ['name' => 'Education', 'icon' => 'M12 14l9-5-9-5-9 5 9 5z M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z'],
    ['name' => 'Real Estate', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
    ['name' => 'Healthcare', 'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
    ['name' => 'E-commerce', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
    ['name' => 'Finance', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
    ['name' => 'Local Businesses', 'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z'],
];
?>

<section class="py-6 bg-green-100">
    <div class="max-w-7xl mx-auto px-6">
        
        <!-- Header -->
        <div class="text-center mb-4">
            <h3 class="text-green-600 font-bold tracking-widest uppercase text-base mb-3">Target Markets</h3>
            <h2 class="text-4xl md:text-4xl font-black text-slate-900 mb-2">
                Industries We <span class="text-green-600">Serve</span>
            </h2>
            <p class="text-slate-600 max-w-2xl mx-auto text-l">
                We specialize in driving growth for diverse sectors through tailored lead generation and digital strategies.
            </p>
        </div>

        <!-- Industries Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
            <?php foreach ($industries as $industry): ?>
                <div class="group cursor-default">
                    <div class="flex flex-col items-center justify-center p-8 bg-white rounded-2xl border border-slate-100 shadow-sm transition-all duration-300 group-hover:bg-green-600 group-hover:shadow-emerald-200 group-hover:shadow-2xl group-hover:-translate-y-2">
                        
                        <!-- Icon Container -->
                        <div class="w-14 h-14 mb-4 flex items-center justify-center rounded-xl bg-green-100 text-emerald-600 transition-colors duration-300 group-hover:bg-gray-100 group-hover:text-black">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="<?= $industry['icon'] ?>"></path>
                            </svg>
                        </div>

                        <!-- Industry Name -->
                        <span class="text-base font-bold text-slate-700 transition-colors duration-300 group-hover:text-white text-center">
                            <?= $industry['name'] ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Call to Action Footer -->
        <div class="mt-2 text-center">
            <p class="text-slate-600 mb-4 font-medium">Don't see your industry? We can still help.</p>
            <a href="#contact" class="inline-flex items-center px-8 py-3 bg-green-600 text-white font-bold rounded-full hover:bg-green-700 transition-all shadow-lg hover:shadow-green-200">
                Let's Talk Strategy
                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>
    </div>
</section>