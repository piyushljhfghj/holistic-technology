<section class="py-20 bg-gray-50 overflow-hidden">

  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-12">
      <p class="text-sm uppercase tracking-widest text-gray-500 font-bold">
        LATEST BLOGS
      </p>

      <h2 class="text-3xl md:text-4xl font-bold text-[#102a43] mt-2">
        Our Latest Articles & Insights
      </h2>

      <p class="text-gray-600 mt-4 max-w-2xl mx-auto text-lg">
        Explore useful tips and strategies to grow your business and stay updated with industry trends.
      </p>
    </div>

    <div class="flex flex-wrap justify-center gap-4 mb-12">
      <button class="blog-filter-btn active bg-[#28963D] text-white px-7 py-2.5 rounded-full shadow-md transition-all duration-300"
              data-filter="all">
        All
      </button>

      <button class="blog-filter-btn bg-white border border-gray-200 text-gray-600 px-7 py-2.5 rounded-full hover:bg-[#28963D] hover:text-white transition-all duration-300"
              data-filter="seo">
        SEO
      </button>

      <button class="blog-filter-btn bg-white border border-gray-200 text-gray-600 px-7 py-2.5 rounded-full hover:bg-[#28963D] hover:text-white transition-all duration-300"
              data-filter="marketing">
        Marketing
      </button>

      <button class="blog-filter-btn bg-white border border-gray-200 text-gray-600 px-7 py-2.5 rounded-full hover:bg-[#28963D] hover:text-white transition-all duration-300"
              data-filter="trends">
        Trends
      </button>
    </div>

    <div id="blog-grid" class="grid md:grid-cols-3 sm:grid-cols-2 gap-8">

      <div class="blog-item seo bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-500">
        <img src="https://images.unsplash.com/photo-1557838923-2985c318be48" class="w-full h-56 object-cover">
        <div class="p-6">
          <span class="text-sm text-[#28963D] font-bold uppercase tracking-wide">SEO</span>
          <h3 class="text-xl font-bold text-[#102a43] mt-2">Top SEO Strategies to Boost Rankings</h3>
          <p class="text-gray-600 text-sm mt-3 leading-relaxed">Learn proven techniques to improve your website visibility and attract more organic traffic.</p>
        </div>
      </div>

      <div class="blog-item marketing bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-500">
        <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d" class="w-full h-56 object-cover">
        <div class="p-6">
          <span class="text-sm text-[#28963D] font-bold uppercase tracking-wide">Marketing</span>
          <h3 class="text-xl font-bold text-[#102a43] mt-2">Social Media Marketing Guide</h3>
          <p class="text-gray-600 text-sm mt-3 leading-relaxed">Discover how social media platforms help businesses grow and connect with customers.</p>
        </div>
      </div>

      <div class="blog-item trends bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-500">
        <img src="https://images.unsplash.com/photo-1492724441997-5dc865305da7" class="w-full h-56 object-cover">
        <div class="p-6">
          <span class="text-sm text-[#28963D] font-bold uppercase tracking-wide">Trends</span>
          <h3 class="text-xl font-bold text-[#102a43] mt-2">Latest Digital Marketing Trends</h3>
          <p class="text-gray-600 text-sm mt-3 leading-relaxed">Stay ahead of competitors by understanding the latest marketing strategies.</p>
        </div>
      </div>

      <div class="blog-item seo bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-500">
        <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d" class="w-full h-56 object-cover">
        <div class="p-6">
          <span class="text-sm text-[#28963D] font-bold uppercase tracking-wide">SEO</span>
          <h3 class="text-xl font-bold text-[#102a43] mt-2">Keyword Research Techniques</h3>
          <p class="text-gray-600 text-sm mt-3 leading-relaxed">Understand how keyword research improves your search engine performance.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const blogButtons = document.querySelectorAll('.blog-filter-btn');
    const blogItems = document.querySelectorAll('.blog-item');

    blogButtons.forEach(button => {
      button.addEventListener('click', () => {
        // 1. Button active state manage karein
        blogButtons.forEach(btn => {
          btn.classList.remove('bg-[#28963D]', 'text-white', 'active', 'shadow-md');
          btn.classList.add('bg-white', 'text-gray-600', 'border-gray-200');
        });

        button.classList.add('bg-[#28963D]', 'text-white', 'active', 'shadow-md');
        button.classList.remove('bg-white', 'text-gray-600', 'border-gray-200');

        // 2. Filter logic
        const filterValue = button.getAttribute('data-filter');

        blogItems.forEach(item => {
          if (filterValue === 'all' || item.classList.contains(filterValue)) {
            // Item dikhayen animation ke saath
            item.style.display = 'block';
            setTimeout(() => {
              item.style.opacity = '1';
              item.style.transform = 'scale(1)';
            }, 10);
          } else {
            // Item chhupayen
            item.style.opacity = '0';
            item.style.transform = 'scale(0.95)';
            setTimeout(() => {
              item.style.display = 'none';
            }, 400);
          }
        });
      });
    });
  });
</script>

<style>
  .blog-item {
    transition: transform 0.4s ease, opacity 0.4s ease;
  }
</style>