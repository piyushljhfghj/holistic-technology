<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* --- CUSTOM CSS FOR CONTINUOUS FLOATING ANIMATION --- */
    @keyframes floatAnimation {
        0% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-12px); /* Image 12px upar jayegi */
        }
        100% {
            transform: translateY(0px);
        }
    }

    .animate-machine-float {
        animation: floatAnimation 4s ease-in-out infinite; /* 4 seconds me loop smooth chalega */
    }
</style>

<section class="bg-[#EBF3FF] py-16 px-4 md:px-8 font-sans">
    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        
        <div class="lg:col-span-5 bg-white p-4 rounded-2xl shadow-sm animate-machine-float">
            <div class="grid grid-cols-3 grid-rows-2 gap-2">
                <img src="/Image/Products/automatic-drilling-and-tapping-machine/Render_2_Post.jpg" alt="Automatic Drilling and Tapping Machine" class="w-full h-32 sm:h-36 object-cover rounded-xl border border-slate-100">
                <img src="/Image/Products/gantry-system/Screenshot 2026-07-26 064720.png" alt="Robotic Gantry System" class="w-full h-32 sm:h-36 object-cover rounded-xl border border-slate-100">
                <img src="/Image/Products/heat-staking-machine/Screenshot 2026-07-26 070935.png" alt="Heat Staking Machine" class="w-full h-32 sm:h-36 object-cover rounded-xl border border-slate-100">
                <img src="/Image/Products/pallet-conveyor/Screenshot 2026-07-26 065051.png" alt="Pallet Conveyor" class="w-full h-32 sm:h-36 object-cover rounded-xl border border-slate-100">
                <img src="/Image/Products/roller-conveyor/Screenshot 2026-07-26 063608.png" alt="Roller Conveyor" class="w-full h-32 sm:h-36 object-cover rounded-xl border border-slate-100">
                <img src="/Image/Products/modular-conveyor/Screenshot 2026-07-26 071145.png" alt="Modular Conveyor" class="w-full h-32 sm:h-36 object-cover rounded-xl border border-slate-100">
            </div>
        </div>

        <div class="lg:col-span-7">
            
            <div class="mb-6">
                <span class="inline-flex items-center gap-2 bg-white text-blue-600 text-xs font-semibold px-4 py-1 rounded-full border border-blue-100 mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                    Innovating Automation
                </span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-[#002B49] leading-tight">
                    Engineered for Precision,<br>
                    Trusted for Performance
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                
                <div class="bg-white p-5 rounded-xl border border-gray-100 flex flex-col justify-between min-h-[140px]">
                    <div class="flex justify-between items-center">
                        <div class="w-9 h-9 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center text-sm">
                            <i class="fa-regular fa-thumbs-up"></i>
                        </div>
                        <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">01</span>
                    </div>
                    <div class="mt-3">
                        <div class="text-3xl font-black text-[#002B49]">50+</div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mt-0.5">Completed Projects</div>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-gray-100 flex flex-col justify-between min-h-[140px]">
                    <div class="flex justify-between items-center">
                        <div class="w-9 h-9 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center text-sm">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">02</span>
                    </div>
                    <div class="mt-3">
                        <div class="text-3xl font-black text-[#002B49]">100%</div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mt-0.5">Happy Customers</div>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-gray-100 flex flex-col justify-between min-h-[140px]">
                    <div class="flex justify-between items-center">
                        <div class="w-9 h-9 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center text-sm">
                            <i class="fa-solid fa-user-gear"></i>
                        </div>
                        <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">03</span>
                    </div>
                    <div class="mt-3">
                        <div class="text-3xl font-black text-[#002B49]">5+</div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mt-0.5">Qualified Engineers</div>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-gray-100 flex flex-col justify-between min-h-[140px]">
                    <div class="flex justify-between items-center">
                        <div class="w-9 h-9 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center text-sm">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">04</span>
                    </div>
                    <div class="mt-3">
                        <div class="text-3xl font-black text-[#002B49]">2026</div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mt-0.5">Established In</div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

```