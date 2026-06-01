<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Banner Slider</title>

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Swiper CSS -->
<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
/>

</head>

<body class="font-sans">

<!-- ================= Banner Section START ================= -->

<div class="swiper mySwiper w-full h-[90vh]">

    <div class="swiper-wrapper">

        <!-- Banner 1 -->
        <div class="swiper-slide relative">

            <img
                src="/Digital-Market/Image/Banner/1.jpg"
                alt="Banner 1"
                class="w-full h-[90vh] object-cover"
            >

            <!-- Overlay -->
            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">

                <div class="text-center text-white px-6">

                    <h1 class="text-4xl md:text-6xl font-bold mb-4">
                        Digital Marketing Solutions
                    </h1>

                    <p class="text-lg md:text-xl">
                        Grow your business with modern marketing strategies
                    </p>

                </div>

            </div>

        </div>

        <!-- Banner 2 -->
        <div class="swiper-slide relative">

            <img
                src="/Digital-Market/Image/Banner/2.jpg"
                alt="Banner 2"
                class="w-full h-[90vh] object-cover"
            >

            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">

                <div class="text-center text-white px-6">

                    <h1 class="text-4xl md:text-6xl font-bold">
                        Professional SEO Services
                    </h1>

                </div>

            </div>

        </div>

        <!-- Banner 3 -->
        <div class="swiper-slide relative">

            <img
                src="/Digital-Market/Image/Banner/3.jpg"
                alt="Banner 3"
                class="w-full h-[90vh] object-cover"
            >

            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">

                <div class="text-center text-white px-6">

                    <h1 class="text-4xl md:text-6xl font-bold">
                        Build Your Online Presence
                    </h1>

                </div>

            </div>

        </div>

    </div>

    <!-- Navigation Arrows -->
    <div class="swiper-button-next text-white"></div>
    <div class="swiper-button-prev text-white"></div>

    <!-- Pagination -->
    <div class="swiper-pagination"></div>

</div>

<!-- ================= Banner Section END ================= -->

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>

var swiper = new Swiper(".mySwiper", {

    loop: true,

    autoplay: {
        delay: 4000,
        disableOnInteraction: false,
    },

    speed: 1000,

    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },

    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    }

});

</script>

</body>
</html>