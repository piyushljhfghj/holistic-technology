<section class="py-16 px-8 max-w-7xl mx-auto overflow-hidden bg-white">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        
        <!-- LEFT COLUMN: TEXT CONTENT (7 Cols on desktop) -->
        <div class="lg:col-span-7 space-y-6 order-2 lg:order-1 animate-fade-up">
            
            <!-- Simple Subheading -->
            <h3 class="text-sm font-bold tracking-widest text-[#5b96ca] uppercase pl-1">
                Holistic Technology LLP
            </h3>

            <!-- Clean Main Heading -->
            <h2 class="text-4xl md:text-4xl font-extrabold text-[#021b5d]">
                Making your <span class="text-[#5b96ca] relative inline-block">Vision Come True
                    <span class="absolute bottom-1 left-0 w-full h-[6px] bg-[#5b96ca]/20 rounded"></span>
                </span>
            </h2>

            <!-- Paragraph Content -->
            <div class="space-y-4 text-gray-600 text-base md:text-base leading-relaxed max-w-2xl">
                <p>
                    <strong class="text-[#021b5d]">Holistic Technology LLP</strong> is a leading provider of innovative automation solutions, specializing in cutting-edge robotics and mechatronics technology. With a strong commitment to quality and customer satisfaction, we deliver reliable and efficient systems that streamline operations and increase productivity for businesses across various industries.
                    Holistic Technology LLP is a trusted leader in industrial automation, robotics, and advanced engineering solutions. We specialize in designing and manufacturing innovative machines that enhance productivity, precision, and operational efficiency across diverse industries.
                </p>
                <p>
                    
                    Driven by a passion for technology and excellence, our team of skilled engineers delivers customized automation systems tailored to meet unique customer requirements. From concept development and design to manufacturing, assembly, and testing, we provide complete end-to-end solutions under one roof.
                    At Holistic Technology LLP, our mission is to transform ideas into intelligent automation solutions that empower businesses to achieve sustainable growth, improved productivity, and long-term success.
                </p>
            </div>

            <!-- Button Component -->
            <div class="pt-4">
                <a href="/ContactUsPage/ContactUsFiles.php" class="group relative inline-flex items-center justify-center px-8 py-3.5 font-semibold text-white transition-all duration-300 bg-[#021b5d] rounded-xl overflow-hidden shadow-lg shadow-blue-900/10 hover:shadow-xl hover:shadow-[#021b5d]/20 hover:-translate-y-0.5 active:translate-y-0">
                    <!-- Dynamic Hover slide fill -->
                    <span class="absolute inset-0 w-0 h-full transition-all duration-500 ease-out bg-gradient-to-r from-[#021b5d] to-[#5b96ca] group-hover:w-full"></span>
                    
                    <span class="relative flex items-center gap-2">
                        <span>Discuss Your Project</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </span>
                </a>
            </div>
        </div>

        <!-- RIGHT COLUMN: IMAGE (5 Cols on desktop) -->
        <div class="lg:col-span-5 order-1 lg:order-2 animate-slide-in-right">
            <div class="relative group mx-auto max-w-md lg:max-w-none">
                
                <!-- Background Decorative Geometry matching Navy & Light Blue -->
                <div class="absolute -top-4 -left-4 w-24 h-24 bg-[#29d2b1]/50 rounded-2xl -z-10 transition-transform duration-500 group-hover:-translate-x-2 group-hover:-translate-y-2"></div>
                <div class="absolute -bottom-4 -right-8 w-36 h-36 bg-[#021b5d]/50 rounded-3xl -z-10 transition-transform duration-500 group-hover:translate-x-2 group-hover:translate-y-2"></div>
                
                <!-- Image Container Frame -->
                <div class="overflow-hidden rounded-2xl shadow-xl border border-gray-100 bg-gray-50 aspect-[4/5] sm:aspect-[4/3] lg:aspect-square">
                    <img 
                        src="/Image\homepage-img\vision.jpg" 
                        alt="Holistic Technology LLPAutomation and Robotics Team" 
                        class="w-full h-full object-cover transform transition duration-700 group-hover:scale-105"
                    />
                </div>
            </div>
        </div>

    </div>
</section>

<style>
    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(60px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate-slide-in-right {
        animation: slideInRight 1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .animate-fade-up {
        animation: fadeUp 1s cubic-bezier(0.16, 1, 0.3, 1) 0.15s forwards;
        opacity: 0;
    }
</style>
