<section class="py-10 bg-[#dcfce7] relative overflow-hidden">


<div class="text-center ">
    <h2 class="text-4xl font-bold text-[#102a43]">
        Our <span class="text-[#28963D]">Web Development</span> Services
    </h2>

    <div class="w-24 h-1.5 bg-[#28963D] mx-auto mt-4 rounded-full"></div>

    <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
        We provide complete website design, development, maintenance, and optimization solutions 
        to build secure, responsive, high-performance websites that support business growth online.
    </p>
</div>

    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-12 items-center px-6 relative min-h-[500px]">

        <svg class="hidden md:block absolute inset-0 w-full h-full pointer-events-none z-0" viewBox="0 0 1200 500" fill="none">
            <defs>
                <marker id="arrowhead-green" markerWidth="10" markerHeight="7" refX="9" refY="3.5" orient="auto">
                    <polygon points="0 0, 10 3.5, 0 7" fill="#28963D" />
                </marker>
            </defs>

            <path d="M 450 250 Q 300 100 150 120" stroke="#28963D" stroke-width="2" stroke-dasharray="8 4" marker-end="url(#arrowhead-green)" class="opacity-30" />
            <path d="M 450 250 L 150 250" stroke="#28963D" stroke-width="2" stroke-dasharray="8 4" marker-end="url(#arrowhead-green)" class="opacity-30" />
            <path d="M 450 250 Q 300 400 150 380" stroke="#28963D" stroke-width="2" stroke-dasharray="8 4" marker-end="url(#arrowhead-green)" class="opacity-30" />

            <path d="M 750 250 Q 900 100 1050 120" stroke="#28963D" stroke-width="2" stroke-dasharray="8 4" marker-end="url(#arrowhead-green)" class="opacity-30" />
            <path d="M 750 250 L 1050 250" stroke="#28963D" stroke-width="2" stroke-dasharray="8 4" marker-end="url(#arrowhead-green)" class="opacity-30" />
            <path d="M 750 250 Q 900 400 1050 380" stroke="#28963D" stroke-width="2" stroke-dasharray="8 4" marker-end="url(#arrowhead-green)" class="opacity-30" />
        </svg>

        <?php
        $left_services = [
            ['title' => 'Web Design', 'icon' => 'monitor', 'color' => 'bg-orange-50 text-orange-600'],
            ['title' => 'E-commerce', 'icon' => 'shopping-cart', 'color' => 'bg-purple-50 text-purple-600'],
            ['title' => 'Open Source', 'icon' => 'code-2', 'color' => 'bg-blue-50 text-blue-600'],
        ];

        $right_services = [
            ['title' => 'CMS Development', 'icon' => 'file-text', 'color' => 'bg-yellow-50 text-yellow-600'],
            ['title' => 'Payment Gateway', 'icon' => 'credit-card', 'color' => 'bg-green-50 text-green-600'],
            ['title' => 'Custom Apps', 'icon' => 'layers', 'color' => 'bg-red-50 text-red-600'],
        ];
        ?>

        <div class="space-y-12 z-10">
            <?php foreach($left_services as $s): ?>
            <div class="group flex items-center gap-5 p-4 bg-white rounded-2xl border border-transparent hover:border-[#28963D]/20 hover:shadow-xl hover:shadow-green-900/5 transition-all duration-300">
                <div class="w-16 h-16 rounded-xl <?php echo $s['color']; ?> flex items-center justify-center transition-transform group-hover:scale-110 shadow-sm">
                    <i data-lucide="<?php echo $s['icon']; ?>" class="w-8 h-8"></i>
                </div>
                <h3 class="font-bold text-gray-800 text-lg group-hover:text-[#28963D] transition-colors"><?php echo $s['title']; ?></h3>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="flex justify-center relative z-10 py-5 md:py-0">
            <div class="relative group">
                <div class="absolute -inset-4 border-2 border-dashed border-[#28963D] rounded-full animate-[spin_10s_linear_infinite]"></div>
                
                <div class="w-64 h-64 rounded-full border-[12px] border-white bg-[#0f172a] shadow-2xl flex items-center justify-center overflow-hidden">
                    <div class="text-center text-white p-6">
                        <div class="text-xs font-bold tracking-[0.4em] text-[#28963D] uppercase mb-2">Expertise</div>
                        <h3 class="text-2xl font-black leading-tight">CORE<br>SERVICES</h3>
                        <div class="w-8 h-1 bg-[#28963D] mx-auto mt-4 rounded-full"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-12 z-10">
            <?php foreach($right_services as $s): ?>
            <div class="group flex flex-row-reverse md:flex-row items-center gap-5 p-4 bg-white rounded-2xl border border-transparent hover:border-[#28963D]/20 hover:shadow-xl hover:shadow-green-900/5 transition-all duration-300 text-right md:text-left">
                <div class="w-16 h-16 rounded-xl <?php echo $s['color']; ?> flex items-center justify-center transition-transform group-hover:scale-110 shadow-sm">
                    <i data-lucide="<?php echo $s['icon']; ?>" class="w-8 h-8"></i>
                </div>
                <h3 class="font-bold text-gray-800 text-lg group-hover:text-[#28963D] transition-colors"><?php echo $s['title']; ?></h3>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
  lucide.createIcons();
</script>