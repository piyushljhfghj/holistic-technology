<section class="bg-slate-50 py-20 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-3xl mx-auto text-center mb-12">
        <span class="text-xs font-bold uppercase tracking-widest text-[#0ea5e9] block mb-2">What Drives Us</span>
        <h2 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tight">
            What Sets Us Apart &amp; <span class="text-[#0ea5e9]">Our Core Values</span>
        </h2>
        <p class="text-slate-600 mt-4 text-base md:text-lg">
            Swipe through to see what sets us apart, and the principles that guide everything we build.
        </p>
    </div>

    <div class="max-w-2xl mx-auto">
        <div class="swiper whyCoreSwiper rounded-[2rem] overflow-hidden shadow-2xl">
            <div class="swiper-wrapper">

                <!-- Slide 1: Why Choose Us -->
                <div class="swiper-slide bg-gradient-to-br from-[#021b5d] to-[#0ea5e9]">
                    <div class="px-6 py-12 sm:px-10 sm:py-14">
                        <h3 class="text-center text-2xl sm:text-3xl font-black text-white uppercase tracking-tight mb-10">
                            Why Choose <span class="text-cyan-300">Us?</span>
                        </h3>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-5 sm:gap-6">
                            <?php
                            $whyChooseUs = [
                                ['fa-dollar-sign', 'Affordable Cost'],
                                ['fa-award', 'High Quality'],
                                ['fa-users', 'Domain Expertise'],
                                ['fa-shield-halved', 'Robust Process'],
                                ['fa-headset', '24x7 User Support'],
                                ['fa-database', 'Data Security'],
                                ['fa-clock', 'Dedication to Work'],
                                ['fa-handshake', 'Responsibility & Reliable'],
                            ];
                            foreach ($whyChooseUs as $item):
                            ?>
                            <div class="flex flex-col items-center text-center gap-3">
                                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-white/15 backdrop-blur-sm border border-white/20 flex items-center justify-center text-white text-2xl">
                                    <i class="fas <?php echo $item[0]; ?>"></i>
                                </div>
                                <span class="text-white text-xs sm:text-sm font-bold leading-snug"><?php echo htmlspecialchars($item[1], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Slide 2: Core Values -->
                <div class="swiper-slide bg-gradient-to-br from-[#0B1B3D] to-[#021b5d]">
                    <div class="px-6 py-12 sm:px-10 sm:py-14">
                        <h3 class="text-center text-2xl sm:text-3xl font-black text-white uppercase tracking-tight mb-10">
                            Core <span class="text-cyan-300">Value</span>
                        </h3>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-5 sm:gap-6">
                            <?php
                            $coreValues = [
                                ['fa-heart', 'Loyalty'],
                                ['fa-people-group', 'Teamwork'],
                                ['fa-clipboard-check', 'Accountability'],
                                ['fa-lightbulb', 'Innovation'],
                                ['fa-handshake-angle', 'Trust'],
                                ['fa-flag', 'Commitment'],
                                ['fa-star', 'Excellence'],
                                ['fa-palette', 'Creativity'],
                            ];
                            foreach ($coreValues as $index => $item):
                            ?>
                            <div class="flex flex-col items-center text-center gap-3">
                                <div class="relative w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center text-white text-2xl">
                                    <i class="fas <?php echo $item[0]; ?>"></i>
                                    <span class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-cyan-400 text-[#0B1B3D] text-[10px] font-black flex items-center justify-center"><?php echo $index + 1; ?></span>
                                </div>
                                <span class="text-white text-xs sm:text-sm font-bold leading-snug"><?php echo htmlspecialchars($item[1], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Navigation Arrows -->
            <div class="wc-button-next hidden md:flex"></div>
            <div class="wc-button-prev hidden md:flex"></div>

            <!-- Pagination -->
            <div class="wc-pagination"></div>
        </div>
    </div>
</section>

<style>
.whyCoreSwiper .wc-pagination {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 16px;
    z-index: 10;
    display: flex;
    justify-content: center;
    gap: 8px;
}
.whyCoreSwiper .wc-pagination .swiper-pagination-bullet {
    background: rgba(255, 255, 255, 0.4);
    width: 10px;
    height: 10px;
    opacity: 1;
    border-radius: 999px;
    transition: all 0.3s ease;
}
.whyCoreSwiper .wc-pagination .swiper-pagination-bullet-active {
    background: #22d3ee;
    width: 26px;
}
.whyCoreSwiper .wc-button-next,
.whyCoreSwiper .wc-button-prev {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 10;
    width: 40px;
    height: 40px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(4px);
    color: #fff;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background 0.3s ease;
}
.whyCoreSwiper .wc-button-next:hover,
.whyCoreSwiper .wc-button-prev:hover {
    background: rgba(255, 255, 255, 0.3);
}
.whyCoreSwiper .wc-button-next { right: 14px; }
.whyCoreSwiper .wc-button-prev { left: 14px; }
.whyCoreSwiper .wc-button-next::after,
.whyCoreSwiper .wc-button-prev::after {
    font-family: 'swiper-icons';
    font-size: 16px;
}
</style>

<script>
new Swiper(".whyCoreSwiper", {
    loop: true,
    autoplay: {
        delay: 4500,
        disableOnInteraction: false,
    },
    speed: 700,
    navigation: {
        nextEl: ".whyCoreSwiper .wc-button-next",
        prevEl: ".whyCoreSwiper .wc-button-prev",
    },
    pagination: {
        el: ".whyCoreSwiper .wc-pagination",
        clickable: true,
    },
});
</script>
