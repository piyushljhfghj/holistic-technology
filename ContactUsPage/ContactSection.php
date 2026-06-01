<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-16">
            <h2 class="text-4xl font-black text-[#102a43] tracking-tight">SAY HELLO!</h2>
            <p class="text-gray-500 mt-3 text-lg">We would love to hear from you!</p>
            <div class="w-16 h-1.5 bg-[#28963D] mx-auto mt-5 rounded-full"></div>
        </div>

        <div class="grid lg:grid-cols-2 gap-16 items-start">

            <div class="bg-gray-50 p-8 md:p-10 rounded-[2rem] border border-gray-100 shadow-sm">
                <form id="contactForm" class="space-y-5">
                    <div class="grid md:grid-cols-2 gap-5">
                        <input type="text" placeholder="Name *" required
                            class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-[#28963D]/20 focus:border-[#28963D] transition">
                        
                        <input type="email" placeholder="Email *" required
                            class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-[#28963D]/20 focus:border-[#28963D] transition">
                    </div>

                    <input type="text" placeholder="Phone No. *" required
                        class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-[#28963D]/20 focus:border-[#28963D] transition">

                    <textarea rows="4" placeholder="Message *" required
                        class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-[#28963D]/20 focus:border-[#28963D] transition"></textarea>

                    <div class="flex items-center gap-4">
                        <div class="bg-white border border-gray-200 px-6 py-3 rounded-xl font-bold text-[#102a43] shadow-sm select-none tracking-widest" id="captchaQuestion">
                            </div>
                        <input type="number" id="captchaInput" placeholder="Answer *" required
                            class="flex-1 bg-white border border-gray-200 rounded-xl px-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-[#28963D]/20 focus:border-[#28963D] transition">
                    </div>

                    <button type="submit"
                        class="w-full bg-[#28963D] text-white px-8 py-4 rounded-xl font-bold hover:bg-green-700 hover:shadow-lg hover:shadow-green-200 transform active:scale-95 transition-all">
                        SEND MESSAGE <i class="fa-solid fa-paper-plane ml-2"></i>
                    </button>
                </form>

                <div class="mt-10 pt-8 border-t border-gray-200">
                    <p class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4">Follow Us</p>
                    <div class="flex flex-wrap gap-3">
                        <a href="#" class="w-10 h-10 rounded-full bg-[#1877F2] text-white flex items-center justify-center hover:-translate-y-1 transition shadow-md shadow-blue-100"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-[#1DA1F2] text-white flex items-center justify-center hover:-translate-y-1 transition shadow-md shadow-sky-100"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-[#E4405F] text-white flex items-center justify-center hover:-translate-y-1 transition shadow-md shadow-pink-100"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-[#0A66C2] text-white flex items-center justify-center hover:-translate-y-1 transition shadow-md shadow-blue-100"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-[#FF0000] text-white flex items-center justify-center hover:-translate-y-1 transition shadow-md shadow-red-100"><i class="fa-brands fa-youtube"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-[#25D366] text-white flex items-center justify-center hover:-translate-y-1 transition shadow-md shadow-green-100"><i class="fa-brands fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-y-12 gap-x-8">
                
                <div class="group">
                    <div class="w-16 h-16 bg-green-50 text-[#28963D] flex items-center justify-center rounded-2xl mb-5 group-hover:bg-[#28963D] group-hover:text-white transition-all duration-300">
                        <i class="fa-solid fa-location-dot text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-[#102a43] text-lg uppercase">Address</h3>
                    <p class="text-gray-500 text-sm mt-3 leading-relaxed">
                        B-98 1st Floor, B Block, <br> Sector-2, Noida-201301
                    </p>
                </div>

                <div class="group">
                    <div class="w-16 h-16 bg-blue-50 text-blue-600 flex items-center justify-center rounded-2xl mb-5 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                        <i class="fa-solid fa-headset text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-[#102a43] text-lg uppercase">Assistance 24/7</h3>
                    <div class="text-gray-500 text-sm mt-3 space-y-1">
                        <p>+91-874-501-5630</p>
                        <p class="hover:text-[#28963D] cursor-pointer">marketing@company.com</p>
                    </div>
                </div>

                <div class="group">
                    <div class="w-16 h-16 bg-orange-50 text-orange-600 flex items-center justify-center rounded-2xl mb-5 group-hover:bg-orange-600 group-hover:text-white transition-all duration-300">
                        <i class="fa-solid fa-calendar-check text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-[#102a43] text-lg uppercase">Appointment</h3>
                    <p class="text-gray-500 text-sm mt-3">
                        Book a slot for consultation via our portal or call us directly.
                    </p>
                </div>

                <div class="group">
                    <div class="w-16 h-16 bg-purple-50 text-purple-600 flex items-center justify-center rounded-2xl mb-5 group-hover:bg-purple-600 group-hover:text-white transition-all duration-300">
                        <i class="fa-solid fa-clock text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-[#102a43] text-lg uppercase">Business Hours</h3>
                    <p class="text-gray-500 text-sm mt-3 leading-relaxed">
                        Mon - Sat: 9:30 AM - 6:30 PM <br>
                        <span class="text-red-500 font-medium">Sunday: Closed</span>
                    </p>
                </div>

            </div>
        </div>
    </div>
</section>

<script>
    let captchaResult;

    function generateCaptcha() {
        const num1 = Math.floor(Math.random() * 50) + 1;
        const num2 = Math.floor(Math.random() * 50) + 1;
        captchaResult = num1 + num2;
        document.getElementById('captchaQuestion').innerText = `${num1} + ${num2} = ?`;
        document.getElementById('captchaInput').value = '';
    }

    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const userInput = parseInt(document.getElementById('captchaInput').value);

        if (userInput === captchaResult) {
            alert('Success! Your message has been sent.');
            this.reset();
            generateCaptcha();
        } else {
            alert('Incorrect Captcha. Please try again.');
            generateCaptcha();
        }
    });

    // Run on load
    window.onload = generateCaptcha;
</script>