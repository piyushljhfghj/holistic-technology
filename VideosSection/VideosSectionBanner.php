<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Gallery - Holistic Technology LLP</title>
    
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 m-0 p-0 font-sans">

    <section class="relative w-full h-[350px] flex items-center overflow-hidden bg-[#0B1B3D] group">

        <div class="absolute inset-0 z-0">
            <img
                src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=1200&auto=format&fit=crop" 
                alt="Holistic Technology Video Gallery"
                class="w-full h-full object-cover opacity-40 transition-transform duration-[2s] group-hover:scale-110"
            />
            <div class="absolute inset-0 bg-gradient-to-r from-[#0B1B3D] via-[#0B1B3D]/70 to-transparent"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10 w-full">
            <div class="max-w-3xl space-y-5">

                <nav class="flex items-center space-x-2 text-xs font-bold tracking-[0.3em] uppercase mb-2">
                    <a href="/" class="text-gray-400 hover:text-white transition-colors duration-300 no-underline">
                        Home
                    </a>
                    <span class="text-[#0088CC] mt-[-2px] text-lg select-none">›</span>
                    <span class="text-white tracking-[0.3em]">
                        Video Gallery
                    </span>
                </nav>

                <h1 class="text-4xl md:text-6xl font-black text-white leading-none tracking-tight uppercase">
                    Video Gallery
                </h1>

                <p class="text-lg md:text-xl text-gray-300 font-medium opacity-90 border-l-4 border-[#0088CC] pl-5 max-w-2xl leading-relaxed">
                    Explore our latest innovations, special purpose machines, and advanced precision engineering solutions in real-time action through detailed demo videos.
                </p>

            </div>
        </div>

        <div class="absolute bottom-0 right-0 p-12 opacity-30 hidden md:block select-none pointer-events-none">
            <div class="w-36 h-36 border-r-4 border-b-4 border-[#0088CC] rounded-br-[2.5rem]"></div>
        </div>

    </section>

    <section class="py-20 bg-white relative overflow-hidden group/section">
        <div class="absolute inset-0 opacity-[0.02] pointer-events-none bg-[radial-gradient(#0088CC_1px,transparent_1px)] [background-size:24px_24px]"></div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">
            
            <div class="text-center mb-16 max-w-2xl mx-auto translate-y-4 opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards]">
                <span class="text-xs font-bold tracking-[0.3em] text-gray-400 uppercase block mb-3">
                    Robotic Solutions
                </span>
                <h2 class="text-3xl md:text-4xl font-black text-[#0B1B3D] tracking-tight uppercase leading-tight">
                    Our Industrial Machine Showcases
                </h2>
                <div class="w-20 h-1 bg-[#0088CC] mx-auto mt-5 rounded-full shadow-[0_2px_10px_rgba(0,136,206,0.5)]"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <div class="group/card bg-[#09152E] rounded-3xl border border-gray-800 shadow-xl overflow-hidden flex flex-col justify-between hover:border-[#0088CC]/40 hover:shadow-[0_15px_30px_rgba(0,136,206,0.2)] hover:-translate-y-1.5 transition-all duration-300">
                    <div class="relative w-full aspect-video overflow-hidden bg-[#09152E] group/player">
                        <div class="absolute inset-0 border-[4px] border-[#09152E] pointer-events-none rounded-t-3xl z-20"></div>
                        <video class="w-full h-full object-cover opacity-95 group-hover/player:opacity-100 transition-all duration-500 relative z-10" autoplay loop muted playsinline preload="auto" poster="/VideosSection/VideosFile/thumb1.jpg">
                            <source src="/VideosSection/VideosFile/1.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="p-6 bg-[#09152E] border-t border-gray-800/60">
                        <h3 class="font-bold text-white text-sm md:text-base uppercase tracking-wide line-clamp-2 hover:text-[#0088CC] transition-colors cursor-pointer">
                            Angle Valve Assembly & Testing Machine
                        </h3>
                    </div>
                </div>

                <div class="group/card bg-[#09152E] rounded-3xl border border-gray-800 shadow-xl overflow-hidden flex flex-col justify-between hover:border-[#0088CC]/40 hover:shadow-[0_15px_30px_rgba(0,136,206,0.2)] hover:-translate-y-1.5 transition-all duration-300">
                    <div class="relative w-full aspect-video overflow-hidden bg-[#09152E] group/player">
                        <div class="absolute inset-0 border-[4px] border-[#09152E] pointer-events-none rounded-t-3xl z-20"></div>
                        <video class="w-full h-full object-cover opacity-95 group-hover/player:opacity-100 transition-all duration-500 relative z-10" autoplay loop muted playsinline preload="auto" poster="/VideosSection/VideosFile/thumb2.jpg">
                            <source src="/VideosSection/VideosFile/2.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="p-6 bg-[#09152E] border-t border-gray-800/60">
                        <h3 class="font-bold text-white text-sm md:text-base uppercase tracking-wide line-clamp-2 hover:text-[#0088CC] transition-colors cursor-pointer">
                            Faucet Water Tightness & Pressure Resistance Test Rig
                        </h3>
                    </div>
                </div>

                <div class="group/card bg-[#09152E] rounded-3xl border border-gray-800 shadow-xl overflow-hidden flex flex-col justify-between hover:border-[#0088CC]/40 hover:shadow-[0_15px_30px_rgba(0,136,206,0.2)] hover:-translate-y-1.5 transition-all duration-300">
                    <div class="relative w-full aspect-video overflow-hidden bg-[#09152E] group/player">
                        <div class="absolute inset-0 border-[4px] border-[#09152E] pointer-events-none rounded-t-3xl z-20"></div>
                        <video class="w-full h-full object-cover opacity-95 group-hover/player:opacity-100 transition-all duration-500 relative z-10" autoplay loop muted playsinline preload="auto" poster="/VideosSection/VideosFile/thumb3.jpg">
                            <source src="/VideosSection/VideosFile/3.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="p-6 bg-[#09152E] border-t border-gray-800/60">
                        <h3 class="font-bold text-white text-sm md:text-base uppercase tracking-wide line-clamp-2 hover:text-[#0088CC] transition-colors cursor-pointer">
                            Assembly Station for ACLA
                        </h3>
                    </div>
                </div>

                <div class="group/card bg-[#09152E] rounded-3xl border border-gray-800 shadow-xl overflow-hidden flex flex-col justify-between hover:border-[#0088CC]/40 hover:shadow-[0_15px_30px_rgba(0,136,206,0.2)] hover:-translate-y-1.5 transition-all duration-300">
                    <div class="relative w-full aspect-video overflow-hidden bg-[#09152E] group/player">
                        <div class="absolute inset-0 border-[4px] border-[#09152E] pointer-events-none rounded-t-3xl z-20"></div>
                        <video class="w-full h-full object-cover opacity-95 group-hover/player:opacity-100 transition-all duration-500 relative z-10" autoplay loop muted playsinline preload="auto" poster="/VideosSection/VideosFile/thumb4.jpg">
                            <source src="/VideosSection/VideosFile/4.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="p-6 bg-[#09152E] border-t border-gray-800/60">
                        <h3 class="font-bold text-white text-sm md:text-base uppercase tracking-wide line-clamp-2 hover:text-[#0088CC] transition-colors cursor-pointer">
                            Gear Box E.O.L. Testing Machine
                        </h3>
                    </div>
                </div>

                <div class="group/card bg-[#09152E] rounded-3xl border border-gray-800 shadow-xl overflow-hidden flex flex-col justify-between hover:border-[#0088CC]/40 hover:shadow-[0_15px_30px_rgba(0,136,206,0.2)] hover:-translate-y-1.5 transition-all duration-300">
                    <div class="relative w-full aspect-video overflow-hidden bg-[#09152E] group/player">
                        <div class="absolute inset-0 border-[4px] border-[#09152E] pointer-events-none rounded-t-3xl z-20"></div>
                        <video class="w-full h-full object-cover opacity-95 group-hover/player:opacity-100 transition-all duration-500 relative z-10" autoplay loop muted playsinline preload="auto" poster="/VideosSection/VideosFile/thumb5.jpg">
                            <source src="/VideosSection/VideosFile/5.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="p-6 bg-[#09152E] border-t border-gray-800/60">
                        <h3 class="font-bold text-white text-sm md:text-base uppercase tracking-wide line-clamp-2 hover:text-[#0088CC] transition-colors cursor-pointer">
                            Mold Cover Attachment (FFC - A, B)
                        </h3>
                    </div>
                </div>

                <div class="group/card bg-[#09152E] rounded-3xl border border-gray-800 shadow-xl overflow-hidden flex flex-col justify-between hover:border-[#0088CC]/40 hover:shadow-[0_15px_30px_rgba(0,136,206,0.2)] hover:-translate-y-1.5 transition-all duration-300">
                    <div class="relative w-full aspect-video overflow-hidden bg-[#09152E] group/player">
                        <div class="absolute inset-0 border-[4px] border-[#09152E] pointer-events-none rounded-t-3xl z-20"></div>
                        <video class="w-full h-full object-cover opacity-95 group-hover/player:opacity-100 transition-all duration-500 relative z-10" autoplay loop muted playsinline preload="auto" poster="/VideosSection/VideosFile/thumb6.jpg">
                            <source src="/VideosSection/VideosFile/6.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="p-6 bg-[#09152E] border-t border-gray-800/60">
                        <h3 class="font-bold text-white text-sm md:text-base uppercase tracking-wide line-clamp-2 hover:text-[#0088CC] transition-colors cursor-pointer">
                            FFC Cutting & Bending Machine
                        </h3>
                    </div>
                </div>

            </div>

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
</body>
</html>