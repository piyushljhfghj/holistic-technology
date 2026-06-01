<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Floating animation for icons */
        .float-icon { animation: floating 3s ease-in-out infinite; }
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body class="bg-black text-white antialiased">

    <section class="min-h-screen py-12 px-6 md:px-20 flex items-center relative overflow-hidden">
        
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-red-900/20 blur-[120px] rounded-full -mr-40 -mt-20"></div>

        <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-16 items-center relative z-10 w-full">
            
            <div class="space-y-8">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-[2px] bg-green-600"></div>
                        <span class="text-Base font-bold uppercase tracking-widest text-[#1e293b]">Tools Integrations</span>
                    </div>
                    <h2 class="text-4xl md:text-4xl font-bold ">
                        Powerful tools and seamless integrations together
                    </h2>
                </div>

                <p class="text-gray-600 text-lg max-w-xl">
                    We integrate powerful tools and advanced technologies to enhance your website's performance, functionality, and user experience.
                </p>

                <div class="flex flex-wrap gap-6 text-sm font-semibold">
                    <div class="flex items-center gap-3">
                        <div class="bg-green-600 rounded-full p-1">
                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        Payment Gateway Integration
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="bg-green-600 rounded-full p-1">
                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        E-Commerce Platform Integration
                    </div>
                </div>

                <div>
    <a href="/Digital-Market/AboutUsPage/AboutUs.php">
        <button class="bg-[#000000] text-white hover:bg-[#34d870] hover:text-white transition-all duration-300 px-10 py-4 rounded-lg font-bold text-lg flex items-center gap-3">
            About Us 
            <svg class="w-5 h-5 rotate-[-45deg]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
            </svg>
        </button>
    </a>
</div>
            </div>

            <div class="relative flex justify-center items-center">
                <div class="grid grid-cols-3 gap-4 md:gap-6">
                    
                    <div class="space-y-4 md:space-y-6 pt-12">
                        <div class="float-icon bg-[#dcfce7] p-6 md:p-10 rounded-2xl border border-neutral-800 text-center w-32 md:w-40">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-plain.svg" class="w-12 h-12 mx-auto mb-2 invert" />
                            <p class="text-xs font-bold text-Black">CSS 3</p>
                        </div>
                        <div class="float-icon bg-[#dcfce7] p-6 md:p-10 rounded-2xl border border-neutral-800 text-center w-32 md:w-40" style="animation-delay: 0.5s;">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg" class="w-12 h-12 mx-auto mb-2" />
                            <p class="text-xs font-bold text-black">JavaScript</p>
                        </div>
                    </div>

                    <div class="space-y-4 md:space-y-6">
                        <div class="float-icon bg-[#dcfce7] p-6 md:p-10 rounded-2xl border border-neutral-800 text-center w-32 md:w-40" style="animation-delay: 1s;">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-plain.svg" class="w-12 h-12 mx-auto mb-2 invert" />
                            <p class="text-xs font-bold text-Black">HTML 5</p>
                        </div>
                        <div class="bg-[#16a34a] p-8 md:p-12 rounded-2xl text-center border border-neutral-800 w-32 md:w-40 shadow-[0_0_50px_rgba(224,61,28,0.3)] transform scale-110">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/wordpress/wordpress-plain.svg" class="w-12 h-12 mx-auto mb-2 invert" />
                            <p class="text-xs font-bold text-Black">WordPress</p>
                        </div>
                        <div class="float-icon bg-[#dcfce7] p-6 md:p-10 rounded-2xl border border-neutral-800 text-center w-32 md:w-40" style="animation-delay: 1.5s;">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg" class="w-12 h-12 mx-auto mb-2" />
                            <p class="text-xs font-bold text-Black">Python</p>
                        </div>
                    </div>

                    <div class="space-y-4 md:space-y-6 pt-12">
                        <div class="float-icon bg-[#dcfce7] p-6 md:p-10 rounded-2xl border border-neutral-800 text-center w-32 md:w-40" style="animation-delay: 2s;">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/xd/xd-original.svg" class="w-12 h-12 mx-auto mb-2" />
                            <p class="text-xs font-bold text-Black">Adobe XD</p>
                        </div>
                        <div class="float-icon bg-[#dcfce7] p-6 md:p-10 rounded-2xl border border-neutral-800 text-center w-32 md:w-40" style="animation-delay: 2.5s;">
                            <img src="https://www.vectorlogo.zone/logos/figma/figma-icon.svg" class="w-12 h-12 mx-auto mb-2" />
                            <p class="text-xs font-bold text-Black">Figma</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

</body>
</html>
</html>