<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<section class="bg-slate-50 py-16 sm:py-20 px-4 sm:px-8 font-sans">
    <div class="max-w-3xl mx-auto text-center mb-12">
        <span class="text-xs font-bold uppercase tracking-widest text-[#0ea5e9] block mb-2">Our Machine Lineup</span>
        <h2 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tight">
            Swipe Through Our <span class="text-[#0ea5e9]">Products</span>
        </h2>
        <p class="text-slate-600 mt-4 text-base md:text-lg">
            Every machine below is a real engineering render from our design team. Swipe the photo itself to see every angle we have.
        </p>
    </div>

    <div class="max-w-xl mx-auto">
        <div class="swiper productsSwiper rounded-[2rem] overflow-hidden shadow-2xl bg-white border border-slate-200">
            <div class="swiper-wrapper">

                <?php
                // [folder, hero filename, name, description] - hero shows first within that product's own photo gallery
                $products = [
                    ['assembly-table', 'Screenshot 2026-07-26 061252.png', 'Assembly Table', 'A dedicated workstation setup for manual and semi-automatic assembly operations.'],
                    ['automatic-drilling-and-tapping-machine', 'Render_2_Post.jpg', 'Automatic Drilling & Tapping Machine', 'Multi-spindle rotary machine engineered for high-precision drilling and tapping.'],
                    ['belt-conveyor-small', 'Screenshot 2026-07-26 061057.png', 'Belt Conveyor', 'Compact belt conveyor for smooth product transfer between process stations.'],
                    ['cooling-conveyor', 'Screenshot 2026-07-26 062213.png', 'Cooling Conveyor', 'Fan-assisted cooling conveyor for controlled part cool-down after processing.'],
                    ['gantry-system', 'Screenshot 2026-07-26 064720.png', 'Robotic Gantry System', 'Overhead gantry-mounted robotic arm for pick-and-place and transfer automation.'],
                    ['heat-staking-machine', 'Screenshot 2026-07-26 070935.png', 'Heat Staking Machine', 'Enclosed heat staking station for secure thermal joining of plastic components.'],
                    ['modular-conveyor', 'Screenshot 2026-07-26 071145.png', 'Modular Conveyor', 'Modular belt conveyor platform built for flexible line layouts.'],
                    ['unlabeled', 'Screenshot 2026-07-26 060115.png', 'Pneumatic Press Station', 'Guarded pneumatic press station with multi-point tooling and control panel.'],
                    ['pallet-conveyor', 'Screenshot 2026-07-26 065051.png', 'Pallet Conveyor', 'Pallet-based conveyor system for carrying fixtures and work-in-progress.'],
                    ['retractable-conveyor', 'Screenshot 2026-07-26 061849.png', 'Retractable Conveyor', 'Retractable conveyor section for flexible access and line reconfiguration.'],
                    ['roller-conveyor', 'Screenshot 2026-07-26 063608.png', 'Roller Conveyor', 'Gravity and powered roller conveyor for heavy-duty material transfer.'],
                    ['screw-tightening-spm', 'Screenshot 2026-07-26 062804.png', 'Screw Tightening Machine', 'Automated multi-spindle screw tightening station with torque control.'],
                    ['vertical-conveyor', 'Screenshot 2026-07-26 070653.png', 'Vertical Conveyor', 'Vertical conveyor for elevating product between different line levels.'],
                    ['assembly-line-conveyor', '1.jpeg', 'Assembly Line Conveyor', 'Installed belt-driven assembly line conveyor with integrated control panel, built and deployed on a live production floor.'],
                    ['robotics-cnc-tending-machine', '1.jpeg', 'Robotics CNC Tending Machine', 'Six-axis robotic arm engineered for automatic load and unload tending of twin CNC turning centers.'],
                ];

                $productImagesDir = __DIR__ . '/../Image/Products/';

                foreach ($products as $product):
                    $folder = $product[0];
                    $hero = $product[1];
                    $name = $product[2];
                    $desc = $product[3];
                    $slug = trim(preg_replace('/-+/', '-', preg_replace('/[^a-z0-9]+/i', '-', strtolower($name))), '-');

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
                <div class="swiper-slide" data-slug="<?php echo htmlspecialchars($slug, ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="relative">
                        <div class="product-gallery swiper-no-swiping flex overflow-x-auto snap-x snap-mandatory scroll-smooth">
                            <?php foreach ($files as $file): ?>
                            <div class="gallery-frame shrink-0 w-full aspect-square flex items-center justify-center bg-slate-50 p-6 snap-center">
                                <img src="<?php echo htmlspecialchars('/Image/Products/' . rawurlencode($folder) . '/' . rawurlencode($file), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" class="max-w-full max-h-full object-contain">
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <?php if (count($files) > 1): ?>
                        <button type="button" class="gallery-nav gallery-prev swiper-no-swiping" aria-label="Previous photo"><i class="fas fa-chevron-left"></i></button>
                        <button type="button" class="gallery-nav gallery-next swiper-no-swiping" aria-label="Next photo"><i class="fas fa-chevron-right"></i></button>
                        <div class="gallery-dots swiper-no-swiping">
                            <?php foreach ($files as $i => $file): ?>
                            <span class="gallery-dot<?php echo $i === 0 ? ' is-active' : ''; ?>" data-index="<?php echo (int)$i; ?>"></span>
                            <?php endforeach; ?>
                        </div>
                        <span class="gallery-count"><?php echo count($files); ?> photos</span>
                        <?php endif; ?>
                    </div>
                    <div class="p-6 text-center border-t border-slate-100">
                        <h3 class="text-xl font-bold text-slate-900"><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p class="text-sm text-slate-500 mt-2 leading-relaxed"><?php echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>

            <div class="products-button-next"></div>
            <div class="products-button-prev"></div>
            <div class="products-pagination"></div>
        </div>

        <p class="text-center text-sm text-slate-400 mt-6">Swipe the photo for more angles of the same machine, or use the outer arrows to browse all <?php echo count($products); ?> machines.</p>

        <div class="text-center mt-10">
            <a href="/ContactUsPage/ContactUsFiles.php?subject=Product%20Enquiry#contact-form" class="inline-flex px-7 py-4 rounded-xl bg-[#0ea5e9] text-white font-bold hover:bg-[#0180be] transition">Enquire About A Product</a>
        </div>
    </div>
</section>

<style>
.product-gallery {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
.product-gallery::-webkit-scrollbar {
    display: none;
}
.gallery-nav {
    position: absolute;
    top: 45%;
    transform: translateY(-50%);
    z-index: 10;
    width: 34px;
    height: 34px;
    border-radius: 999px;
    background: rgba(2, 27, 93, 0.55);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    cursor: pointer;
    border: none;
}
.gallery-nav:hover { background: rgba(2, 27, 93, 0.8); }
.gallery-prev { left: 10px; }
.gallery-next { right: 10px; }
.gallery-dots {
    position: absolute;
    bottom: 10px;
    left: 0;
    right: 0;
    display: flex;
    justify-content: center;
    gap: 5px;
    z-index: 10;
}
.gallery-dot {
    width: 6px;
    height: 6px;
    border-radius: 999px;
    background: rgba(2, 27, 93, 0.25);
    cursor: pointer;
    transition: all 0.25s ease;
}
.gallery-dot.is-active {
    background: #0ea5e9;
    width: 16px;
}
.gallery-count {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 10;
    background: rgba(2, 27, 93, 0.55);
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.05em;
    padding: 3px 8px;
    border-radius: 999px;
}

.productsSwiper .products-pagination {
    position: relative;
    display: flex;
    justify-content: center;
    gap: 8px;
    padding: 14px 0;
    background: #fff;
}
.productsSwiper .products-pagination .swiper-pagination-bullet {
    background: rgba(2, 27, 93, 0.2);
    width: 8px;
    height: 8px;
    opacity: 1;
    border-radius: 999px;
    transition: all 0.3s ease;
}
.productsSwiper .products-pagination .swiper-pagination-bullet-active {
    background: #0ea5e9;
    width: 22px;
}
.productsSwiper .products-button-next,
.productsSwiper .products-button-prev {
    position: absolute;
    top: 42%;
    transform: translateY(-50%);
    z-index: 10;
    width: 40px;
    height: 40px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.85);
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    color: #021b5d;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background 0.3s ease;
}
.productsSwiper .products-button-next:hover,
.productsSwiper .products-button-prev:hover {
    background: #fff;
}
.productsSwiper .products-button-next { right: 14px; }
.productsSwiper .products-button-prev { left: 14px; }
.productsSwiper .products-button-next::after,
.productsSwiper .products-button-prev::after {
    font-family: 'swiper-icons';
    font-size: 16px;
}
</style>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
var productsSwiper = new Swiper(".productsSwiper", {
    loop: true,
    speed: 500,
    navigation: {
        nextEl: ".products-button-next",
        prevEl: ".products-button-prev",
    },
    pagination: {
        el: ".products-pagination",
        clickable: true,
    },
});

function jumpToProductSlug(slug) {
    if (!slug) return;
    var slides = document.querySelectorAll('.productsSwiper .swiper-slide[data-slug]:not(.swiper-slide-duplicate)');
    for (var i = 0; i < slides.length; i++) {
        if (slides[i].getAttribute('data-slug') === slug) {
            productsSwiper.slideToLoop(i, 0);
            break;
        }
    }
}

if (window.location.hash) {
    jumpToProductSlug(window.location.hash.replace('#', ''));
}

// Per-product photo gallery: independent horizontal swipe/scroll with dots + arrows
document.querySelectorAll('.product-gallery').forEach(function (gallery) {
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
