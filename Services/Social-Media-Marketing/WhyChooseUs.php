<?php
$results_metrics = [
    [
        "metric" => "Engagement Rate", 
        "value" => "310%", 
        "label" => "Growth Boost", 
        "desc" => "Our optimized content boosts engagement, reach, and audience connections.",
        "color" => "text-green-600"
    ],
    [
        "metric" => "Community Size", 
        "value" => "50K+", 
        "label" => "New Followers", 
        "desc" => "We build loyal followers who trust, engage, and actively support your brand growth.",
        "color" => "text-slate-900"
    ],
    [
        "metric" => "Brand Awareness", 
        "value" => "1.2M", 
        "label" => "Monthly Reach", 
        "desc" => "Your brand reaches customers wherever your audience spends their valuable time.",
        "color" => "text-green-600"
    ]
];
?>
<section class="bg-white py-10 px-6 relative overflow-hidden border-t border-slate-100">
    <div class="max-w-7xl mx-auto">
        
        <!-- Section Header -->
        <div class="flex flex-col items-center text-center mb-6">
            <span class="text-green-500 font-black text-[15px] uppercase  mb-4">Proven Performance</span>
            <h2 class="text-4xl md:text-4xl font-black text-slate-900 mb-6 uppercase">
                Why Partners <span class="text-green-600 ">Trust</span> Us
            </h2>
            <div class="w-20 h-1 bg-slate-900 rounded-full mb-4"></div>
        </div>

        <!-- Results Metrics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-10">
            <?php foreach ($results_metrics as $item): ?>
                <div class="flex flex-col items-center text-center group">
                    <span class="text-[15px] font-bold text-slate-600 uppercase tracking-widest mb-2"><?php echo $item['metric']; ?></span>
                    <div class="text-4xl md:text-5xl font-black <?php echo $item['color']; ?> tracking-tighter mb-4 transition-transform duration-500 group-hover:scale-110">
                        <?php echo $item['value']; ?>
                    </div>
                    <div class="bg-green-100 text-green-700 text-[10px] font-black px-3 py-1 rounded-full mb-6 uppercase tracking-wider">
                        <?php echo $item['label']; ?>
                    </div>
                    <p class="text-slate-600 text-sm font-medium leading-relaxed max-w-[250px]">
                        <?php echo $item['desc']; ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- "Why Us" Feature Bento -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Feature 1 -->
            <div class="bg-[#dcfce7] p-10 rounded-[40px] flex flex-col justify-between border border-slate-50 hover:border-green-200 transition-colors group">
                <div class="space-y-4">
                    <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-sm group-hover:bg-green-600 group-hover:text-white transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h4 class="text-2xl font-black text-slate-900 uppercase">Algorithm-First Design</h4>
                    <p class="text-slate-500 font-medium ">"We don’t just create beautiful designs — we create content designed to perform well with social media algorithms, helping your brand gain more reach, visibility, and engagement."</p>
                </div>
            </div>

            <!-- Feature 2 -->
            <div class="bg-slate-900 p-10 rounded-[40px] flex flex-col justify-between text-white group">
                <div class="space-y-4">
                    <div class="w-12 h-12 bg-green-500 rounded-2xl flex items-center justify-center shadow-lg text-slate-900">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="text-2xl font-black uppercase">Result Oriented DNA</h4>
                    <p class="text-slate-400 font-medium ">"Every rupee you invest matters. We focus not on vanity metrics, but on real ROI, measurable performance, and consistent sales growth for your business."</p>
                </div>
            </div>

        </div>

    </div>
</section>