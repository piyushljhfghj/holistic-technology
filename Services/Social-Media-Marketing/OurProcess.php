<?php
$workflow = [
    ["title" => "Business Analysis", "label" => "Discovery", "desc" => "We analyze your business goals, target audience, competitors, and current performance to create a clear strategy for sustainable growth.", "icon" => "M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2"],
    ["title" => "Strategy Planning", "label" => "The Blueprint", "desc" => "We develop a clear marketing strategy based on research, business goals, audience insights, and data to ensure effective campaigns and measurable long-term results.", "icon" => "M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"],
    ["title" => "Content Creation", "label" => "Visual Story", "desc" => "We create engaging content, visuals, and captions tailored to your audience, ensuring consistent branding, higher engagement, and stronger connections across platforms.", "icon" => "M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14"],
    ["title" => "Campaign Launch", "label" => "Deployment", "desc" => "We launch targeted marketing campaigns across selected platforms, ensuring proper setup, audience targeting, and tracking for measurable business results.", "icon" => "M13 10V3L4 14h7v7l9-11h-7z"],
    ["title" => "Performance Tracking", "label" => "Optimization", "desc" => "We continuously monitor campaign metrics, analyze data insights, and optimize strategies to improve engagement, conversions, and overall performance results.", "icon" => "M15 12a3 3 0 11-6 0 3 3 0 016 0z"],
    ["title" => "Monthly Reporting", "label" => "Scalability", "desc" => "We deliver detailed monthly reports highlighting performance metrics, growth trends, and actionable recommendations to maintain consistent business progress.", "icon" => "M9 17v-2m3 2v-4m3 4v-6"]
];
?>

<section class="bg-[#fdfdfd] py-10 px-6 font-sans">
    <div class="max-w-6xl mx-auto">
        
        <div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <h2 class="text-4xl font-black text-slate-900  leading-none">
                    Our <span class="text-green-600">Process</span>
                </h2>
                <p class="text-slate-400 mt-4 font-medium uppercase tracking-[0.2em] text-[13px]">6 Steps to Digital Dominance</p>
            </div>
            
           <a href="/Digital-Market/AboutUsPage/AboutUs.php"
   class="text-xs font-black uppercase px-6 py-3 border-2 border-green-600 rounded-full hover:bg-green-600 hover:text-white transition-all inline-block">
    Learn More
</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($workflow as $index => $step): ?>
                <div class="group relative bg-green-100 border border-slate-100 rounded-[2.5rem] p-10 transition-all duration-500 hover:shadow-[0_30px_60px_-20px_rgba(34,197,94,0.15)] hover:border-green-200 cursor-default overflow-hidden">
                    
                    <div class="absolute top-0 right-0 w-24 h-24 bg-slate-50 rounded-bl-[4rem] flex items-center justify-center translate-x-4 -translate-y-4 group-hover:bg-green-500 group-hover:translate-x-0 group-hover:-translate-y-0 transition-all duration-500">
                        <span class="text-2xl font-black text-slate-200 group-hover:text-white">0<?php echo $index + 1; ?></span>
                    </div>

                    <div class="mb-2">
                        <div class="w-12 h-12 bg-white text-green-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo $step['icon']; ?>"></path>
                            </svg>
                        </div>
                        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-green-500">
                            <?php echo $step['label']; ?>
                        </span>
                    </div>

                    <div class="relative z-10">
                        <h3 class="text-2xl font-bold text-slate-900 mb-3 tracking-tight group-hover:text-green-700 transition-colors">
                            <?php echo $step['title']; ?>
                        </h3>
                        <p class="text-slate-400 text-sm leading-relaxed group-hover:text-slate-600 transition-colors">
                            <?php echo $step['desc']; ?>
                        </p>
                    </div>

                    <div class="absolute bottom-0 left-0 w-0 h-2 bg-green-500 group-hover:w-full transition-all duration-700"></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>