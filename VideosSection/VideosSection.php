<?php
require_once __DIR__ . '/../Backend/content.php';

$videos = ht_content_by_section('videos', 'gallery', 'video');
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<section class="py-20 bg-white relative overflow-hidden group/section">
    <div class="absolute inset-0 opacity-[0.02] pointer-events-none bg-[radial-gradient(#0088CC_1px,transparent_1px)] [background-size:24px_24px]"></div>

    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="text-center mb-16 max-w-2xl mx-auto translate-y-4 opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards]">
            <span class="text-xs font-bold tracking-[0.3em] text-gray-400 uppercase block mb-3">
                Video Gallery
            </span>
            <h2 class="text-3xl md:text-4xl font-black text-[#0B1B3D] tracking-tight uppercase leading-tight">
                Our Industrial Machine Showcases
            </h2>
            <div class="w-20 h-1 bg-[#0088CC] mx-auto mt-5 rounded-full shadow-[0_2px_10px_rgba(0,136,206,0.5)]"></div>
        </div>

        <?php if (empty($videos)): ?>
            <div class="rounded-lg border border-dashed border-slate-300 p-10 text-center text-slate-500">
                No videos have been added yet.
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($videos as $video): ?>
                    <?php $videoSlug = trim(preg_replace('/-+/', '-', preg_replace('/[^a-z0-9]+/i', '-', strtolower($video['title']))), '-'); ?>
                    <div id="<?php echo ht_e($videoSlug); ?>" class="group/card bg-[#09152E] rounded-3xl border border-gray-800 shadow-xl overflow-hidden flex flex-col justify-between hover:border-[#0088CC]/40 hover:shadow-[0_15px_30px_rgba(0,136,206,0.2)] hover:-translate-y-1.5 transition-all duration-300 scroll-mt-28">
                        <div class="relative w-full aspect-video overflow-hidden bg-[#09152E] group/player">
                            <div class="absolute inset-0 border-[4px] border-[#09152E] pointer-events-none rounded-t-3xl z-20"></div>

                            <video
                                class="w-full h-full object-cover opacity-95 group-hover/player:opacity-100 transition-all duration-500 relative z-10"
                                autoplay
                                loop
                                muted
                                playsinline
                                preload="metadata">
                                <source src="<?php echo ht_e($video['media_path']); ?>" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>

                        <div class="p-6 bg-[#09152E] border-t border-gray-800/60">
                            <h3 class="font-bold text-white text-sm md:text-base uppercase tracking-wide line-clamp-2 hover:text-[#0088CC] transition-colors cursor-pointer">
                                <?php echo ht_e($video['title']); ?>
                            </h3>
                            <?php if (!empty($video['body'])): ?>
                                <p class="text-gray-400 text-sm mt-2"><?php echo ht_e($video['body']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
@keyframes fadeInUp {
    0% {
        opacity: 0;
        transform: translateY(24px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
