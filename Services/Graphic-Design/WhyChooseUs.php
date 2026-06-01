<?php
$features = [
    [
        "title" => "Creative Team",
        "description" => "A collective of visionary designers who think outside the box to give your brand a unique voice and a premium visual edge worldwide.",
        "icon" => "M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"
    ],
    [
        "title" => "Fast Delivery",
        "description" => "We respect your timelines. Our optimized workflow ensures high-quality results delivered exactly when you need them, without delays.",
        "icon" => "M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
    ],
    [
        "title" => "Professional Quality",
        "description" => "Every pixel is crafted with precision. We deliver industry-standard assets that are scalable, modern, and ready for any platform.",
        "icon" => "M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-8.062 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946 8.062 3.42 3.42 0 010 4.438 3.42 3.42 0 00-1.946 8.062 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-8.062 3.42 3.42 0 010-4.438z"
    ]
];
?>

<section class="bg-white py-10 px-4">
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            
            <div class="lg:w-1/2">
                <span class="text-green-600 font-bold tracking-widest uppercase text-sm">Value Proposition</span>
                <h2 class="text-5xl font-black text-slate-900 mt-4 mb-6 leading-tight">
                    Why Partner With <span class="text-green-600">Us?</span>
                </h2>
                <p class="text-slate-600 text-lg leading-relaxed mb-8">
                    We don't just design; we build identities. Our process is rooted in quality and driven by a passion for seeing your business thrive in the digital space.
                </p>
                
                <div class="flex gap-4">
                    <div class="h-1 w-12 bg-green-600 rounded-full"></div>
                    <div class="h-1 w-4 bg-green-200 rounded-full"></div>
                </div>
            </div>

            <div class="lg:w-1/2 grid gap-6">
                <?php foreach ($features as $feature): ?>
                    <div class="group bg-green-100 p-8 rounded-3xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-slate-100 flex items-start gap-6">
                        <div class="flex-shrink-0 w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-green-600 group-hover:bg-green-600 group-hover:text-white transition-all duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo $feature['icon']; ?>"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-900 mb-2"><?php echo $feature['title']; ?></h3>
                            <p class="text-slate-500 text-sm leading-relaxed">
                                <?php echo $feature['description']; ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</section>