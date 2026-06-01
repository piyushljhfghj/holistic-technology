<section class="relative py-10 bg-gradient-to-br from-[#f8fbff] via-white to-[#eef6ff] overflow-hidden">

    <!-- Background Graphics -->
    <div class="absolute w-80 h-80 bg-[#dbefc0] opacity-9 rounded-full -top-20 -right-20 animate-float"></div>
    <div class="absolute w-96 h-96 bg-[#dbefc0] opacity-9 rounded-full -bottom-24 -left-24 animate-float delay-200"></div>

    <div class="max-w-7xl mx-auto px-6">

        <!-- Heading -->
        <div class="text-center mb-6 animate-fade-up">

            <h2 class="text-4xl md:text-4xl font-bold text-[#102a43]">
                How We Grow Your Business Online
            </h2>
  <div class="w-24 h-1.5 bg-[#28963D] mx-auto mt-4 rounded-full"></div>
            <p class="text-black mt-5 max-w-3xl mx-auto">
               We help businesses expand online presence, attract targeted customers, and achieve consistent growth through reliable and performance-focused marketing strategies.
            </p>

        </div>

        <!-- Top Content -->
        <div class="grid md:grid-cols-2 gap-12 items-center mb-20">

            <!-- Image -->
            <div class="relative animate-slide-left">

                <div class="absolute -top-6 -left-6 w-20 h-20 bg-[#28963D] rounded-xl rotate-12 animate-float"></div>

                <img
                    src="https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&w=900"
                    class="rounded-2xl shadow-2xl w-full transform transition duration-500 hover:scale-105"
                >

            </div>

            <!-- Text -->
            <div class="space-y-6 animate-fade-up">

                <h3 class="text-2xl font-semibold text-[#102a43]">
                    Advanced Marketing Solutions for Modern Businesses
                </h3>

                <p class="text-gray-600">
                   We provide advanced digital marketing solutions designed to help modern businesses grow in today’s competitive online environment. Our team uses innovative strategies, data analysis, and creative campaigns to improve brand visibility and attract the right audience. From search engine optimization and social media management to paid advertising and content marketing, we focus on delivering measurable results.
                </p>

                <p class="text-gray-600">
                 By regularly tracking campaign performance and making data-driven improvements, we help your business stay competitive in the digital world. Our continuous optimization process ensures better visibility, higher customer engagement, and improved return on investment. This approach supports steady growth and helps your brand adapt to changing market trends successfully.
                </p>

            </div>

        </div>

        <!-- Timeline Steps -->

<body class="bg-gray-100">

<div class="max-w-7xl mx-auto  pb-10 px-6 relative">

    <!-- Timeline Line -->
    <div class="hidden md:block absolute top-10 left-0 right-0 h-1 bg-black/50
                animate-[growLine_1.2s_ease_forwards] origin-left">
    </div>

    <div class="grid md:grid-cols-4 gap-10 text-center">

        <!-- Step 1 -->
        <div class="opacity-0 translate-y-10 transition-all duration-700 step
                    hover:-translate-y-2 hover:scale-105">

            <div class="w-20 h-20 flex items-center justify-center mx-auto
                        bg-green-600 text-white rounded-full
                        text-xl font-bold shadow-lg animate-[bounce_6s_infinite]">
                1
            </div>

            <h4 class="mt-4 font-semibold text-gray-800">
                Market Research
            </h4>

            <p class="text-gray-600 text-sm mt-2">
                Understanding customer needs, trends, and competitive market insights.
            </p>

        </div>

        <!-- Step 2 -->
        <div class="opacity-0 translate-y-10 transition-all duration-700 delay-200 step
                    hover:-translate-y-2 hover:scale-105">

            <div class="w-20 h-20 flex items-center justify-center mx-auto
                        bg-yellow-400 text-black rounded-full
                        text-xl font-bold shadow-lg animate-[bounce_3s_infinite]">
                2
            </div>

            <h4 class="mt-4 font-semibold text-gray-800">
                Strategy Planning
            </h4>

            <p class="text-gray-600 text-sm mt-2">
               Creating clear goals and effective marketing action plans.
            </p>

        </div>

        <!-- Step 3 -->
        <div class="opacity-0 translate-y-10 transition-all duration-700 delay-300 step
                    hover:-translate-y-2 hover:scale-105">

            <div class="w-20 h-20 flex items-center justify-center mx-auto
                        bg-green-600 text-white rounded-full
                        text-xl font-bold shadow-lg animate-[bounce_3s_infinite]">
                3
            </div>

            <h4 class="mt-4 font-semibold text-gray-800">
                Campaign Execution
            </h4>

            <p class="text-gray-600 text-sm mt-2">
                Launching targeted campaigns across multiple digital platforms successfully.
            </p>

        </div>

        <!-- Step 4 -->
        <div class="opacity-0 translate-y-10 transition-all duration-700 delay-500 step
                    hover:-translate-y-2 hover:scale-105">

            <div class="w-20 h-20 flex items-center justify-center mx-auto
                        bg-yellow-400 text-black rounded-full
                        text-xl font-bold shadow-lg animate-[bounce_3s_infinite]">
                4
            </div>

            <h4 class="mt-4 font-semibold text-gray-800">
                Performance Optimization
            </h4>

            <p class="text-gray-600 text-sm mt-2">
                Improving performance using data analysis and continuous adjustments.
            </p>

        </div>

    </div>

</div>


<!-- Scroll Animation Script -->

<script>

document.addEventListener("DOMContentLoaded", function () {

  const steps = document.querySelectorAll(".step");

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {

        entry.target.classList.remove("opacity-0", "translate-y-10");
        entry.target.classList.add("opacity-100", "translate-y-0");

      }
    });
  });

  steps.forEach(step => observer.observe(step));

});

</script>


</section>