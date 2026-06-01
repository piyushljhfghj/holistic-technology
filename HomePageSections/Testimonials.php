<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<section class="py-10 bg-[#fcfdfc] overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-4">
            <h2 class="text-4xl md:text-4xl font-black text-[#102a43] tracking-tight">
                What Our <span class="text-[#28963D]">Clients Say</span>
            </h2>
            <div class="w-16 h-1 bg-[#28963D] mx-auto mt-4 rounded-full"></div>
        </div>

        <div class="swiper testimonialSwiper pb-2">
            <div class="swiper-wrapper">

                <?php
                $testimonials = [
                    [
                        'name' => 'Rahul Sharma',
                        'role' => 'Business Owner',
                        'img' => 'https://randomuser.me/api/portraits/men/32.jpg',
                        'text' => 'The team delivered digital marketing results. Our website traffic and leads increased significantly within a short time.'
                    ],
                    [
                        'name' => 'Priya Verma',
                        'role' => 'Marketing Manager',
                        'img' => 'https://randomuser.me/api/portraits/women/44.jpg',
                        'text' => 'Their web development service was outstanding. The website design is modern, fast, and user-friendly. Highly recommended.'
                    ],
                    [
                        'name' => 'Amit Gupta',
                        'role' => 'Startup Founder',
                        'img' => 'https://randomuser.me/api/portraits/men/55.jpg',
                        'text' => 'Professional team with great support. Their SEO strategies helped us rank higher on Google and attract more customers.'
                    ],
                    [
                        'name' => 'Sonia Khan',
                        'role' => 'E-commerce Head',
                        'img' => 'https://randomuser.me/api/portraits/women/65.jpg',
                        'text' => 'Amazing experience! They understood our brand vision perfectly and executed a campaign that doubled our sales.'
                    ]
                ];

                foreach ($testimonials as $t):
                ?>

                <div class="swiper-slide">
                    <div class="bg-white p-8 rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-xl hover:shadow-green-100/50 transition-all duration-500 h-full flex flex-col justify-between mb-4">
                        
                        <div>
                            <div class="flex justify-between items-start mb-6">
                                <div class="flex text-[#28963D] text-sm">
                                    ★ ★ ★ ★ ★
                                </div>
                                <i class="fas fa-quote-right text-3xl text-[#d9f99d] opacity-50"></i>
                            </div>

                            <p class="text-gray-600 italic leading-relaxed mb-8">
                                "<?php echo $t['text']; ?>"
                            </p>
                        </div>

                        <div class="flex items-center gap-4 border-t border-gray-50 pt-6">
                            <div class="relative">
                                <div class="absolute inset-0 bg-[#28963D] rounded-full blur-sm opacity-20"></div>
                                <img src="<?php echo $t['img']; ?>" class="relative w-14 h-14 rounded-full border-2 border-white shadow-sm object-cover">
                            </div>
                            <div>
                                <h4 class="font-bold text-[#102a43] text-lg"><?php echo $t['name']; ?></h4>
                                <p class="text-xs font-bold text-[#28963D] uppercase tracking-widest"><?php echo $t['role']; ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php endforeach; ?>

            </div>

            <div class="swiper-pagination"></div>
        </div>

    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    var swiper = new Swiper(".testimonialSwiper", {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 3000, // 3 seconds mein slide change hogi
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        breakpoints: {
            640: {
                slidesPerView: 2,
            },
            1024: {
                slidesPerView: 3,
            },
        },
    });
</script>

<style>
    /* Custom Green Pagination Dots */
    .swiper-pagination-bullet-active {
        background: #28963D !important;
        width: 25px !important;
        border-radius: 10px !important;
    }
    .testimonialSwiper {
        padding: 20px 10px 50px 10px !important;
    }
</style>