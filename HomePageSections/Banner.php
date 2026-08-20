<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Holistic Technology LLP - Industrial Automation Solutions</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <style>
        
        .swiper-pagination-bullet {
            background: rgba(255, 255, 255, 0.4) !important;
            width: 10px;
            height: 10px;
            opacity: 1 !important;
        }
        .swiper-pagination-bullet-active {
            background: #00f2fe !important; 
            width: 30px !important;
            border-radius: 6px !important;
            transition: all 0.4s ease;
            box-shadow: 0 0 10px rgba(0, 242, 254, 0.8);
        }
        .swiper-button-next::after, .swiper-button-prev::after {
            font-size: 22px !important;
            font-weight: bold;
        }
        
        .swiper-button-next, .swiper-button-prev {
            color: #00f2fe !important;
            transition: all 0.3s ease;
        }
        .swiper-button-next:hover, .swiper-button-prev:hover {
            text-shadow: 0 0 8px rgba(0, 242, 254, 0.8);
        }
    </style>
</head>

<body class="font-sans bg-gray-950 text-white">

<!-- ================= Banner Section START ================= -->
<div class="swiper mySwiper w-full h-[90vh] relative overflow-hidden">
    <div class="swiper-wrapper">

        <!-- Slide 1: Industrial Automation Solutions -->
        <div class="swiper-slide relative overflow-hidden">
            <!-- No Blur - Crystal Clear Background Image with Smooth Zoom Effect -->
            <img
                src="/Image\Banner\1.jpg"
                alt="Industrial Automation Solutions"
                class="w-full h-[90vh] object-cover scale-100 transition-transform duration-[4500ms] ease-out"
            >
            <!-- Heavy Overlay for High Contrast Text Visibility -->
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-black/80 flex items-center justify-center p-4">
                <!-- Highlighted Content Card with Cyber-Tech Border -->
                <div class="text-center max-w-4xl mx-auto bg-black/60 backdrop-blur-md border-t-2 border-b-2 border-cyan-500/50 px-6 py-10 md:p-14 rounded-3xl shadow-[0_0_40px_rgba(0,242,254,0.15)]">
                    <h1 class="text-4xl md:text-6xl font-black mb-5 text-white tracking-wide uppercase drop-shadow-[0_4px_12px_rgba(0,0,0,1)]">
                        Industrial <span class="text-cyan-400 drop-shadow-[0_0_15px_rgba(6,182,212,0.6)]">Automation</span> Solutions
                    </h1>
                    <p class="text-lg md:text-2xl text-gray-200 font-medium max-w-2xl mx-auto leading-relaxed drop-shadow-md">
                        Transforming manufacturing with smart, efficient, and future-ready turnkey automation systems.
                    </p>
                </div>
            </div>
        </div>

        <!-- Slide 2: Robotics & Cobot Integration -->
        <div class="swiper-slide relative overflow-hidden">
            <img
                src="/Image\Banner\2.jpg"
                alt="Robotics & Cobot Integration"
                class="w-full h-[90vh] object-cover scale-100 transition-transform duration-[4500ms] ease-out"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-black/80 flex items-center justify-center p-4">
                <!-- Highlighted Content Card with Robotics Neon Accent -->
                <div class="text-center max-w-4xl mx-auto bg-black/60 backdrop-blur-md border-t-2 border-b-2 border-purple-500/50 px-6 py-10 md:p-14 rounded-3xl shadow-[0_0_40px_rgba(168,85,247,0.15)]">
                    <h1 class="text-4xl md:text-6xl font-black mb-5 text-white tracking-wide uppercase drop-shadow-[0_4px_12px_rgba(0,0,0,1)]">
                        Robotics & <span class="text-purple-400 drop-shadow-[0_0_15px_rgba(168,85,247,0.6)]">Cobot</span> Integration
                    </h1>
                    <p class="text-lg md:text-2xl text-gray-200 font-medium max-w-2xl mx-auto leading-relaxed drop-shadow-md">
                        Empowering workforce safety and maximizing throughput with cutting-edge collaborative robot workflows.
                    </p>
                </div>
            </div>
        </div>

        <!-- Slide 3: Special Purpose Machines (SPM) -->
        <div class="swiper-slide relative overflow-hidden">
            <img
                src="/Image\Banner\3.jpg"
                alt="Special Purpose Machines"
                class="w-full h-[90vh] object-cover scale-100 transition-transform duration-[4500ms] ease-out"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-black/80 flex items-center justify-center p-4">
                <!-- Highlighted Content Card with Engineering Yellow Accent -->
                <div class="text-center max-w-4xl mx-auto bg-black/60 backdrop-blur-md border-t-2 border-b-2 border-amber-500/50 px-6 py-10 md:p-14 rounded-3xl shadow-[0_0_40px_rgba(245,158,11,0.15)]">
                    <h1 class="text-4xl md:text-6xl font-black mb-5 text-white tracking-wide uppercase drop-shadow-[0_4px_12px_rgba(0,0,0,1)]">
                        Special Purpose <span class="text-amber-400 drop-shadow-[0_0_15px_rgba(245,158,11,0.6)]">Machines (SPM)</span>
                    </h1>
                    <p class="text-lg md:text-2xl text-gray-200 font-medium max-w-2xl mx-auto leading-relaxed drop-shadow-md">
                        Custom-engineered machinery tailored precisely to solve your unique production bottlenecks.
                    </p>
                </div>
            </div>
        </div>

        <!-- Slide 4: Assembly Line Automation -->
        <div class="swiper-slide relative overflow-hidden">
            <img
                src="/Image\Banner\4.jpg"
                alt="Assembly Line Automation"
                class="w-full h-[90vh] object-cover scale-100 transition-transform duration-[4500ms] ease-out"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-black/80 flex items-center justify-center p-4">
                <!-- Highlighted Content Card with High-Visibility Emerald Accent -->
                <div class="text-center max-w-4xl mx-auto bg-black/60 backdrop-blur-md border-t-2 border-b-2 border-emerald-500/50 px-6 py-10 md:p-14 rounded-3xl shadow-[0_0_40px_rgba(16,185,129,0.15)]">
                    <h1 class="text-4xl md:text-6xl font-black mb-5 text-white tracking-wide uppercase drop-shadow-[0_4px_12px_rgba(0,0,0,1)]">
                        Assembly Line <span class="text-emerald-400 drop-shadow-[0_0_15px_rgba(16,185,129,0.6)]">Automation</span>
                    </h1>
                    <p class="text-lg md:text-2xl text-gray-200 font-medium max-w-2xl mx-auto leading-relaxed drop-shadow-md">
                        Optimized, high-speed layout design and synchronized indexing for flawless product assembly.
                    </p>
                </div>
            </div>
        </div>

    </div>

    <!-- Navigation Arrows -->
    <div class="swiper-button-next hidden md:flex"></div>
    <div class="swiper-button-prev hidden md:flex"></div>

    <!-- Pagination -->
    <div class="swiper-pagination"></div>
</div>
<!-- ================= Banner Section END ================= -->

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
var swiper = new Swiper(".mySwiper", {
    loop: true,
    effect: "fade", 
    fadeEffect: {
        crossFade: true
    },
    autoplay: {
        delay: 5000,
        disableOnInteraction: false,
    },
    speed: 1400, 
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
    on: {
        slideChangeTransitionStart: function () {
            let activeSlideImg = this.slides[this.activeIndex].querySelector('img');
            if(activeSlideImg) {
                activeSlideImg.style.transform = 'scale(1.08)';
            }
        },
        slideChangeTransitionEnd: function () {
            let previousSlideImg = this.slides[this.previousIndex].querySelector('img');
            if(previousSlideImg) {
                previousSlideImg.style.transform = 'scale(1.0)';
            }
        }
    }
});
</script>

</body>
</html>