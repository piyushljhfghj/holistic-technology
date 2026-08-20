<section id="featured-projects" class="bg-slate-50 text-slate-900 py-24 px-6 sm:px-12 lg:px-24 font-sans scroll-mt-28">
    <div class="max-w-7xl mx-auto">

        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
            <div class="max-w-xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-[#0ea5e9]/10 border border-[#0ea5e9]/20 rounded-full text-xs font-semibold text-[#0180be] mb-4 tracking-wider uppercase">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#0ea5e9] animate-pulse"></span> Case Studies
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900">
                    Featured Projects
                </h2>
                <div class="h-1 w-16 bg-[#0ea5e9] mt-4 rounded-full"></div>
            </div>
            <p class="text-slate-600 text-sm max-w-sm leading-relaxed">
                Real machines built and delivered by our engineering team &mdash; a look at the automation systems we design for tier-1 industries. Swipe each photo for more angles.
            </p>
        </div>

        <!-- Projects Grid Layout -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            $featuredProducts = [
                ['screw-tightening-spm', 'Screenshot 2026-07-26 062804.png', 'ASSEMBLY / FASTENING', 'Screw Tightening Machine', 'Automated multi-spindle screw tightening station with closed-loop torque control, angle monitoring, and real-time fastening data logging.'],
                ['automatic-drilling-and-tapping-machine', 'Render_2_Post.jpg', 'PRECISION MACHINING', 'Automatic Drilling & Tapping Machine', 'Multi-axis CNC-driven machine engineered for high-precision drilling and tapping with automatic tool changeover and consistent thread quality.'],
                ['gantry-system', 'Screenshot 2026-07-26 064720.png', 'ROBOTICS', 'Robotic Gantry System', 'Overhead gantry-mounted robotic arm engineered for high-speed pick-and-place and part transfer automation.'],
                ['heat-staking-machine', 'Screenshot 2026-07-26 070935.png', 'PLASTICS JOINING', 'Heat Staking Machine', 'Enclosed heat staking station for secure, repeatable thermal joining of plastic components.'],
                ['assembly-table', 'Screenshot 2026-07-26 061252.png', 'MANUAL ASSEMBLY', 'Assembly Table', 'Purpose-built workstation for manual and semi-automatic assembly operations on the shop floor.'],
                ['modular-conveyor', 'Screenshot 2026-07-26 071145.png', 'MATERIAL MOVEMENT', 'Modular Conveyor', 'Modular belt conveyor platform built for flexible line layouts and quick reconfiguration.'],
                ['pallet-conveyor', 'Screenshot 2026-07-26 065051.png', 'MATERIAL MOVEMENT', 'Pallet Conveyor', 'Pallet-based conveyor system for carrying fixtures and work-in-progress between stations.'],
                ['roller-conveyor', 'Screenshot 2026-07-26 063608.png', 'MATERIAL MOVEMENT', 'Roller Conveyor', 'Gravity and powered roller conveyor engineered for heavy-duty material transfer.'],
                ['retractable-conveyor', 'Screenshot 2026-07-26 061849.png', 'MATERIAL MOVEMENT', 'Retractable Conveyor', 'Retractable conveyor section that gives operators flexible access and easy line reconfiguration.'],
            ];

            $productImagesDir = __DIR__ . '/../Image/Products/';

            foreach ($featuredProducts as $item):
                $folder = $item[0];
                $hero = $item[1];
                $tag = $item[2];
                $title = $item[3];
                $desc = $item[4];

                $files = glob($productImagesDir . $folder . '/*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE) ?: [];
                $files = array_map('basename', $files);
                natsort($files);
                $files = array_values($files);

                $heroIndex = array_search($hero, $files, true);
                if ($heroIndex !== false && $heroIndex !== 0) {
                    array_splice($files, $heroIndex, 1);
                    array_unshift($files, $hero);
                } elseif (empty($files)) {
                    $files = [$hero];
                }
            ?>
            <div class="group relative bg-white rounded-2xl border border-slate-200/80 hover:border-[#0ea5e9]/40 hover:shadow-xl hover:shadow-[#0ea5e9]/5 transition-all duration-300 flex flex-col overflow-hidden">
                <div class="relative h-48 border-b border-slate-100">
                    <div class="product-gallery flex overflow-x-auto snap-x snap-mandatory scroll-smooth h-full">
                        <?php foreach ($files as $file): ?>
                        <div class="gallery-frame shrink-0 w-full h-full flex items-center justify-center bg-slate-50 p-4 snap-center">
                            <img src="<?php echo htmlspecialchars('/Image/Products/' . rawurlencode($folder) . '/' . rawurlencode($file), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>" class="max-w-full max-h-full object-contain group-hover:scale-105 transition-transform duration-300">
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if (count($files) > 1): ?>
                    <button type="button" class="gallery-nav gallery-prev" aria-label="Previous photo"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" class="gallery-nav gallery-next" aria-label="Next photo"><i class="fas fa-chevron-right"></i></button>
                    <div class="gallery-dots">
                        <?php foreach ($files as $i => $file): ?>
                        <span class="gallery-dot<?php echo $i === 0 ? ' is-active' : ''; ?>" data-index="<?php echo (int)$i; ?>"></span>
                        <?php endforeach; ?>
                    </div>
                    <span class="gallery-count"><?php echo count($files); ?> photos</span>
                    <?php endif; ?>
                </div>
                <div class="p-8 flex flex-col flex-1 justify-between">
                    <div>
                        <span class="text-xs font-mono text-slate-400 font-semibold tracking-wider"><?php echo htmlspecialchars($tag, ENT_QUOTES, 'UTF-8'); ?></span>
                        <h3 class="text-2xl font-bold tracking-tight text-slate-800 group-hover:text-slate-900 transition-colors mt-2">
                            <?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>
                        </h3>
                        <p class="text-slate-500 text-sm mt-3 leading-relaxed">
                            <?php echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                    </div>
                </div>
                <div class="absolute bottom-0 left-0 w-0 h-[4px] bg-gradient-to-r from-[#0a52be] to-[#0ea5e9] group-hover:w-full transition-all duration-500 rounded-b-2xl"></div>
            </div>
            <?php endforeach; ?>

        </div>

        <div class="text-center mt-14">
            <a href="/ProductsPage/ProductsFile.php" class="inline-flex px-7 py-4 rounded-xl bg-[#0B1B3D] text-white font-bold hover:bg-[#0180be] transition">View All Products</a>
        </div>
    </div>
</section>

<style>
#featured-projects .product-gallery {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
#featured-projects .product-gallery::-webkit-scrollbar {
    display: none;
}
#featured-projects .gallery-nav {
    position: absolute;
    top: 45%;
    transform: translateY(-50%);
    z-index: 10;
    width: 30px;
    height: 30px;
    border-radius: 999px;
    background: rgba(2, 27, 93, 0.55);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    cursor: pointer;
    border: none;
}
#featured-projects .gallery-nav:hover { background: rgba(2, 27, 93, 0.8); }
#featured-projects .gallery-prev { left: 8px; }
#featured-projects .gallery-next { right: 8px; }
#featured-projects .gallery-dots {
    position: absolute;
    bottom: 8px;
    left: 0;
    right: 0;
    display: flex;
    justify-content: center;
    gap: 4px;
    z-index: 10;
}
#featured-projects .gallery-dot {
    width: 5px;
    height: 5px;
    border-radius: 999px;
    background: rgba(2, 27, 93, 0.25);
    transition: all 0.25s ease;
}
#featured-projects .gallery-dot.is-active {
    background: #0ea5e9;
    width: 14px;
}
#featured-projects .gallery-count {
    position: absolute;
    top: 8px;
    right: 8px;
    z-index: 10;
    background: rgba(2, 27, 93, 0.55);
    color: #fff;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 0.05em;
    padding: 2px 7px;
    border-radius: 999px;
}
</style>

<script>
document.querySelectorAll('#featured-projects .product-gallery').forEach(function (gallery) {
    var wrapper = gallery.closest('.relative');
    var dots = wrapper.querySelectorAll('.gallery-dot');
    var prevBtn = wrapper.querySelector('.gallery-prev');
    var nextBtn = wrapper.querySelector('.gallery-next');
    var frameCount = gallery.querySelectorAll('.gallery-frame').length;

    function goTo(index) {
        index = Math.max(0, Math.min(index, frameCount - 1));
        gallery.scrollTo({ left: index * gallery.clientWidth, behavior: 'smooth' });
    }

    function currentIndex() {
        return Math.round(gallery.scrollLeft / gallery.clientWidth);
    }

    dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
            goTo(parseInt(dot.getAttribute('data-index'), 10));
        });
    });

    if (prevBtn) prevBtn.addEventListener('click', function () { goTo(currentIndex() - 1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { goTo(currentIndex() + 1); });

    var scrollTimeout;
    gallery.addEventListener('scroll', function () {
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(function () {
            var active = currentIndex();
            dots.forEach(function (dot, i) {
                dot.classList.toggle('is-active', i === active);
            });
        }, 80);
    });
});
</script>
