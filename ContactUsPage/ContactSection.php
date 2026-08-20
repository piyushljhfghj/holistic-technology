<!-- Font Awesome Icons (Ensure this is in your project's head) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- Main Wrapper Section -->
<section class="py-12 bg-white relative overflow-hidden">
    <!-- Decorative Subtle Background Grid/Pattern -->
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none bg-[radial-gradient(#0088CC_1px,transparent_1px)] [background-size:24px_24px]"></div>

    <div class="max-w-7xl mx-auto px-6 relative z-10">

        <!-- =================================================== -->
        <!-- 2. CONTACT HEADER SECTION -->
        <!-- =================================================== -->
        <div class="text-center mb-20">
            <span class="text-xs font-bold tracking-[0.3em] text-gray-800 uppercase block mb-3">Get In Touch</span>
            <h2 class="text-4xl md:text-5xl font-black text-[#0B1B3D] tracking-tight uppercase">SAY HELLO!</h2>
            <p class="text-gray-500 mt-4 text-lg max-w-xl mx-auto font-medium">We would love to hear from you! Reach out to our team today.</p>
            <div class="w-20 h-1 bg-[#0088CC] mx-auto mt-6 rounded-full shadow-[0_2px_10px_rgba(0,136,206,0.5)]"></div>
        </div>

        <!-- =================================================== -->
        <!-- 3. MAIN CONTACT FORM & INFO BLOCKS -->
        <!-- =================================================== -->
        <div class="grid lg:grid-cols-12 gap-16 items-center mb-20">

            <!-- Left: Premium Contact Form Container -->
            <div id="contact-form" class="lg:col-span-6 scroll-mt-28 bg-[#F4F7FC] p-8 md:p-10 rounded-[2.5rem] border border-gray-200/50 shadow-xl shadow-gray-100/30 backdrop-blur-sm focus-within:border-[#0088CC]/40 focus-within:bg-white focus-within:shadow-[0_20px_50px_rgba(0,136,206,0.12)] transition-all duration-500">
                <?php if (($_GET['contact'] ?? '') === 'success'): ?>
                    <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-800 text-sm font-semibold">
                        Thank you. Your inquiry has been received and our team will contact you shortly.
                    </div>
                <?php elseif (($_GET['contact'] ?? '') === 'error'): ?>
                    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-red-700 text-sm font-semibold">
                        Sorry, we could not submit your inquiry. Please check the form and try again.
                    </div>
                <?php endif; ?>

                <form id="contactForm" class="space-y-6" method="post" action="/Backend/submit_inquiry.php">
                    
                    <!-- Name & Email Elements -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="relative">
                            <input type="text" id="nameInput" name="name" placeholder=" " required
                                class="peer w-full bg-white border border-gray-200 rounded-2xl px-5 pt-5 pb-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#0088CC]/10 focus:border-[#0088CC] transition-all placeholder-transparent">
                            <label for="nameInput" 
                                class="absolute left-5 top-3.5 text-gray-400 text-sm font-medium transition-all pointer-events-none peer-placeholder-shown:text-base peer-placeholder-shown:top-3.5 peer-focus:top-1.5 peer-focus:text-xs peer-focus:text-[#0088CC] peer-[:not(:placeholder-shown)]:top-1.5 peer-[:not(:placeholder-shown)]:text-xs">
                                Name *
                            </label>
                        </div>
                        
                        <div class="relative">
                            <input type="email" id="emailInput" name="email" placeholder=" " required
                                class="peer w-full bg-white border border-gray-200 rounded-2xl px-5 pt-5 pb-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#0088CC]/10 focus:border-[#0088CC] transition-all placeholder-transparent">
                            <label for="emailInput" 
                                class="absolute left-5 top-3.5 text-gray-400 text-sm font-medium transition-all pointer-events-none peer-placeholder-shown:text-base peer-placeholder-shown:top-3.5 peer-focus:top-1.5 peer-focus:text-xs peer-focus:text-[#0088CC] peer-[:not(:placeholder-shown)]:top-1.5 peer-[:not(:placeholder-shown)]:text-xs">
                                Email *
                            </label>
                        </div>
                    </div>

                    <!-- Phone No. Element -->
                    <div class="relative">
                        <input type="text" id="phoneInput" name="phone" placeholder=" " required
                            class="peer w-full bg-white border border-gray-200 rounded-2xl px-5 pt-5 pb-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#0088CC]/10 focus:border-[#0088CC] transition-all placeholder-transparent">
                        <label for="phoneInput" 
                            class="absolute left-5 top-3.5 text-gray-400 text-sm font-medium transition-all pointer-events-none peer-placeholder-shown:text-base peer-placeholder-shown:top-3.5 peer-focus:top-1.5 peer-focus:text-xs peer-focus:text-[#0088CC] peer-[:not(:placeholder-shown)]:top-1.5 peer-[:not(:placeholder-shown)]:text-xs">
                            Phone No. *
                        </label>
                    </div>

                    <!-- Subject Element -->
                    <div class="relative">
                        <input type="text" id="subjectInput" name="subject" placeholder=" " required
                            class="peer w-full bg-white border border-gray-200 rounded-2xl px-5 pt-5 pb-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#0088CC]/10 focus:border-[#0088CC] transition-all placeholder-transparent">
                        <label for="subjectInput" 
                            class="absolute left-5 top-3.5 text-gray-400 text-sm font-medium transition-all pointer-events-none peer-placeholder-shown:text-base peer-placeholder-shown:top-3.5 peer-focus:top-1.5 peer-focus:text-xs peer-focus:text-[#0088CC] peer-[:not(:placeholder-shown)]:top-1.5 peer-[:not(:placeholder-shown)]:text-xs">
                            Subject *
                        </label>
                    </div>

                    <!-- Message Element -->
                    <div class="relative">
                        <textarea id="messageInput" name="message" rows="4" placeholder=" " required
                            class="peer w-full bg-white border border-gray-200 rounded-2xl px-5 pt-5 pb-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#0088CC]/10 focus:border-[#0088CC] transition-all placeholder-transparent resize-none"></textarea>
                        <label for="messageInput" 
                            class="absolute left-5 top-4 text-gray-400 text-sm font-medium transition-all pointer-events-none peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:top-1.5 peer-focus:text-xs peer-focus:text-[#0088CC] peer-[:not(:placeholder-shown)]:top-1.5 peer-[:not(:placeholder-shown)]:text-xs">
                            Message *
                        </label>
                    </div>

                    <!-- Captcha Validation Block -->
                    <div class="relative flex items-center bg-white border border-gray-200 rounded-2xl overflow-hidden focus-within:ring-2 focus-within:ring-[#0088CC]/10 focus-within:border-[#0088CC] transition-all">
                        <div id="captchaQuestion" class="bg-gray-100 text-[#0B1B3D] px-6 py-4 font-black tracking-widest select-none border-r border-gray-200 min-w-[110px] text-center text-sm">
                            <!-- JS Generated -->
                        </div>
                        <input type="hidden" id="captchaAnswer" name="captcha_answer" value="">
                        <input type="number" id="captchaInput" name="captcha_input" placeholder="Enter Answer *" required
                            class="w-full bg-transparent px-5 py-4 focus:outline-none text-gray-800 text-sm placeholder-gray-400 font-medium">
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-full bg-[#0088CC] text-white px-8 py-4 rounded-2xl font-bold tracking-wide hover:bg-[#0b72a6] hover:shadow-xl hover:shadow-blue-200/70 transform active:scale-[0.98] transition-all duration-300 flex items-center justify-center gap-2 group/btn">
                        SEND MESSAGE 
                        <i class="fa-solid fa-paper-plane text-xs transition-transform duration-300 group-hover/btn:translate-x-1 group-hover/btn:-translate-y-0.5"></i>
                    </button>
                </form>

                <!-- Social Media Element Links Row -->
                <div class="mt-10 pt-8 border-t border-gray-200/70">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-[0.2em] mb-4">Connect Digitally</p>
                    <div class="flex flex-wrap gap-3">
                        <span class="w-11 h-11 rounded-xl bg-white text-[#0B1B3D] border border-gray-200/60 flex items-center justify-center shadow-sm"><i class="fa-brands fa-facebook-f text-sm"></i></span>
                        <span class="w-11 h-11 rounded-xl bg-white text-[#0B1B3D] border border-gray-200/60 flex items-center justify-center shadow-sm"><i class="fa-brands fa-twitter text-sm"></i></span>
                        <a href="https://www.instagram.com/htechllpcom/" target="_blank" rel="noopener noreferrer" class="w-11 h-11 rounded-xl bg-white text-[#0B1B3D] border border-gray-200/60 flex items-center justify-center shadow-sm"><i class="fa-brands fa-instagram text-sm"></i></a>
                        <span class="w-11 h-11 rounded-xl bg-white text-[#0B1B3D] border border-gray-200/60 flex items-center justify-center shadow-sm"><i class="fa-brands fa-linkedin-in text-sm"></i></span>
                        <a href="https://youtube.com/@holistictechnologyllp?si=bS2dHqupzgMoEIXK" target="_blank" rel="noopener noreferrer" class="w-11 h-11 rounded-xl bg-white text-[#0B1B3D] border border-gray-200/60 flex items-center justify-center shadow-sm"><i class="fa-brands fa-youtube text-sm"></i></a>
                        <a href="https://wa.me/917520201199" target="_blank" rel="noopener noreferrer" class="w-11 h-11 rounded-xl bg-white text-[#0B1B3D] border border-gray-200/60 flex items-center justify-center shadow-sm"><i class="fa-brands fa-whatsapp text-sm"></i></a>
                    </div>
                </div>
            </div>

            <!-- Right Side Corporate Details Info Grid Boxes -->
           <div class="lg:col-span-6 grid sm:grid-cols-2 gap-8">
                
    <!-- Address & Email Card (As styled in image_8c53c5.png) -->
    <div class="group relative bg-[#09152E] p-8 rounded-3xl border border-gray-800 shadow-xl hover:border-[#0088CC]/40 hover:shadow-[0_15px_35px_rgba(0,136,206,0.15)] hover:-translate-y-2 transition-all duration-300 overflow-hidden">
        <!-- Floating Subtle Background Watermark Icon -->
        <div class="absolute right-4 bottom-2 text-7xl text-gray-800/20 pointer-events-none group-hover:text-[#0088CC]/5 group-hover:scale-110 transition-all duration-300">
            <i class="fa-solid fa-location-dot"></i>
        </div>
        <div class="absolute bottom-0 left-0 w-0 h-1 bg-[#0088CC] transition-all duration-300 group-hover:w-full"></div>
        
        <div class="space-y-5 relative z-10">
            <!-- Part 1: Address Block -->
            <div class="flex items-start gap-3.5">
                <div class="text-[#0088CC] mt-1 shrink-0">
                    <i class="fa-solid fa-location-dot text-base"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1 opacity-60">Our Location</h4>
                    <p class="text-gray-300 text-sm leading-relaxed font-medium">
                      Noida, Sector 10, C-79
                    </p>
                </div>
            </div>

            <!-- Sleek Horizontal Divider Line from image_8c53c5.png -->
            <div class="w-full h-px bg-gray-100/50"></div>

            <!-- Part 2: Email Block -->
            <div class="flex items-center gap-3.5">
                <div class="text-[#0088CC] shrink-0">
                    <i class="fa-solid fa-id-card"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-0.5 opacity-60">VISIT US</h4>
                    <p class="text-white text-sm font-semibold tracking-wide  transition-all">
                        Easy Access, Better Service
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Assistance & Phone Card -->
    <div class="group relative bg-[#09152E] h-[260px] w-[300px] p-8 rounded-3xl border border-gray-800 shadow-xl hover:border-[#0088CC]/40 hover:shadow-[0_15px_35px_rgba(0,136,206,0.15)] hover:-translate-y-2 transition-all duration-300 overflow-hidden">
        <!-- Floating Subtle Background Watermark Icon -->
        <div class="absolute right-4 bottom-2 text-7xl text-gray-800/20 pointer-events-none group-hover:text-[#0088CC]/5 group-hover:scale-110 transition-all duration-300">
            <i class="fa-solid fa-headset"></i>
        </div>
        <div class="absolute bottom-0 left-0 w-0 h-1 bg-[#0088CC] transition-all duration-300 group-hover:w-full"></div>
        
        <div class="space-y-5 relative z-10">
            <!-- Part 1: Phone Support -->
          <div class="space-y-5 relative z-10">
    
    <!-- Part 1: Phone Support / Contact Block -->
    <div class="flex items-start gap-3.5">
        <div class="text-[#0088CC] mt-1 shrink-0">
            <i class="fa-solid fa-phone text-base"></i>
        </div>
        <div>
            <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1 opacity-60">Phone Support</h4>
            <p class="text-gray-300 text-sm leading-relaxed font-medium tracking-wide">
                +91-9661211199 <br>
                +91-7520201199
            </p>
            
        </div>
    </div>



    <!-- Part 2: Email Block with Envelope Icon -->
    <div class="flex items-start  gap-3.5">
        <div class="text-[#0088CC] mt-1 shrink-0">
            <i class="fa-solid fa-envelope text-base"></i>
        </div>
        <div>
            <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1 opacity-60">Email Address</h4>
            <p class="text-white text-sm font-semibold tracking-wide hover:underline cursor-pointer transition-all">
                info@htechllp.com
            </p>
        </div>
    </div>

</div>

            <!-- Divider -->
            <div class="w-full h-px bg-gray-100/50"></div>

            <!-- Part 2: Digital Assistance -->
            <div class="flex items-center gap-3.5">
                <div class="text-[#0088CC] shrink-0">
                    <i class="fa-solid fa-headset text-base"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-0.5 opacity-60">24/7 Desk</h4>
                    <p class="text-white text-sm font-semibold tracking-wide">
                        Always Available For Support
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Appointment & Consult Card -->
    <div class="group relative bg-[#09152E] p-8 rounded-3xl border border-gray-800 shadow-xl hover:border-[#0088CC]/40 hover:shadow-[0_15px_35px_rgba(0,136,206,0.15)] hover:-translate-y-2 transition-all duration-300 overflow-hidden">
        <!-- Floating Subtle Background Watermark Icon -->
        <div class="absolute right-4 bottom-2 text-7xl text-gray-800/20 pointer-events-none group-hover:text-[#0088CC]/5 group-hover:scale-110 transition-all duration-300">
            <i class="fa-solid fa-calendar-check"></i>
        </div>
        <div class="absolute bottom-0 left-0 w-0 h-1 bg-[#0088CC] transition-all duration-300 group-hover:w-full"></div>
        
        <div class="space-y-5 relative z-10">
            <!-- Part 1: Consultation -->
            <div class="flex items-start gap-3.5">
                <div class="text-[#0088CC] mt-1 shrink-0">
                    <i class="fa-solid fa-calendar-check text-base"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1 opacity-60">Consultation</h4>
                    <p class="text-gray-300 text-sm leading-relaxed font-medium">
                        Book a premium slot for virtual consultation via portal.
                    </p>
                </div>
            </div>

            <!-- Divider -->
            <div class="w-full h-px bg-gray-100/50"></div>

            <!-- Part 2: Quick Booking -->
            <div class="flex items-center gap-3.5">
                <div class="text-[#0088CC] shrink-0">
                    <i class="fa-solid fa-bolt text-base"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-0.5 opacity-60">Response Time</h4>
                    <p class="text-white text-sm font-semibold tracking-wide">
                        Within 24 Business Hours
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Business Hours Card -->
    <div class="group relative bg-[#09152E] p-8 rounded-3xl border border-gray-800 shadow-xl hover:border-[#0088CC]/40 hover:shadow-[0_15px_35px_rgba(0,136,206,0.15)] hover:-translate-y-2 transition-all duration-300 overflow-hidden">
        <!-- Floating Subtle Background Watermark Icon -->
        <div class="absolute right-4 bottom-2 text-7xl text-gray-800/20 pointer-events-none group-hover:text-[#0088CC]/5 group-hover:scale-110 transition-all duration-300">
            <i class="fa-solid fa-clock"></i>
        </div>
        <div class="absolute bottom-0 left-0 w-0 h-1 bg-[#0088CC] transition-all duration-300 group-hover:w-full"></div>
        
        <div class="space-y-5 relative z-10">
            <!-- Part 1: Weekly Hours -->
            <div class="flex items-start gap-3.5">
                <div class="text-[#0088CC] mt-1 shrink-0">
                    <i class="fa-solid fa-clock text-base"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1 opacity-60">Operational Hours</h4>
                    <p class="text-gray-300 text-sm leading-relaxed font-medium">
                        Monday - Saturday:<br>
                        9:30 AM - 6:30 PM
                    </p>
                </div>
            </div>

            <!-- Divider -->
            <div class="w-full h-px bg-gray-100/50"></div>

            <!-- Part 2: Weekend status -->
            <div class="flex items-center gap-3.5">
                <div class="text-[#0088CC] shrink-0">
                    <i class="fa-solid fa-calendar-xmark text-base"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-0.5 opacity-60">Weekend Status</h4>
                    <p class="text-white text-sm font-semibold tracking-wide">
                        Sunday: Closed
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>
        </div>

        <!-- =================================================== -->
        <!-- 4. GOOGLE MAP IFRAME CONTAINER -->
        <!-- =================================================== -->
       <div class="w-full h-[450px] rounded-[2.5rem] overflow-hidden border border-gray-200/70 shadow-xl relative group/map hover:shadow-[0_20px_40px_rgba(0,136,206,0.1)] transition-all duration-500">
    
    <div class="absolute inset-0 border-[6px] border-white pointer-events-none rounded-[2.5rem] z-10"></div>

    <iframe
        src="https://maps.google.com/maps?q=Noida&t=&z=13&ie=UTF8&iwloc=&output=embed"
        class="w-full h-full"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>

</div>

    </div>
</section>

<!-- Captcha Generation & Verification Logic Script -->
<script>
    let captchaResult;

    function generateCaptcha() {
        const num1 = Math.floor(Math.random() * 15) + 1; 
        const num2 = Math.floor(Math.random() * 9) + 1;
        captchaResult = num1 + num2;
        document.getElementById('captchaQuestion').innerText = `${num1} + ${num2}`;
        document.getElementById('captchaInput').value = '';
        document.getElementById('captchaAnswer').value = captchaResult;
    }

    document.getElementById('contactForm').addEventListener('submit', function(e) {
        const userInput = parseInt(document.getElementById('captchaInput').value);

        if (userInput !== captchaResult) {
            e.preventDefault();
            alert('Incorrect Captcha. Please try again.');
            generateCaptcha();
        }
    });

    window.addEventListener('load', function() {
        generateCaptcha();

        const params = new URLSearchParams(window.location.search);
        const subject = params.get('subject');
        const subjectInput = document.getElementById('subjectInput');
        const contactForm = document.getElementById('contact-form');

        if (subject && subjectInput) {
            subjectInput.value = subject;
        }

        if (window.location.hash === '#contact-form' && contactForm) {
            contactForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
            setTimeout(function() {
                const firstEmptyInput = document.querySelector('#contactForm input:not([type="number"]):not([value]), #contactForm textarea');
                if (firstEmptyInput) {
                    firstEmptyInput.focus({ preventScroll: true });
                }
            }, 600);
        }
    });
</script>
