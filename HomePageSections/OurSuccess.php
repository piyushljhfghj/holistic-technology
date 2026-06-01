<section class="relative py-10 bg-[#28963D] overflow-hidden">
    
    <div class="absolute top-0 -left-20 w-72 h-72 bg-[#d9f99d] opacity-20 rounded-full blur-[100px]"></div>
    <div class="absolute bottom-0 -right-20 w-80 h-80 bg-[#28963D] opacity-10 rounded-full blur-[120px]"></div>

    <div class="container mx-auto px-6 relative z-10">
        
        <div class="text-center mb-10">
            <h2 class="text-3xl md:text-4xl font-bold text-[#ffffff]">
                Our Success & Achievements</span>
            </h2>
            <div class="w-16 h-1 bg-[#28963D] mx-auto mt-4 rounded-full"></div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">

        <?php
        $stats = [
            ['icon' => 'fa-globe', 'num' => '175', 'label' => 'Digital Marketing'],
            ['icon' => 'fa-search', 'num' => '197', 'label' => 'SEO Projects'],
            ['icon' => 'fa-laptop-code', 'num' => '869', 'label' => 'Web Development'],
            ['icon' => 'fa-users', 'num' => '359', 'label' => 'Happy Clients'],
        ];

        foreach ($stats as $s):
        ?>

            <div class="group p-8 bg-white border border-gray-100 rounded-[2rem] text-center shadow-sm hover:shadow-xl hover:shadow-green-100 transition-all duration-500 hover:-translate-y-2">
                
                <div class="w-16 h-16 mx-auto mb-6 flex items-center justify-center rounded-2xl bg-[#f0fdf4] text-[#28963D] group-hover:bg-[#28963D] group-hover:text-white transition-all duration-300">
                    <i class="fas <?php echo $s['icon']; ?> text-3xl"></i>
                </div>

                <div class="text-4xl md:text-4xl font-black text-[#102a43] mb-2 tracking-tighter">
                    <span class="counter" data-target="<?php echo $s['num']; ?>">0</span><span class="text-[#28963D]">+</span>
                </div>

                <p class="text-gray-500 font-bold text-xs uppercase tracking-widest">
                    <?php echo $s['label']; ?>
                </p>
                
            </div>

        <?php endforeach; ?>

        </div>
    </div>
</section>

<script>
    const counters = document.querySelectorAll('.counter');
    const speed = 200; // Animation speed

    const startCounters = (entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = +counter.getAttribute('data-target');
                
                let count = 0;
                const increment = target / speed;

                const updateCount = () => {
                    if (count < target) {
                        count += increment;
                        counter.innerText = Math.ceil(count);
                        setTimeout(updateCount, 15);
                    } else {
                        counter.innerText = target;
                    }
                };
                updateCount();
                observer.unobserve(counter); // 
            }
        });
    };

    const observer = new IntersectionObserver(startCounters, { threshold: 0.5 });
    counters.forEach(counter => observer.observe(counter));
</script>