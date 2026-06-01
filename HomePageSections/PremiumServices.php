<section class="py-8 mt-10 bg-[#dcfce7]">
    <div class="container mx-auto px-6">
        
        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="text-4xl md:text-4xl font-bold text-[#102a43] tracking-tight">
                Premium Services
            </h2>
            <div class="w-24 h-1.5 bg-[#28963D] mx-auto mt-4 rounded-full"></div>
            <p class="text-gray-500 mt-6 text-lg">
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-10">

        <?php
        $services = [
            [
                'icon' => 'fa-search',
                'title' => 'SEO Services',
                'color' => 'bg-blue-50',
                'desc' => 'Improve website visibility on search engines, drive organic traffic, and attract targeted customers effectively.'
            ],
            [
                'icon' => 'fa-bullhorn',
                'title' => 'Social Media',
                'color' => 'bg-green-50',
                'desc' => 'Build brand awareness through engaging content and connect with your audience to generate quality leads.'
            ],
            [
                'icon' => 'fa-laptop-code',
                'title' => 'Web Dev',
                'color' => 'bg-purple-50',
                'desc' => 'Design and develop responsive, fast, and secure websites that enhance user experience and digital presence.'
            ]
        ];

        foreach ($services as $s):
        ?>

            <div class="group relative p-8 rounded-2xl bg-white shadow-sm border border-gray-100 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 overflow-hidden">
                
                <div class="absolute -right-10 -top-10 w-32 h-32 bg-green-50 rounded-full group-hover:scale-150 transition-transform duration-500 opacity-50"></div>

                <div class="relative w-16 h-16 flex items-center justify-center rounded-xl <?php echo $s['color']; ?> text-[#28963D] mb-8 group-hover:bg-[#28963D] group-hover:text-white transition-colors duration-300">
                    <i class="fas <?php echo $s['icon']; ?> text-3xl"></i>
                </div>

                <h3 class="relative text-2xl font-bold text-[#102a43] mb-4">
                    <?php echo $s['title']; ?>
                </h3>

                <p class="relative text-gray-600 leading-relaxed mb-6">
                    <?php echo $s['desc']; ?>
                </p>

            </div>

        <?php endforeach; ?>

        </div>
    </div>
</section>