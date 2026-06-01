<?php
$services = [
    [
        "step" => "01",
        "title" => "Social Media Strategy",
        "description" => "Data-driven visual content for Instagram and LinkedIn that converts followers into brand advocates.",
        "icon" => "M7 20l4-16m2 16l4-16M6 9h14M4 15h14"
    ],
    [
        "step" => "02",
        "title" => "Identity & Logo Design",
        "description" => "Modern, scalable brand identities that capture your business essence in a single, timeless mark.",
        "icon" => "M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-1.933A10.942 10.942 0 0112 21c2.796 0 5.378-1.045 7.341-2.766M12 21V11m0 0V3m0 0L8 7m4-4l4 4"
    ],
    [
        "step" => "03",
        "title" => "High-End Banners",
        "description" => "Strategic hero sections and e-commerce banners designed to reduce bounce rates and boost sales.",
        "icon" => "M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6z"
    ],
    [
        "step" => "04",
        "title" => "Editorial Design",
        "description" => "Brochures and flyers that prioritize typography and white space for a professional reading experience.",
        "icon" => "M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
    ],
    [
        "step" => "05",
        "title" => "UI Graphics & Icons",
        "description" => "Precision-crafted SVG icons and interface assets optimized for high-speed React applications.",
        "icon" => "M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
    ]
];
?>

<section class="bg-[#fafafa] py-10 px-4 overflow-hidden">
    <div class="max-w-6xl mx-auto">
        <div class="mb-6">
            <span class="text-green-600 font-bold tracking-widest uppercase text-base">Expertise</span>
            <h2 class="text-5xl font-black text-slate-900 mt-3 mb-6">Our Design <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-green-200">Solutions.</span></h2>
            <p class="text-slate-600 text-base max-w-xl leading-relaxed">
                We combine technical precision with creative flair to deliver digital assets that stand out in a crowded market.
            </p>
        </div>

        <div class="grid  grid-cols-1 md:grid-cols-2 gap-12">
            <?php foreach ($services as $service): ?>
                <div class="relative group flex items-start space-x-6 p-4 rounded-3xl transition-all duration-500 hover:bg-green hover:shadow-[0_20px_50px_rgba(0,0,0,0.05)]">
                    
                    <div class="flex-shrink-0">
                        <div class="relative">
                            <span class="absolute -top-4 -left-2 text-4xl font-black text-slate-100 transition-colors">
                                <?php echo $service['step']; ?>
                            </span>
                            <div class="relative z-10 w-14 h-14 bg-green-600 shadow-lg rounded-2xl flex items-center justify-center border border-slate-100 group-hover:border-green-200 transition-all">
                                <svg class="w-7 h-7 text-white " fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="<?php echo $service['icon']; ?>"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-2 group-hover:text-green-600 transition-colors">
                            <?php echo $service['title']; ?>
                        </h3>
                        <p class="text-slate-500 leading-relaxed text-md font-medium">
                            <?php echo $service['description']; ?>
                        </p>
                        
                        <div class="w-8 h-1 bg-slate-200 mt-4 group-hover:w-16 group-hover:bg-green-600 transition-all duration-500"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    
    </div>
</section>