<section class="py-10 bg-gray-50 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-12">
            <p class="text-base uppercase tracking-widest text-gray-700 font-bold">
                OUR WORK
            </p>
            <h2 class="text-3xl md:text-4xl font-bold text-[#102a43] mt-4">
                Our Recent Portfolio
            </h2>
            <div class="w-16 h-1 bg-[#28963D] mx-auto mt-4"></div>
            <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
                Explore our latest projects that highlight our creativity, technical expertise, and commitment to delivering successful digital solutions for clients.
            </p>
        </div>

        <div class="flex flex-wrap justify-center gap-4 mb-6">
            <button class="filter-btn active px-7 py-2.5 bg-[#28963D] text-white rounded-full shadow-md transition-all duration-300" data-filter="all">
                All
            </button>
            <button class="filter-btn px-7 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-full hover:bg-[#28963D] hover:text-white hover:border-[#28963D] transition-all duration-300" data-filter="website">
                Website
            </button>
            <button class="filter-btn px-7 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-full hover:bg-[#28963D] hover:text-white hover:border-[#28963D] transition-all duration-300" data-filter="seo">
                SEO
            </button>
            <button class="filter-btn px-7 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-full hover:bg-[#28963D] hover:text-white hover:border-[#28963D] transition-all duration-300" data-filter="social">
                Social Media
            </button>
        </div>

        <div id="portfolio-grid" class="grid md:grid-cols-3 sm:grid-cols-2 gap-8">

            <div class="portfolio-item website group relative overflow-hidden rounded-2xl shadow-lg bg-white transition-all duration-500">
                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f" class="w-full h-72 object-cover transition duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/70 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center translate-y-4 group-hover:translate-y-0">
                    <div class="text-center text-white px-4">
                        <h3 class="text-xl font-bold">E-Commerce Website</h3>
                        <p class="text-gray-300 text-sm mt-1">Web Development</p>
                    </div>
                </div>
            </div>

            <div class="portfolio-item seo group relative overflow-hidden rounded-2xl shadow-lg bg-white transition-all duration-500">
                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71" class="w-full h-72 object-cover transition duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/70 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center translate-y-4 group-hover:translate-y-0">
                    <div class="text-center text-white px-4">
                        <h3 class="text-xl font-bold">SEO Optimization</h3>
                        <p class="text-gray-300 text-sm mt-1">Digital Marketing</p>
                    </div>
                </div>
            </div>

            <div class="portfolio-item social group relative overflow-hidden rounded-2xl shadow-lg bg-white transition-all duration-500">
                <img src="https://images.unsplash.com/photo-1492724441997-5dc865305da7" class="w-full h-72 object-cover transition duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/70 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center translate-y-4 group-hover:translate-y-0">
                    <div class="text-center text-white px-4">
                        <h3 class="text-xl font-bold">Social Media Campaign</h3>
                        <p class="text-gray-300 text-sm mt-1">Marketing Strategy</p>
                    </div>
                </div>
            </div>

            <div class="portfolio-item website group relative overflow-hidden rounded-2xl shadow-lg bg-white transition-all duration-500">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f" class="w-full h-72 object-cover transition duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/70 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center translate-y-4 group-hover:translate-y-0">
                    <div class="text-center text-white px-4">
                        <h3 class="text-xl font-bold">Corporate Platform</h3>
                        <p class="text-gray-300 text-sm mt-1">Web Development</p>
                    </div>
                </div>
            </div>

            <div class="portfolio-item seo group relative overflow-hidden rounded-2xl shadow-lg bg-white transition-all duration-500">
                <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d" class="w-full h-72 object-cover transition duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/70 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center translate-y-4 group-hover:translate-y-0">
                    <div class="text-center text-white px-4">
                        <h3 class="text-xl font-bold">Search Ranking</h3>
                        <p class="text-gray-300 text-sm mt-1">Data Analysis</p>
                    </div>
                </div>
            </div>

            <div class="portfolio-item social group relative overflow-hidden rounded-2xl shadow-lg bg-white transition-all duration-500">
                <img src="https://images.unsplash.com/photo-1559027615-cd4628902d4a" class="w-full h-72 object-cover transition duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/70 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center translate-y-4 group-hover:translate-y-0">
                    <div class="text-center text-white px-4">
                        <h3 class="text-xl font-bold">Brand Engagement</h3>
                        <p class="text-gray-300 text-sm mt-1">Social Marketing</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const buttons = document.querySelectorAll('.filter-btn');
        const items = document.querySelectorAll('.portfolio-item');

        buttons.forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons
                buttons.forEach(btn => {
                    btn.classList.remove('bg-[#28963D]', 'text-white', 'active', 'shadow-md');
                    btn.classList.add('bg-white', 'text-gray-600', 'border-gray-200');
                });

                // Add active class to clicked button
                button.classList.add('bg-[#28963D]', 'text-white', 'active', 'shadow-md');
                button.classList.remove('bg-white', 'text-gray-600', 'border-gray-200');

                const filter = button.getAttribute('data-filter');

                items.forEach(item => {
                    if (filter === 'all' || item.classList.contains(filter)) {
                        // Show item with animation
                        item.style.display = 'block';
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'scale(1)';
                        }, 10);
                    } else {
                        // Hide item with animation
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.95)';
                        setTimeout(() => {
                            item.style.display = 'none';
                        }, 400); // Wait for transition to finish
                    }
                });
            });
        });
    });
</script>

<style>
    .portfolio-item {
        transition: transform 0.4s ease, opacity 0.4s ease;
    }
</style>