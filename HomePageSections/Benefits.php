<section class="bg-white py-20 px-6 sm:px-12 lg:px-24 font-sans">
    <div class="max-w-7xl mx-auto">

        <!-- Section Header -->
        <div class="mb-14 max-w-3xl">
            <h2 class="text-3xl md:text-4xl font-black tracking-tight">
                <span class="text-[#0ea5e9]">Benefits That</span> <span class="text-slate-900">We Provide</span>
            </h2>
            <p class="text-slate-600 mt-4 text-base md:text-lg leading-relaxed">
                Partner with a dedicated automation and engineering team that takes complete ownership of your project, from design and build to installation and after-sales support.
            </p>
            <div class="h-1 w-16 bg-[#0ea5e9] mt-6 rounded-full"></div>
        </div>

        <div class="grid md:grid-cols-2 gap-12 lg:gap-16 items-center">

            <!-- Left: Image -->
            <div class="rounded-[2rem] overflow-hidden shadow-xl shadow-slate-200/60 border border-slate-100">
                <img
                    src="/Image/Products/automatic-drilling-and-tapping-machine/Render_2_Post.jpg"
                    alt="Holistic Technology LLP precision-engineered automation machine"
                    class="w-full h-[420px] object-cover"
                >
            </div>

            <!-- Right: Benefits Checklist -->
            <ul class="space-y-5">
                <?php
                $benefits = [
                    'Competitive price, quality output & time delivery',
                    'Save your time, money on recruitment and training costs',
                    'You focus on your core area of business',
                    'Improve your business speed and services',
                    'Use of latest software and automation technologies',
                    'Stand strong against your competitors',
                    'Increase efficiency',
                    'Reduce design costs',
                ];
                foreach ($benefits as $benefit):
                ?>
                <li class="flex items-start gap-3">
                    <span class="w-6 h-6 rounded-full bg-[#0ea5e9]/10 text-[#0180be] flex items-center justify-center shrink-0 mt-0.5">
                        <i class="fas fa-check text-xs"></i>
                    </span>
                    <span class="text-slate-700 font-medium"><?php echo htmlspecialchars($benefit, ENT_QUOTES, 'UTF-8'); ?></span>
                </li>
                <?php endforeach; ?>
            </ul>

        </div>
    </div>
</section>
