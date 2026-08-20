<?php
require_once __DIR__ . '/../Backend/content.php';

$products = ht_content_by_section('home', 'products', 'image');
?>
<section id="products" class="bg-gray-50 py-16 px-4 font-sans scroll-mt-28">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-12">
            <span class="text-base font-bold uppercase tracking-widest text-[#5b96ca] block mb-1">OUR PRODUCTS</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-[#002b49] mb-4">Most Recent Products</h2>
            <p class="text-gray-600 max-w-3xl mx-auto text-base md:text-base">
                We provide high-quality industrial automation solutions tailored to your production needs. Explore our diverse range of cutting-edge machinery and custom engineering systems.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            <?php foreach ($products as $index => $product): ?>
                <?php $productSlug = trim(preg_replace('/-+/', '-', preg_replace('/[^a-z0-9]+/i', '-', strtolower($product['title']))), '-'); ?>
                <div id="<?php echo ht_e($productSlug); ?>" class="<?php echo $index >= 6 ? 'extra-product hidden ' : ''; ?>bg-white rounded-lg shadow-sm overflow-hidden border border-gray-100 group transition-all duration-300 scroll-mt-28">
                    <div class="h-56 overflow-hidden bg-gray-200">
                        <img
                            src="<?php echo ht_e($product['media_path'] ?: 'https://via.placeholder.com/400x250'); ?>"
                            alt="<?php echo ht_e($product['alt_text'] ?: $product['title']); ?>"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                        >
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-blue-950"><?php echo ht_e($product['title']); ?></h3>
                        <?php if (!empty($product['body'])): ?>
                            <p class="text-sm text-slate-600 mt-2"><?php echo ht_e($product['body']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (count($products) > 6): ?>
            <div class="text-center">
                <button id="toggleProductsBtn" class="bg-[#E05A26] hover:bg-[#c84e1f] text-white font-medium px-8 py-3 rounded-md shadow-md transition-all duration-200 cursor-pointer inline-flex items-center gap-2">
                    View More Products
                </button>
            </div>
        <?php endif; ?>
    </div>

    <?php if (count($products) > 6): ?>
        <script>
            document.getElementById('toggleProductsBtn').addEventListener('click', function() {
                const hiddenProducts = document.querySelectorAll('.extra-product');
                const shouldShow = hiddenProducts.length && hiddenProducts[0].classList.contains('hidden');

                hiddenProducts.forEach(product => {
                    product.classList.toggle('hidden', !shouldShow);
                });

                this.textContent = shouldShow ? 'View Less' : 'View More Products';
            });
        </script>
    <?php endif; ?>
</section>
