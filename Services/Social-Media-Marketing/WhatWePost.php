<?php
$content_strategy = [
    ["title" => "Promotional Posts", "tag" => "Sales", "desc" => "We create promotional posts highlighting your products, services, and offers to attract attention, increase engagement, and drive more sales.", "icon" => "M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"],
    ["title" => "Reels & Short Videos", "tag" => "Viral", "desc" => "We produce engaging reels and short videos that capture attention quickly, boost visibility, increase engagement, and strengthen your brand presence.", "icon" => "M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14"],
    ["title" => "Infographics", "tag" => "Authority", "desc" => "We design visually appealing infographics that present complex information clearly, improve understanding, increase engagement, and enhance your brand communication.", "icon" => "M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2"],
    ["title" => "Stories", "tag" => "Daily", "desc" => "We create engaging stories to share updates, promotions, and behind-the-scenes content that keeps your audience connected and interested daily.", "icon" => "M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"],
    ["title" => "Carousel Posts", "tag" => "Growth", "desc" => "We design carousel posts that present multiple ideas, showcase products, explain services, and encourage users to swipe and engage.", "icon" => "M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"],
    ["title" => "Educational Content", "tag" => "Trust", "desc" => "We create educational content that informs audiences, answers common questions, builds trust, and positions your brand as an industry authority.", "icon" => "M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253"]
];
?>

<!-- Main Section Container -->
<section class="bg-[#fafafa] py-8 px-6 relative overflow-hidden font-sans text-slate-900">
    
    <!-- Aesthetic Background Vertical Lines -->
    <div class="absolute top-0 left-1/4 w-px h-full bg-slate-100 hidden lg:block"></div>
    <div class="absolute top-0 right-1/4 w-px h-full bg-slate-100 hidden lg:block"></div>

    <div class="max-w-7xl mx-auto relative z-10">
        
        <!-- Centered Luxury Header Section -->
        <div class="flex flex-col items-center text-center mb-2 border-b border-slate-100 pb-6">
            <div class="space-y-4">
                <!-- Top Badge -->
                <span class="inline-block text-base font-black  text-graycx-500 uppercase py-1 px-3 border border-green-100 rounded-full bg-green-100">
                    Content Ecosystem
                </span>
                
                <!-- Main Heading -->
                <h3 class="text-4xl md:text-4xl font-black leading-none">
                    WE <span class="text-slate-600">CREATE</span> <br>
                    <span class="text-green-600 uppercase">STRATEGIC CONTENT</span>
                </h3>
            </div>
            
            <!-- Centered Description -->
            <div class="mt-4 flex flex-col items-center">
                <div class="w-16 h-1.5 bg-green-500 mb-4 rounded-full"></div>
                <p class="text-slate-500 text-base md:text-lg font-medium max-w-2xl mx-auto leading-relaxed ">
                    "We architect high-impact promotional assets that highlight your products, services, and special offers to attract attention and drive customer action."
                </p>
            </div>
        </div>

        <!-- The "Aha" Content Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-0 border-t border-l border-slate-100 shadow-2xl shadow-slate-200/50 rounded-sm overflow-hidden">
            <?php foreach ($content_strategy as $index => $item): ?>
                <div class="group relative bg-white p-6 border-r border-b border-slate-100 transition-all duration-700 hover:bg-green-100 overflow-hidden cursor-default">
                    
                    <!-- Interactive Hover Accent (Vertical Line) -->
                    <div class="absolute top-0 left-0 w-1 h-0 bg-green-500 group-hover:h-full transition-all duration-500"></div>

                    <!-- Top Row: Icon and Step Counter -->
                    <div class="flex justify-between items-start mb-6 relative z-10">
                        <div class="w-12 h-12 bg-green-100 border border-slate-100 rounded-2xl flex items-center justify-center text-slate-800 shadow-sm group-hover:bg-green-600 group-hover:text-white group-hover:border-green-600 transition-all duration-500 transform group-hover:rotate-[360deg] group-hover:scale-110">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="<?php echo $item['icon']; ?>"></path>
                            </svg>
                        </div>
                        <span class="text-[10px] font-mono font-bold text-slate-200 group-hover:text-green-500 transition-colors tracking-widest uppercase">
                            Step_0<?php echo $index + 1; ?>
                        </span>
                    </div>

                    <!-- Card Body -->
                    <div class="relative z-10 space-y-3">
                        <span class="text-[15px] font-black uppercase tracking-[0.4em] text-green-500/70">
                            <?php echo $item['tag']; ?>
                        </span>
                        <h4 class="text-2xl font-bold text-slate-900 tracking-tight group-hover:translate-x-2 transition-transform duration-500 uppercase">
                            <?php echo $item['title']; ?>
                        </h4>
                        <p class="text-slate-400 text-base leading-relaxed group-hover:text-slate-600 transition-colors line-clamp-3">
                            <?php echo $item['desc']; ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Professional Footer / Trust Bar -->
        <div class="mt-6 flex flex-col items-center justify-center space-y-8 grayscale opacity-50 hover:grayscale-0 hover:opacity-100 transition-all duration-1000">
            <div class="flex items-center gap-4">
                <div class="h-px w-12 bg-slate-500"></div>
                <span class="text-xs font-black text-slate-400 uppercase tracking-[0.3em]">Optimized For Performance</span>
                <div class="h-px w-12 bg-slate-200"></div>
            </div>
            
            <div class="flex flex-wrap justify-center gap-x-12 gap-y-6 items-center text-slate-900 font-black text-xl">
                <span class="hover:text-green-600 transition-colors cursor-default">INSTAGRAM REELS</span>
                <span class="w-1.5 h-1.5 bg-green-500 rounded-full hidden md:block"></span>
                <span class="hover:text-green-600 transition-colors cursor-default">DYNAMIC CAROUSELS</span>
                <span class="w-1.5 h-1.5 bg-green-500 rounded-full hidden md:block"></span>
                <span class="hover:text-green-600 transition-colors cursor-default">STORY TELLING</span>
            </div>
        </div>
    </div>
</section>