<?php
// Platforms data array for clean management
$platforms = [
    [
        "name" => "Facebook",
        "tagline" => "Community & Ads",
        "desc" => "Building brand loyalty through groups and precision-targeted ad campaigns.",
        "icon" => "M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z",
        "delay" => "0"
    ],
    [
        "name" => "Instagram",
        "tagline" => "Visual Storytelling",
        "desc" => "Stopping the scroll with high-end aesthetic content, Reels, and Influencer strategy.",
        "icon" => "M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37zm1.5-4.87h.01M7.5 21h9a4.5 4.5 0 004.5-4.5v-9A4.5 4.5 0 0016.5 3h-9A4.5 4.5 0 003 7.5v9A4.5 4.5 0 007.5 21z",
        "delay" => "100"
    ],
    [
        "name" => "LinkedIn",
        "tagline" => "B2B Authority",
        "desc" => "Establishing professional leadership and generating high-quality B2B leads.",
        "icon" => "M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z M4 2a2 2 0 110 4 2 2 0 010-4z",
        "delay" => "200"
    ],
    [
        "name" => "YouTube",
        "tagline" => "Video Strategy",
        "desc" => "Engaging audiences through long-form content and SEO-optimized video marketing.",
        "icon" => "M22.54 6.42a2.78 2.78 0 00-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.42a2.78 2.78 0 00-1.94 2A29 29 0 001 11.75a29 29 0 00.46 5.33 2.78 2.78 0 001.94 2C5.12 19.5 12 19.5 12 19.5s6.88 0 8.6-.42a2.78 2.78 0 001.94-2 29 29 0 00.46-5.33 29 29 0 00-.46-5.33zM9.75 15.02V8.48L15.45 11.75z",
        "delay" => "300"
    ]
];
?>

<section class="bg-[#dcfce7] py-6 px-6 font-sans">
    <div class="max-w-7xl mx-auto">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 gap-4">
            <div class="max-w-2xl">
                <span class="inline-block px-4 py-1.5 mb-4 text-xs font-bold tracking-widest text-green-700 uppercase bg-green-100 rounded-full">
                    Complete Support
                </span>
                <h2 class="text-4xl font-black text-slate-900 leading-tight">
                    Platforms We <span class="text-green-600">Manage.</span>
                </h2>
                <p class="mt-4 text-slate-500 text-lg">
                    We specialize in cross-platform growth, ensuring your brand maintains a consistent and professional voice wherever your audience lives.
                </p>
            </div>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($platforms as $platform): ?>
                <div class="group relative bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-2xl hover:border-green-200 transition-all duration-500 hover:-translate-y-2 overflow-hidden">
                    
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-green-600 rounded-full scale-0 group-hover:scale-100 transition-transform duration-700 opacity-50"></div>

                    <div class="relative z-10 w-16 h-16 mb-8 bg-green-100 rounded-2xl flex items-center justify-center text-slate-700 group-hover:bg-green-600 group-hover:text-white transition-all duration-300 shadow-inner">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="<?php echo $platform['icon']; ?>"></path>
                        </svg>
                    </div>

                    <div class="relative z-10">
                        <span class="text-green-600 font-bold text-[15px] uppercase tracking-widest block mb-2">
                            <?php echo $platform['tagline']; ?>
                        </span>
                        <h3 class="text-2xl font-bold text-slate-900 mb-4"><?php echo $platform['name']; ?></h3>
                        <p class="text-slate-500 text-base leading-relaxed mb-6">
                            <?php echo $platform['desc']; ?>
                        </p>
                    </div>

                    <div class="absolute bottom-0 left-0 w-full h-1.5 bg-transparent group-hover:bg-green-600 transition-all duration-300"></div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>