<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Footer</title>

<script src="https://cdn.tailwindcss.com"></script>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

<style>

/* Gradient animation */
@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

@keyframes floatSlow {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-18px); }
}

@keyframes waveSlow {
    from { transform: translateX(0); }
    to { transform: translateX(-50%); }
}

.light-bg {
    background: linear-gradient(
        270deg,
        #e3f7e3,
        #b5e4c0,
        #f9fdf9
    );
    background-size: 400% 400%;
    animation: gradientMove 18s ease infinite;
}

.float-slow {
    animation: floatSlow 10s ease-in-out infinite;
}

.wave-slow {
    animation: waveSlow 20s linear infinite;
}

</style>

</head>

<body class="bg-gray-100">

<footer class="relative light-bg text-gray-800 pt-10 pb-10 overflow-hidden">

<!-- RIGHT GLOW -->
<div class="absolute w-[480px] h-[480px] bg-[#28963D]
opacity-10 rounded-full blur-3xl
right-0 bottom-0 float-slow"></div>

<!-- LEFT GLOW -->
<div class="absolute w-72 h-72 bg-[#28963D]
opacity-10 rounded-full blur-3xl
-left-20 top-10 float-slow"></div>

<!-- WAVE -->
<div class="absolute bottom-0 left-0 w-[200%] wave-slow">
<svg viewBox="0 0 1440 320">
<path fill="#28963D" fill-opacity="0.08"
d="M0,224L80,213C160,203,320,181,480,181
C640,181,800,203,960,218
C1120,235,1280,245,1440,250
L1440,320L0,320Z">
</path>
</svg>
</div>

<div class="max-w-7xl mx-auto px-6 relative z-10">

<!-- MAIN GRID -->
<div class="grid grid-cols-1 lg:grid-cols-[auto_auto_auto_auto_auto] gap-x-10">

<!-- LEFT -->
<div class="w-[300px]">

<img src="/Digital-Market/Image/logo.png"
class="h-20 mb-6">

<p class="leading-relaxed text-black">
We provide professional digital marketing and web development 
services to help businesses grow and succeed online.
</p>

<div class="flex gap-4 mt-7">

<a href="#" class="w-11 h-11 flex items-center justify-center
bg-white shadow rounded-full
hover:bg-[#28963D] hover:text-white transition">
<i class="fab fa-facebook-f"></i>
</a>

<a href="#" class="w-11 h-11 flex items-center justify-center
bg-white shadow rounded-full
hover:bg-[#28963D] hover:text-white transition">
<i class="fab fa-instagram"></i>
</a>

<a href="#" class="w-11 h-11 flex items-center justify-center
bg-white shadow rounded-full
hover:bg-[#28963D] hover:text-white transition">
<i class="fab fa-linkedin-in"></i>
</a>

</div>

</div>

<!-- COMPANY -->
<div class="w-[100px]">

<h3 class="text-lg font-semibold text-black mb-6">
Company
</h3>

<ul class="space-y-3">
<li><a href="/Digital-Market/index.php" class="hover:text-[#28963D] font-medium text-black">Home</a></li>
<li><a href="/Digital-Market/AboutUsPage/AboutUs.php" class="hover:text-[#28963D] font-medium text-black">About</a></li>
<li><a href="/Digital-Market/BlogsBannerPage/Blogs.php" class="hover:text-[#28963D] font-medium text-black">Blog</a></li>
<li><a href="/Digital-Market/PortfolioPage/Portfolio.php" class="hover:text-[#28963D] font-medium text-black">Portfolio</a></li>
<li><a href="/Digital-Market/ContactUsPage/ContactUs.php" class="hover:text-[#28963D] font-medium text-black">Contact Us</a></li>
</ul>

</div>

<!-- QUICK LINKS -->
<div class="w-[160px]">

<h3 class="text-lg font-semibold text-black mb-6">
Quick Links
</h3>

<ul class="space-y-3">
<li><a href="/Digital-Market/Services/Web-Development/Webdevelopment.php" class="hover:text-[#28963D] font-medium text-black whitespace-nowrap">
Web Development</a></li>
<li><a href="/Digital-Market/Services/SEO-Services/SEOServices.php" class="hover:text-[#28963D] font-medium text-black whitespace-nowrap">
SEO Services</a></li>
<li><a href="/Digital-Market/Services/Social-Media-Marketing/SocialMedia.php" class="hover:text-[#28963D] font-medium text-black whitespace-nowrap">
Social Media Marketing</a></li>
<li><a href="/Digital-Market/Services/Lead-Generation/LeadGeneration.php" class="hover:text-[#28963D] font-medium text-black whitespace-nowrap">
Lead Generation</a></li>
<li><a href="/Digital-Market/Services/Graphic-Design/GraphicDesign.php" class="hover:text-[#28963D] font-medium text-black whitespace-nowrap">
Graphic Design</a></li>
</ul>

</div>

<!-- LEGAL -->
<div class="w-[180px]">

<h3 class="text-lg font-semibold mb-6">
Legal
</h3>

<ul class="space-y-3">
<li><a href="#" class="hover:text-[#28963D] font-medium text-black whitespace-nowrap">
Privacy Policy</a></li>
<li><a href="#" class="hover:text-[#28963D] font-medium text-black whitespace-nowrap">
Terms & Conditions</a></li>
<li><a href="#" class="hover:text-[#28963D] font-medium text-black whitespace-nowrap">
Cookies Policy</a></li>
</ul>

</div>

<!-- RIGHT -->
<div class="w-[350px]">

<h3 class="text-lg font-semibold text-black mb-6">
Contact Us
</h3>

<p class="mb-3 font-medium text-black ">
📞 +91 98765 43210
</p>

<p class="mb-6 font-medium text-black">
📧 info@yourcompany.com
</p>

<div class="bg-white/90 backdrop-blur-md rounded-xl shadow-lg p-5 w-[350px]">

    <!-- Title -->
    <h3 class="text-gray-800 font-semibold text-lg mb-2">
        Join Our Newsletter
    </h3>

    <!-- Input + Button -->
    <div class="flex items-center bg-gray-100 rounded-lg overflow-hidden">

        <input
            type="email"
            placeholder="Your email address"
            class="flex-1 px-3 py-3 bg-gray-300 outline-none text-base"
        />

        <button
class="px-6 py-3 bg-black text-white
rounded-r-xl hover:bg-[#28963D] transition">
Subscribe
</button>

    </div>

    <!-- Description -->
    <p class="text-black text-base mt-2">
        We send you weekly updates for your better tool management.
    </p>

</div>



</div>

</div>

</div>

</div>

</footer>

<section class="bg-[#28963D] py-3">

<div class="max-w-5xl mx-auto px-6">

<p class="text-center text-white text-base">
© 2026 Your Company. All Rights Reserved.
</p>

</div>

</section>

</body>
</html>
