<section class="relative py-10 bg-white overflow-hidden">

    <div class="absolute w-72 h-72 bg-[#d9f99d] opacity-20 rounded-full -top-20 -left-20 animate-pulse blur-3xl"></div>
    <div class="absolute w-96 h-96 bg-[#28963D] opacity-10 rounded-full -bottom-20 -right-20 animate-pulse delay-700 blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-6">
            <h2 class="text-4xl md:text-4xl font-black text-[#102a43] tracking-tight">
                Our Smart <span class="text-[#28963D]">Marketing Process</span>
            </h2>
            <div class="w-20 h-1.5 bg-[#28963D] mx-auto mt-5 rounded-full"></div>
            <p class="text-gray-500 mt-6 max-w-3xl mx-auto text-lg">
                We combine data insights, creative planning, and continuous optimization to build strong marketing campaigns that support business expansion and brand success.
            </p>
        </div>

        <div class="grid lg:grid-cols-2 gap-16 items-center">

            <div class="relative space-y-4">
                
                <div class="hidden md:block absolute left-[2.45rem] top-10 bottom-10 w-0.5 bg-gray-100"></div>

                <?php
                $steps = [
                    ['n' => '1', 'title' => 'Market Research', 'desc' => 'Understanding customer behavior, trends, and opportunities.'],
                    ['n' => '2', 'title' => 'Strategy Planning', 'desc' => 'Setting goals and creating effective marketing plans.'],
                    ['n' => '3', 'title' => 'Campaign Execution', 'desc' => 'Launching campaigns across selected digital channels.'],
                    ['n' => '4', 'title' => 'Performance Track', 'desc' => 'Measuring results and improving campaign performance.'],
                    ['n' => '5', 'title' => 'ROI Optimization', 'desc' => 'Maximizing returns from marketing investments.'],
                ];

                foreach ($steps as $index => $s):
                ?>
                <div class="relative flex items-start gap-6 p-6 rounded-2xl transition-all duration-300 hover:bg-[#f0fdf4] group">
                    <div class="relative z-10 flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-full bg-white border-2 border-[#d9f99d] text-[#28963D] font-black text-xl group-hover:bg-[#28963D] group-hover:text-white group-hover:border-[#28963D] transition-all shadow-sm">
                        <?php echo $s['n']; ?>
                    </div>
                    
                    <div>
                        <h4 class="text-xl font-bold text-[#102a43] group-hover:text-[#28963D] transition-colors">
                            <?php echo $s['title']; ?>
                        </h4>
                        <p class="text-gray-500 mt-1 leading-relaxed">
                            <?php echo $s['desc']; ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>

            <div class="relative">
                <div class="absolute -inset-4 bg-[#28963D] opacity-10 blur-2xl rounded-[2rem]"></div>
                
                <div class="relative rounded-[2rem] overflow-hidden border-4 border-white shadow-2xl">
                    <img
                        src="https://images.unsplash.com/photo-1559028012-481c04fa702d?auto=format&fit=crop&w=900"
                        class="w-full h-auto transform transition duration-700 hover:scale-105"
                        alt="Marketing Process"
                    >
                </div>

                <div class="absolute -bottom-6 -left-6 bg-white p-6 rounded-2xl shadow-xl border border-gray-50 hidden md:block">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-[#d9f99d] rounded-full flex items-center justify-center text-[#28963D]">
                            <i class="fas fa-chart-line text-xl"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Success Rate</p>
                            <p class="text-xl font-black text-[#102a43]">99.9% Result</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>