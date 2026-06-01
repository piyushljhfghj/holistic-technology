<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ Section - Premium Green Theme</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        
    
        /* Custom Accordion Animation */
        .accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1), padding 0.3s ease;
        }

        .faq-item.active .accordion-content {
            max-height: 500px; /* Increased for longer text */
            padding-top: 1rem;
        }

        /* Rotate and Highlight Arrow on Active */
        .faq-item.active .arrow-container {
            background-color: #000000; /* Bright Green */
            color: #e2e2e2; /* Dark Green text */
            transform: rotate(180deg);
            border-color: #4ade80;
        }

    </style>
</head>
<body class="text-white">

    <section class="min-h-screen p-6 md:p-12 lg:p-2 relative flex items-center justify-center overflow-hidden">
        
        <div class="absolute inset-0 z-0"
             style="background: radial-gradient(circle at top right, #dcfce7 0%, #dcfce7 35%, #dcfce7 100%);">
        </div>
        
        <div class="absolute top-[-10%] right-[-10%] w-[500px] h-[500px] bg-emerald-500/10 blur-[120px] rounded-full"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[400px] h-[400px] bg-lime-500/10 blur-[100px] rounded-full"></div>

        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-10 md:gap-16 lg:gap-20 items-start relative z-10 w-full">
            
            <div class="flex flex-col gap-6">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#1e293b]">Support Center</span>
                </div>
                <h2 class="text-4xl md:text-4xl lg:text-5xl font-bold  text-[#1e293b]">
                   Your Questions <span class="text-[#16a34a]">Answered</span> Before Starting
                </h2>
                <p class="text-gray-600 text-base md:text-lg leading-relaxed max-w-xl">
                   Before we begin your project, we make sure all your important questions are clearly addressed. We explain our workflow, timelines, pricing, and communication process so you understand exactly how everything will move forward.
                </p>

                  <p class="text-gray-600 text-base md:text-lg leading-relaxed max-w-xl">
                  Our approach is transparent and focused on building trust from day one. By setting clear expectations early, we help ensure smooth collaboration, faster progress, and successful results for your business.
                </p>
                
                <div class="flex flex-wrap gap-4 pt-4">
    
    <!-- Portfolio Button with Link -->
    <a href="/Digital-Market/PortfolioPage/Portfolio.php"
       class="bg-black hover:bg-[#16a34a] text-white font-bold text-sm md:text-base px-8 py-4 rounded-2xl flex items-center gap-2 transition-all duration-300 shadow-lg shadow-emerald-500/20">
        Portfolio
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M7 17L17 7M17 7H7M17 7V17"
                stroke="currentColor"
                stroke-width="2.5"
                stroke-linecap="round"
                stroke-linejoin="round"/>
        </svg>
    </a>

    <!-- Contact Support Button with Link -->
    <a href="/Digital-Market/ContactUsPage/ContactUs.php"
       class="border bg-black border-emerald-800 hover:bg-[#16a34a] text-white font-semibold text-sm md:text-base px-8 py-4 rounded-2xl transition-all">
        Contact Support
    </a>

</div>
            </div>
            
            <div class="flex flex-col gap-4">
                
                <div class="faq-item group bg-[#34d870] backdrop-blur-md p-5 md:p-6 rounded-[2rem]  transition-all hover:border-black">
                    <div class="flex items-center justify-between gap-4 cursor-pointer" onclick="toggleFAQ(this)">
                        <h4 class="text-lg md:text-xl font-bold text-black transition-colors group-hover:text-white">
                            1. How long does it take to build a website?
                        </h4>
                        <div class="arrow-container flex-shrink-0 flex items-center justify-center border-2 border-white rounded-full w-10 h-10 text-white transition-all duration-300">
                           <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                             <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                           </svg>
                        </div>
                    </div>
                    <div class="accordion-content">
                        <p class="text-white text-base leading-relaxed border-t border-white pt-4 mt-2">
                            Project timelines depend on features, design complexity, and content readiness. A standard business website usually takes two to four weeks, while larger custom platforms may require planning.
                        </p>
                    </div>
                </div>

                <div class="faq-item group bg-[#34d870] backdrop-blur-md p-5 md:p-6 rounded-[2rem]  transition-all hover:border-black">
                    <div class="flex items-center justify-between gap-4 cursor-pointer" onclick="toggleFAQ(this)">
                        <h4 class="text-lg md:text-xl font-bold text-Black group-hover:text-white">
                            2. Can you redesign my existing website?
                        </h4>
                        <div class="arrow-container flex-shrink-0 flex items-center justify-center border-2 border-white rounded-full w-10 h-10 text-white transition-all duration-300">
                           <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                             <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                           </svg>
                        </div>
                    </div>
                    <div class="accordion-content">
                        <p class="text-white text-base leading-relaxed border-t border-Black pt-4 mt-2">
                            Yes, we can redesign your existing website to improve performance, user experience, and visual appeal. Our team modernizes layouts, enhances speed, and ensures mobile responsiveness.
                        </p>
                    </div>
                </div>


                         <div class="faq-item group bg-[#34d870] backdrop-blur-md p-5 md:p-6 rounded-[2rem]  transition-all hover:border-black">
                    <div class="flex items-center justify-between gap-4 cursor-pointer" onclick="toggleFAQ(this)">
                        <h4 class="text-lg md:text-xl font-bold text-Black group-hover:text-white">
                          3. We provide Website Maintenance and Support Services
                        </h4>
                        <div class="arrow-container flex-shrink-0 flex items-center justify-center border-2 border-white rounded-full w-10 h-10 text-white transition-all duration-300">
                           <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                             <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                           </svg>
                        </div>
                    </div>
                    <div class="accordion-content">
                        <p class="text-white text-base leading-relaxed border-t border-Black pt-4 mt-2">
                            We provide ongoing maintenance services including updates, security monitoring, backups, bug fixes, and performance optimization. This keeps your website secure, fast, and fully functional.
                        </p>
                    </div>
                </div>

 <div class="faq-item group bg-[#34d870] backdrop-blur-md p-5 md:p-6 rounded-[2rem]  transition-all hover:border-black">
                    <div class="flex items-center justify-between gap-4 cursor-pointer" onclick="toggleFAQ(this)">
                        <h4 class="text-lg md:text-xl font-bold text-Black group-hover:text-white">
                            4. Can you integrate third-party tools and APIs?
                        </h4>
                        <div class="arrow-container flex-shrink-0 flex items-center justify-center border-2 border-white rounded-full w-10 h-10 text-white transition-all duration-300">
                           <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                             <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                           </svg>
                        </div>
                    </div>
                    <div class="accordion-content">
                        <p class="text-white text-base leading-relaxed border-t border-Black pt-4 mt-2">
                             Absolutely, we integrate payment gateways, CRM systems, analytics tools, chat platforms, and other APIs. These integrations automate workflows, enhance functionality, and improve overall business efficiency.
                        </p>
                    </div>
                </div>

                <div class="faq-item group bg-[#34d870] backdrop-blur-md p-5 md:p-6 rounded-[2rem]  transition-all hover:border-black">
                    <div class="flex items-center justify-between gap-4 cursor-pointer" onclick="toggleFAQ(this)">
                        <h4 class="text-lg md:text-xl font-bold text-Black group-hover:text-white">
                            5. How much does a website cost?
                        </h4>
                        <div class="arrow-container flex-shrink-0 flex items-center justify-center border-2 border-white rounded-full w-10 h-10 text-white transition-all duration-300">
                           <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                             <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                           </svg>
                        </div>
                    </div>
                    <div class="accordion-content">
                        <p class="text-white text-base leading-relaxed border-t border-Black pt-4 mt-2">
                            Website cost depends on design requirements, features, and overall project scope. Basic websites are affordable, while advanced custom solutions with integrations and scalability require higher investment.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <script>
        function toggleFAQ(element) {
            const parent = element.parentElement;
            
            // Close other items
            document.querySelectorAll('.faq-item').forEach(item => {
                if (item !== parent) {
                    item.classList.remove('active');
                }
            });
            
            // Toggle clicked item
            parent.classList.toggle('active');
        }
    </script>
</body>
</html>