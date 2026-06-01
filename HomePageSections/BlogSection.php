<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<section class="py-10 bg-[#f8fafc] overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">

        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
            <div class="max-w-2xl">
                <h2 class="text-4xl md:text-4xl font-black text-[#102a43] tracking-tight">
                    Our Latest <span class="text-[#28963D]">Insights</span>
                </h2>
                <p class="mt-4 text-gray-500 text-lg">
                    Explore valuable ideas, industry trends, and expert tips designed to help your business stay competitive, grow faster, and succeed online.
                </p>
            </div>
            <div class="flex gap-3">
                <button class="blog-prev bg-white border border-gray-200 text-[#102a43] w-12 h-12 rounded-full flex items-center justify-center hover:bg-[#28963D] hover:text-white transition-all shadow-sm">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="blog-next bg-white border border-gray-200 text-[#102a43] w-12 h-12 rounded-full flex items-center justify-center hover:bg-[#28963D] hover:text-white transition-all shadow-sm">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>

        <div class="swiper blogSwiper">
            <div class="swiper-wrapper">

                <?php
                $blogs = [
                    ['img' => 'https://images.unsplash.com/photo-1551434678-e076c223a692', 'tag' => 'Marketing', 'title' => 'Digital Marketing Trends 2024', 'desc' => 'Learn the latest strategies to improve your online visibility.'],
                    ['img' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d', 'tag' => 'SEO', 'title' => 'Advanced SEO Optimization Tips', 'desc' => 'Discover practical SEO techniques that help your website rank higher.'],
                    ['img' => 'https://images.unsplash.com/photo-1552664730-d307ca884978', 'tag' => 'Social', 'title' => 'Mastering Social Media Engagement', 'desc' => 'Explore strategies to engage your audience and grow your brand.'],
                    ['img' => 'https://images.unsplash.com/photo-1492724441997-5dc865305da7', 'tag' => 'Content', 'title' => 'Quality Content Marketing Guide', 'desc' => 'Understand how quality content builds long-term customer trust.'],
                ];

                foreach ($blogs as $b):
                ?>

                <div class="swiper-slide">
                    <div class="group bg-white rounded-[2rem] overflow-hidden border border-gray-100 shadow-sm hover:shadow-2xl hover:shadow-green-100/50 transition-all duration-500 h-full flex flex-col">
                        <div class="relative overflow-hidden h-60">
                            <div class="absolute top-4 left-4 z-10">
                                <span class="bg-[#28963D] text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full shadow-lg">
                                    <?php echo $b['tag']; ?>
                                </span>
                            </div>
                            <img src="<?php echo $b['img']; ?>" class="w-full h-full object-cover transform transition duration-700 group-hover:scale-110">
                        </div>

                        <div class="p-8 flex flex-col flex-grow">
                            <h3 class="text-xl font-bold text-[#102a43] group-hover:text-[#28963D] transition-colors line-clamp-2">
                                <?php echo $b['title']; ?>
                            </h3>
                            <p class="mt-4 text-gray-500 text-sm leading-relaxed line-clamp-3">
                                <?php echo $b['desc']; ?>
                            </p>
                            
                            <div class="mt-auto pt-6 flex items-center justify-between">
                                <a href="#" class="text-[#28963D] font-bold text-sm flex items-center group/btn">
                                    Read Article 
                                    <span class="ml-2 transform group-hover/btn:translate-x-1 transition-transform">→</span>
                                </a>
                                <span class="text-gray-300 text-xs">5 min read</span>
                            </div>
                        </div>
                    </div>
                </div>

                <?php endforeach; ?>

            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    var swiper = new Swiper(".blogSwiper", {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        navigation: {
            nextEl: ".blog-next",
            prevEl: ".blog-prev",
        },
        breakpoints: {
            640: { slidesPerView: 2 },
            1024: { slidesPerView: 3 },
        },
    });
</script>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>