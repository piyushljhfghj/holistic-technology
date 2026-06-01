<?php
$marketing_services = [
    [
        "title" => "Social Media Management",
        "description" => "End-to-end management of your social channels. We handle scheduling and community building so you can focus on business.",
        "icon" => "M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
    ],
    [
        "title" => "Content Creation",
        "description" => "High-quality photography, videography, and graphic design that tells your story and stops the scroll with powerful visual impact.",
        "icon" => "M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"
    ],
    [
        "title" => "Paid Ads",
        "description" => "Strategic Meta and Google ad campaigns optimized for maximum ROI and targeted lead generation.",
        "icon" => "M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3z M2 17l10 5 10-5M2 12l10 5 10-5M12 2l10 5-10 5L2 7l10-5z"
    ],
    [
        "title" => "Profile Optimization",
        "description" => "Fine-tuning your bios, highlights, and SEO settings to ensure your profiles convert visitors into customers.",
        "icon" => "M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04c0 4.833 1.89 9.22 4.998 12.455a12.63 12.63 0 001.396 1.258 1.1 1.1 0 001.448 0 12.63 12.63 0 001.396-1.258c3.108-3.235 4.998-7.622 4.998-12.455z"
    ]
];
?>

<section class="bg-white py-10 px-4">
    <div class="max-w-7xl mx-auto">
        <div class="mb-10 border-l-8 border-green-600 pl-8">
            <h2 class="text-4xl font-black text-slate-900 tracking-tight uppercase">Our <span class="text-green-600">Marketing</span> Services</h2>
            <p class="mt-4 text-slate-500 text-base max-w-2xl font-medium">
                We don't just post content; we manage growth. Let us take care of the algorithms while you scale your vision.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($marketing_services as $service): ?>
                <div class="group relative overflow-hidden bg-slate-50 p-8 rounded-[2rem] hover:bg-green-600 transition-all duration-500">
                    <div class="mb-6 inline-block p-4 bg-white rounded-2xl shadow-sm text-green-600 group-hover:scale-110 transition-transform duration-500">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo $service['icon']; ?>"></path>
                        </svg>
                    </div>

                    <h3 class="text-2xl font-bold text-slate-900 mb-4 group-hover:text-white transition-colors duration-300">
                        <?php echo $service['title']; ?>
                    </h3>
                    <p class="text-slate-500 leading-relaxed group-hover:text-green-50 transition-colors duration-300">
                        <?php echo $service['description']; ?>
                    </p>

                    <div class="absolute -bottom-4 -right-2 text-8xl font-black text-slate-100 opacity-50 group-hover:opacity-10 group-hover:text-white transition-all">
                        +
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="mt-10 grid grid-cols-2 md:grid-cols-4 gap-4 bg-slate-900 p-8 rounded-[2.5rem]">
            <div class="text-center">
                <span class="block text-3xl font-bold text-white">95%</span>
                <span class="text-green-400 text-xs uppercase tracking-widest font-bold">Client Retention</span>
            </div>
            <div class="text-center">
                <span class="block text-3xl font-bold text-white">10M+</span>
                <span class="text-green-400 text-xs uppercase tracking-widest font-bold">Reach Generated</span>
            </div>
            <div class="text-center border-l border-slate-800 md:border-l">
                <span class="block text-3xl font-bold text-white">500+</span>
                <span class="text-green-400 text-xs uppercase tracking-widest font-bold">Campaigns Run</span>
            </div>
            <div class="text-center border-l border-slate-800 md:border-l">
                <span class="block text-3xl font-bold text-white">24/7</span>
                <span class="text-green-400 text-xs uppercase tracking-widest font-bold">Support</span>
            </div>
        </div>
    </div>
</section>