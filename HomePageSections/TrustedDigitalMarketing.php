<section class="py-10 px-6 max-w-7xl mx-auto overflow-hidden">
    <div class="flex flex-col md:flex-row items-center gap-16">
        
        <div class="w-full md:w-1/2 animate-slide-in-left">
            <div class="relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-[#80cd2a] to-[#28963d] rounded-2xl blur opacity-25 group-hover:opacity-50 transition duration-1000"></div>
                
                <img 
                    src="Image/homepage-img/Digital-Marketing.jpg" 
                    alt="Eco Friendly" 
                    class="rounded-2xl shadow-2xl relative z-10 w-full object-cover h-[450px] transform transition duration-500 hover:scale-[1.02]"
                />
            </div>
        </div>

        <div class="w-full md:w-1/2 space-y-8 animate-fade-up">  
            <div class="space-y-4">
                <span class="inline-block px-4 py-1 text-sm font-semibold tracking-wider text-[#28963d] uppercase bg-green-100 rounded-full">
                    Trusted
                </span>
                <h2 class="text-4xl md:text-4xl font-extrabold text-gray-900 leading-[1.1]">
                   Digital Marketing  Experts in <span class="text-[#28963d] relative">
                        Noida &  Delhi NCR
                        <svg class="absolute -bottom-2 left-0 w-full h-2 text-[#80cd2a]/40" viewBox="0 0 100 10" preserveAspectRatio="none"><path d="M0 5 Q 25 0 50 5 T 100 5" stroke="currentColor" stroke-width="4" fill="transparent"/></svg>
                    </span>
                </h2>
                <p class="text-gray-600 text-xm md:text-xm leading-relaxed max-w-lg">
                  We are a team of experienced digital marketing professionals dedicated to helping businesses grow their online presence and achieve measurable results. Our experts understand the local market in Noida and Delhi NCR and create customized strategies tailored to your business goals. From search engine optimization and social media marketing to paid advertising and website development, we provide reliable solutions that build brand trust, increase customer engagement, and drive consistent business growth in today’s competitive digital landscape.  
                </p>
            </div>

            <div class="flex justify-start">
                <a href="                                                                                          /Digital-Market/AboutUsPage/AboutUs.php" class="group relative inline-flex items-center justify-center px-10 py-4 font-bold text-white transition-all duration-300 bg-[#28963d] rounded-xl overflow-hidden shadow-xl shadow-green-200 hover:shadow-[#28963d]/40 hover:-translate-y-1 active:scale-95">
                    <span class="absolute inset-0 w-0 h-full transition-all duration-700 ease-out bg-gradient-to-r from-[#28963d] to-[#80cd2a] group-hover:w-full"></span>
                    <span class="relative flex items-center gap-3">
                        <span class="tracking-wide uppercase text-sm">Start Your Journey</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>

<style>
    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-100px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(50px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate-slide-in-left {
        animation: slideInLeft 1s ease-out forwards;
    }

    .animate-fade-up {
        animation: fadeUp 1s ease-out 0.3s forwards; /* 0.3s delay for smooth effect */
        opacity: 0; /* Ensures it starts hidden */
    }
</style>