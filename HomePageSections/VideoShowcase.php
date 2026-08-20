<section id="media-center" class="bg-slate-50 text-slate-900 py-16 sm:py-20 lg:py-24 px-4 sm:px-8 lg:px-24 font-sans scroll-mt-28">
    <div class="max-w-7xl mx-auto">

        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 sm:mb-14 lg:mb-16 gap-6">
            <div class="max-w-xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-[#0ea5e9]/10 border border-[#0ea5e9]/20 rounded-full text-xs font-semibold text-[#0180be] mb-4 tracking-wider uppercase">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#0ea5e9] animate-pulse"></span> Media Center
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900">
                    Video Showcase
                </h2>
                <div class="h-1 w-16 bg-[#0ea5e9] mt-4 rounded-full"></div>
            </div>
            <p class="text-slate-600 text-sm max-w-sm leading-relaxed">
                Explore focused machine demonstrations across wire processing, robotics, and quality validation workflows.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
            <?php
            $showcaseVideos = [
                [
                    'key' => 'wireCutting',
                    'file' => 'wire-cutting-and-stripping-machine.mp4',
                    'thumb' => '/Image/VideoThumbnails/wire-cutting-and-stripping-machine.jpg',
                    'icon' => 'fa-scissors',
                    'tag' => 'Wire Processing',
                    'title' => 'Wire Cutting and Stripping Machine',
                    'description' => 'Automated wire cutting and stripping station delivering precise, repeatable lengths for harness and cable assembly.',
                ],
                [
                    'key' => 'roboticsCncTending',
                    'file' => 'robotics-automation-cnc-tending-machine.mp4',
                    'thumb' => '/Image/Products/robotics-cnc-tending-machine/1.jpeg',
                    'icon' => 'fa-robot',
                    'tag' => 'Robotics Systems',
                    'title' => 'Robotics Automation CNC Tending Machine',
                    'description' => 'Six-axis robotic arm tending twin CNC turning centers for continuous, unattended machining cycles.',
                ],
                [
                    'key' => 'mcbTesting',
                    'file' => 'mcb-connectivity-testing-system.mp4',
                    'thumb' => '/Image/VideoThumbnails/mcb-connectivity-testing-system.webp',
                    'icon' => 'fa-bolt',
                    'tag' => 'Quality Validation',
                    'title' => 'MCB Connectivity Testing System',
                    'description' => 'Automated continuity and connectivity testing system for MCB quality validation before dispatch.',
                ],
                [
                    'key' => 'wireLeveling',
                    'file' => 'wire-leveling-machine.mp4',
                    'thumb' => '/Image/VideoThumbnails/wire-leveling-machine.avif',
                    'icon' => 'fa-ruler-horizontal',
                    'tag' => 'Wire Processing',
                    'title' => 'Wire Leveling Machine',
                    'description' => 'Wire leveling and straightening line preparing coiled wire stock for downstream cutting and forming.',
                ],
            ];
            foreach ($showcaseVideos as $v):
            ?>
            <button type="button" onclick="openVideoModal('<?php echo htmlspecialchars($v['key'], ENT_QUOTES, 'UTF-8'); ?>')" class="video-card group text-left bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:shadow-sky-100 hover:-translate-y-1 transition-all duration-300">
                <div class="relative aspect-video bg-slate-900 overflow-hidden">
                    <?php if ($v['thumb']): ?>
                        <img src="<?php echo htmlspecialchars($v['thumb'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($v['title'], ENT_QUOTES, 'UTF-8'); ?>" class="w-full h-full object-cover opacity-90 group-hover:scale-105 group-hover:opacity-100 transition-all duration-500">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#0B1B3D] to-[#0180be] group-hover:scale-105 transition-transform duration-500">
                            <span class="w-24 h-24 rounded-full bg-white/15 border-2 border-white/40 flex items-center justify-center">
                                <i class="fas <?php echo htmlspecialchars($v['icon'], ENT_QUOTES, 'UTF-8'); ?> text-4xl text-white"></i>
                            </span>
                        </div>
                    <?php endif; ?>
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/10 to-transparent"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="w-16 h-16 rounded-full bg-white/95 text-[#0180be] flex items-center justify-center shadow-xl group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7 ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"></path></svg>
                        </span>
                    </div>
                    <span class="absolute left-5 bottom-5 text-xs font-mono font-bold tracking-widest text-sky-200 uppercase"><?php echo htmlspecialchars($v['tag'], ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-slate-900"><?php echo htmlspecialchars($v['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p class="text-sm text-slate-500 mt-2 leading-relaxed"><?php echo htmlspecialchars($v['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
            </button>
            <?php endforeach; ?>
        </div>
    </div>

    <div id="videoModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/85 px-4 py-8" role="dialog" aria-modal="true" aria-labelledby="modalVideoTitle">
        <div class="relative w-full max-w-5xl bg-slate-950 rounded-2xl overflow-hidden shadow-2xl border border-white/10">
            <button type="button" onclick="closeVideoModal()" class="absolute right-3 top-3 z-20 w-10 h-10 rounded-full bg-white/95 text-slate-900 flex items-center justify-center hover:bg-sky-100 transition" aria-label="Close video">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <div id="videoModalFrame" class="relative aspect-video bg-slate-900">
                <video id="modalVideo" class="w-full h-full object-contain" controls muted playsinline preload="metadata">
                    <source id="modalVideoSource" src="" type="video/mp4">
                    Your browser does not support the video tag.
                </video>

                <div id="modalVideoFallback" class="hidden absolute inset-0 bg-slate-950 flex items-center justify-center p-8 text-center">
                    <div class="max-w-sm">
                        <div class="w-14 h-14 rounded-2xl bg-[#0ea5e9]/10 text-[#0ea5e9] flex items-center justify-center mx-auto mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        </div>
                        <p class="text-white font-bold text-xl">Video coming soon</p>
                        <p class="text-slate-400 text-sm mt-2">This category is ready for your real project footage.</p>
                    </div>
                </div>
            </div>

            <div class="p-5 sm:p-6 bg-white">
                <p id="modalVideoTag" class="text-xs font-mono font-bold tracking-widest text-[#0180be] uppercase mb-1"></p>
                <h3 id="modalVideoTitle" class="text-xl sm:text-2xl font-bold text-slate-900"></h3>
                <p id="modalVideoDescription" class="text-sm text-slate-500 mt-2 leading-relaxed"></p>
            </div>
        </div>
    </div>
</section>

<script>
    const mediaCenterVideos = {
        wireCutting: {
            url: "/VideosSection/VideosFile/wire-cutting-and-stripping-machine.mp4",
            tag: "Wire Processing",
            title: "Wire Cutting and Stripping Machine",
            description: "Automated wire cutting and stripping station delivering precise, repeatable lengths for harness and cable assembly."
        },
        roboticsCncTending: {
            url: "/VideosSection/VideosFile/robotics-automation-cnc-tending-machine.mp4",
            tag: "Robotics Systems",
            title: "Robotics Automation CNC Tending Machine",
            description: "Six-axis robotic arm tending twin CNC turning centers for continuous, unattended machining cycles."
        },
        mcbTesting: {
            url: "/VideosSection/VideosFile/mcb-connectivity-testing-system.mp4",
            tag: "Quality Validation",
            title: "MCB Connectivity Testing System",
            description: "Automated continuity and connectivity testing system for MCB quality validation before dispatch."
        },
        wireLeveling: {
            url: "/VideosSection/VideosFile/wire-leveling-machine.mp4",
            tag: "Wire Processing",
            title: "Wire Leveling Machine",
            description: "Wire leveling and straightening line preparing coiled wire stock for downstream cutting and forming."
        }
    };

    function showModalVideoFallback() {
        document.getElementById('modalVideo').classList.add('hidden');
        document.getElementById('modalVideoFallback').classList.remove('hidden');
    }

    function hideModalVideoFallback() {
        document.getElementById('modalVideo').classList.remove('hidden');
        document.getElementById('modalVideoFallback').classList.add('hidden');
    }

    function openVideoModal(category) {
        const data = mediaCenterVideos[category];
        const modal = document.getElementById('videoModal');
        const video = document.getElementById('modalVideo');
        const source = document.getElementById('modalVideoSource');

        document.getElementById('modalVideoTag').innerText = data ? data.tag : 'Media Center';
        document.getElementById('modalVideoTitle').innerText = data ? data.title : 'Video coming soon';
        document.getElementById('modalVideoDescription').innerText = data ? data.description : 'This category is ready for your real project footage.';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';

        if (!data || !data.url) {
            source.src = '';
            video.load();
            showModalVideoFallback();
            return;
        }

        hideModalVideoFallback();
        source.src = data.url;
        video.load();
        video.play().catch(showModalVideoFallback);
    }

    function closeVideoModal() {
        const modal = document.getElementById('videoModal');
        const video = document.getElementById('modalVideo');
        const source = document.getElementById('modalVideoSource');

        video.pause();
        source.src = '';
        video.load();
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
        hideModalVideoFallback();
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeVideoModal();
        }
    });

    document.getElementById('videoModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeVideoModal();
        }
    });

    document.getElementById('modalVideo').addEventListener('error', showModalVideoFallback);
</script>
