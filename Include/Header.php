<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Holistic Technology LLP</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/Image/logo.png">
    <link rel="shortcut icon" type="image/png" href="/Image/logo.png">
    <link rel="apple-touch-icon" href="/Image/logo.png">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>

        html,
        body {
            max-width: 100%;
            overflow-x: hidden;
        }

        /* Dropdown Hover */
        .group:hover .group-hover\:block {
            display: block;
        }

        /* Nav Link Hover Line */
        .nav-link {
            position: relative;
            transition: all 0.3s;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: #5b96ca;
            transition: 0.3s;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .site-container {
            width: min(100%, 1480px);
            margin: 0 auto;
        }

        .products-menu {
            max-height: min(70vh, 560px);
            overflow-y: auto;
        }

        .mobile-menu {
            display: none;
        }

        .mobile-menu.is-open {
            display: block;
        }

        @media (max-width: 1279px) {
            .desktop-nav-list {
                gap: 1.25rem;
                font-size: 1.05rem;
            }

            .desktop-call-btn {
                padding-left: 1.1rem;
                padding-right: 1.1rem;
            }
        }

        @media (max-width: 1279px) {
            .site-logo {
                height: 4rem;
            }

            .mobile-menu {
                border-top: 1px solid #e5e7eb;
                background: #ffffff;
                box-shadow: 0 18px 35px rgba(15, 23, 42, 0.14);
            }

            .mobile-products-panel {
                max-height: 45vh;
                overflow-y: auto;
            }
        }

        @media (max-width: 767px) {
            .site-logo {
                height: 3.5rem;
            }
        }

    </style>

</head>

<body class="font-sans">

<!-- Top Bar -->

<div class="bg-[#062C71] text-white py-2 hidden md:block border-b border-green-700">

    <div class="site-container px-4 flex flex-wrap gap-3 justify-between items-center text-sm">

        <div class="flex flex-wrap gap-x-6 gap-y-2">

            <a href="https://www.google.com/maps/search/?api=1&query=Noida+Sector+10+C-79" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-white hover:text-sky-200 transition">
                <i class="fas fa-location-dot"></i>
                Noida, Sector 10, C-79
            </a>

            <span class="flex items-center gap-2">
                <i class="fas fa-phone"></i>
                <a href="tel:+919661211199" class="text-white hover:text-sky-200 transition">+91 96612 11199</a>
                <span class="text-gray-400 mx-1">|</span>
                <a href="tel:+917520201199" class="text-white hover:text-sky-200 transition">+91 75202 01199</a>
            </span>

            <a href="mailto:info@htechllp.com" class="flex items-center gap-2 text-white hover:text-sky-200 transition">
                <i class="fas fa-envelope"></i>
                info@htechllp.com
            </a>

        </div>

        <div class="flex items-center gap-2">
            <a href="https://www.instagram.com/htechllpcom/" target="_blank" rel="noopener noreferrer" class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition" title="Instagram"><i class="fab fa-instagram text-xs"></i></a>
            <a href="https://youtube.com/@holistictechnologyllp?si=bS2dHqupzgMoEIXK" target="_blank" rel="noopener noreferrer" class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition" title="YouTube"><i class="fab fa-youtube text-xs"></i></a>
        </div>

    </div>

</div>

<!-- Header -->

<header class="bg-white text-black sticky top-0 z-50 shadow-xl">

<div class="site-container px-3 sm:px-5 py-3 flex justify-between items-center gap-4">

    <!-- Logo -->

    <div class="shrink-0">

        <a href="index.php">
                <img src="/Image\logo.png"
                alt="Holistic-Technology"
                class="site-logo h-20 object-contain"
            >

        </a>

    </div>

    <!-- Navigation -->

    <nav class="hidden xl:block min-w-0">

        <ul class="desktop-nav-list flex items-center gap-5 xl:gap-7 2xl:gap-8 font-medium text-lg xl:text-xl whitespace-nowrap">

            <!-- Home -->

            <li>
                <a href="/index.php" class="nav-link hover:text-blue-950">
                    Home
                </a>
            </li>

            <!-- About -->

            <li>
                <a href="/AboutUsPage/Aboutus.php" class="nav-link hover:text-blue-950">
                    About Us
                </a>
            </li>

            <li>
                <a href="/RoboticSolutionsPage/RoboticSolutionsFile.php" class="nav-link hover:text-blue-950">
                    Robotic Solutions
                </a>
            </li>

            <!-- CAD & Design Services Dropdown -->

            <li class="relative group hover:text-blue-950 cursor-pointer py-2">
                    CAD & Design Services
                    <i class="fas fa-caret-down text-xs"></i>

                <ul class="products-menu absolute top-full left-1/2 -translate-x-1/2 bg-white text-black w-80 max-w-[calc(100vw-2rem)] shadow-2xl rounded-b-lg hidden group-hover:block border-t-4 border-blue-950 text-base xl:text-lg whitespace-normal">

                    <li>
                        <a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block px-5 py-3 leading-snug hover:bg-blue-50 hover:text-blue-950 transition border-b border-gray-100">
                            DriveWorks Implementation
                        </a>
                    </li>
                    <li>
                        <a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition border-b border-gray-100">
                            DriveWorks Support
                        </a>
                    </li>
                    <li>
                        <a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition border-b border-gray-100">
                            DriveWorks Training
                        </a>
                    </li>
                    <li>
                        <a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition border-b border-gray-100">
                            CAD Customization
                        </a>
                    </li>
                    <li>
                        <a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition border-b border-gray-100">
                            Engineering Services
                        </a>
                    </li>
                    <li>
                        <a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition border-b border-gray-100">
                            Solidworks Modeling
                        </a>
                    </li>
                    <li>
                        <a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition border-b border-gray-100">
                            Sheet Metal Design
                        </a>
                    </li>
                    <li>
                        <a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition border-b border-gray-100">
                            Millwork Design & Drafting Services
                        </a>
                    </li>
                    <li>
                        <a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition border-b border-gray-100">
                            CAD Conversion
                        </a>
                    </li>
                    <li>
                        <a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition border-b border-gray-100">
                            Reverse Engineering
                        </a>
                    </li>
                    <li>
                        <a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition border-b border-gray-100">
                            3D Animation
                        </a>
                    </li>
                    <li>
                        <a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition">
                            3D Visualization
                        </a>
                    </li>

                </ul>

            </li>

             <!-- Products Dropdown -->

            <li class="relative group hover:text-blue-950 cursor-pointer py-2">
                    <a href="/ProductsPage/ProductsFile.php" class="nav-link hover:text-blue-950">Products</a>
                    <i class="fas fa-caret-down text-xs"></i>

                <ul class="products-menu absolute top-full left-1/2 -translate-x-1/2 bg-white text-black w-72 max-w-[calc(100vw-2rem)] shadow-2xl rounded-b-lg hidden group-hover:block border-t-4 border-blue-950 text-base xl:text-lg whitespace-normal">

                    <li>
                        <a href="/ProductsPage/ProductsFile.php" class="block px-5 py-3 leading-snug font-bold text-blue-950 hover:bg-blue-50 transition border-b border-gray-100">
                            View All Products
                        </a>
                    </li>

                    <li>
                        <a href="/ProductsPage/ProductsFile.php#assembly-line-conveyor" class="block px-5 py-3 leading-snug hover:bg-blue-50 hover:text-blue-950 transition border-b border-gray-100">
                            Assembly Line Conveyor
                        </a>
                    </li>
                    <li>
                        <a href="/ProductsPage/ProductsFile.php#robotics-cnc-tending-machine" class="block px-5 py-3 leading-snug hover:bg-blue-50 hover:text-blue-950 transition border-b border-gray-100">
                            Robotics CNC Tending Machine
                        </a>
                    </li>

                    <li>
                        <a href="/index.php#products" class="block px-5 py-3 leading-snug hover:bg-blue-50 hover:text-blue-950 transition border-b border-gray-100">
                            Automotive Industries
                        </a>
                    </li>

                    <li>
                        <a href="/index.php#products" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition border-b border-gray-100">
                            SPM (Special Purpose Machines)
                        </a>
                    </li>

                    <li>
                        <a href="/index.php#products" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition border-b border-gray-100">
                            Ultrasonic Tube
                        </a>
                    </li>

                    <li>
                        <a href="/index.php#products" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition border-b border-gray-100">
                            Sealing & Filling Machines
                        </a>
                    </li>

                    <li>
                        <a href="/index.php#products" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition">
                            Material Movement Solutions
                        </a>
                    </li>
                    <li>
                        <a href="/index.php#products" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition">
                            Cosmetic & Pharmaceutical Machines
                        </a>
                    </li>


                    <li>
                        <a href="/index.php#products" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition">
                            Others
                        </a>
                    </li>

                </ul>

            </li>
            
            <li class="relative group hover:text-blue-950 cursor-pointer py-2">
                    <a href="/VideosSection/VideosSectionFile.php" class="nav-link hover:text-blue-950">Videos</a>
                    <i class="fas fa-caret-down text-xs"></i>

                <ul class="products-menu absolute top-full left-1/2 -translate-x-1/2 bg-white text-black w-72 max-w-[calc(100vw-2rem)] shadow-2xl rounded-b-lg hidden group-hover:block border-t-4 border-blue-950 text-base xl:text-lg whitespace-normal">

                    <li>
                        <a href="/VideosSection/VideosSectionFile.php" class="block px-5 py-3 leading-snug font-bold text-blue-950 hover:bg-blue-50 transition border-b border-gray-100">
                            View All Videos
                        </a>
                    </li>
                    <li>
                        <a href="/VideosSection/VideosSectionFile.php#wire-cutting-and-stripping-machine" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition border-b border-gray-100">
                            Wire Cutting and Stripping Machine
                        </a>
                    </li>
                    <li>
                        <a href="/VideosSection/VideosSectionFile.php#robotics-automation-cnc-tending-machine" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition border-b border-gray-100">
                            Robotics Automation CNC Tending Machine
                        </a>
                    </li>
                    <li>
                        <a href="/VideosSection/VideosSectionFile.php#mcb-connectivity-testing-system" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition border-b border-gray-100">
                            MCB Connectivity Testing System
                        </a>
                    </li>
                    <li>
                        <a href="/VideosSection/VideosSectionFile.php#wire-leveling-machine" class="block px-5 py-3 leading-snug hover:bg-blue-100 hover:text-blue-950 transition">
                            Wire Leveling Machine
                        </a>
                    </li>

                </ul>

            </li>


     <li>
                <a href="/ContactUsPage\ContactUsFiles.php" class="nav-link hover:text-blue-950">
                    Contact Us
                </a>
            </li>

        </ul>

    </nav>

    <!-- Call Button -->

    <div class="hidden sm:block shrink-0">

        <a
            href="tel:+919661211199"
            class="desktop-call-btn bg-[#18C3AD] text-white px-6 py-2.5 rounded-full font-bold hover:bg-[#021b5d] transition duration-300 shadow-md"
        >

            Call Now

        </a>

    </div>

    <!-- Mobile Button -->

    <button class="xl:hidden text-2xl w-11 h-11 rounded-md border border-gray-200 flex items-center justify-center" onclick="toggleMenu()" aria-label="Toggle menu" aria-expanded="false" id="mobileMenuButton">

        <i class="fas fa-bars"></i>

    </button>

</div>

<nav id="mobileMenu" class="mobile-menu xl:hidden">
    <ul class="px-5 py-4 space-y-1 font-semibold text-slate-900">
        <li>
            <a href="/index.php" class="block rounded-md px-3 py-3 hover:bg-blue-50">Home</a>
        </li>
        <li>
            <a href="/AboutUsPage/Aboutus.php" class="block rounded-md px-3 py-3 hover:bg-blue-50">About Us</a>
        </li>
        <li>
            <a href="/RoboticSolutionsPage/RoboticSolutionsFile.php" class="block rounded-md px-3 py-3 hover:bg-blue-50">Robotic Solutions</a>
        </li>
        <li>
            <button type="button" class="w-full flex items-center justify-between rounded-md px-3 py-3 hover:bg-blue-50" onclick="toggleCadServicesMenu()">
                <span>CAD & Design Services</span>
                <i class="fas fa-caret-down text-xs"></i>
            </button>
            <ul id="mobileCadServicesMenu" class="mobile-products-panel hidden ml-3 mt-1 border-l border-blue-100 pl-3 text-sm text-slate-700">
                <li><a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">DriveWorks Implementation</a></li>
                <li><a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">DriveWorks Support</a></li>
                <li><a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">DriveWorks Training</a></li>
                <li><a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">CAD Customization</a></li>
                <li><a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">Engineering Services</a></li>
                <li><a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">Solidworks Modeling</a></li>
                <li><a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">Sheet Metal Design</a></li>
                <li><a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">Millwork Design & Drafting Services</a></li>
                <li><a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">CAD Conversion</a></li>
                <li><a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">Reverse Engineering</a></li>
                <li><a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">3D Animation</a></li>
                <li><a href="/CADServicesPage/CADServicesFile.php#cad-design-services" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">3D Visualization</a></li>
            </ul>
        </li>
        <li>
            <button type="button" class="w-full flex items-center justify-between rounded-md px-3 py-3 hover:bg-blue-50" onclick="toggleProductsMenu()">
                <span>Products</span>
                <i class="fas fa-caret-down text-xs"></i>
            </button>
            <ul id="mobileProductsMenu" class="mobile-products-panel hidden ml-3 mt-1 border-l border-blue-100 pl-3 text-sm text-slate-700">
                <li><a href="/ProductsPage/ProductsFile.php" class="block rounded-md px-3 py-2.5 font-bold text-blue-950 hover:bg-blue-50">View All Products</a></li>
                <li><a href="/ProductsPage/ProductsFile.php#assembly-line-conveyor" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">Assembly Line Conveyor</a></li>
                <li><a href="/ProductsPage/ProductsFile.php#robotics-cnc-tending-machine" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">Robotics CNC Tending Machine</a></li>
                <li><a href="/index.php#products" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">Automotive Industries</a></li>
                <li><a href="/index.php#products" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">SPM (Special Purpose Machines)</a></li>
                <li><a href="/index.php#products" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">Ultrasonic Tube</a></li>
                <li><a href="/index.php#products" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">Sealing & Filling Machines</a></li>
                <li><a href="/index.php#products" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">Material Movement Solutions</a></li>
                <li><a href="/index.php#products" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">Cosmetic & Pharmaceutical Machines</a></li>
                <li><a href="/index.php#products" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">Others</a></li>
            </ul>
        </li>
        <li>
            <button type="button" class="w-full flex items-center justify-between rounded-md px-3 py-3 hover:bg-blue-50" onclick="toggleVideosMenu()">
                <span>Videos</span>
                <i class="fas fa-caret-down text-xs"></i>
            </button>
            <ul id="mobileVideosMenu" class="mobile-products-panel hidden ml-3 mt-1 border-l border-blue-100 pl-3 text-sm text-slate-700">
                <li><a href="/VideosSection/VideosSectionFile.php" class="block rounded-md px-3 py-2.5 font-bold text-blue-950 hover:bg-blue-50">View All Videos</a></li>
                <li><a href="/VideosSection/VideosSectionFile.php#wire-cutting-and-stripping-machine" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">Wire Cutting and Stripping Machine</a></li>
                <li><a href="/VideosSection/VideosSectionFile.php#robotics-automation-cnc-tending-machine" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">Robotics Automation CNC Tending Machine</a></li>
                <li><a href="/VideosSection/VideosSectionFile.php#mcb-connectivity-testing-system" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">MCB Connectivity Testing System</a></li>
                <li><a href="/VideosSection/VideosSectionFile.php#wire-leveling-machine" class="block rounded-md px-3 py-2.5 hover:bg-blue-50">Wire Leveling Machine</a></li>
            </ul>
        </li>
        <li>
            <a href="/ContactUsPage\ContactUsFiles.php" class="block rounded-md px-3 py-3 hover:bg-blue-50">Contact Us</a>
        </li>
        <li class="sm:hidden pt-2">
            <a href="tel:+919661211199" class="block text-center bg-[#18C3AD] text-white px-5 py-3 rounded-full font-bold hover:bg-[#021b5d] transition duration-300 shadow-md">Call Now</a>
        </li>
    </ul>
</nav>

</header>

<script>

function toggleMenu() {
    const menu = document.getElementById('mobileMenu');
    const button = document.getElementById('mobileMenuButton');

    menu.classList.toggle('is-open');
    button.setAttribute('aria-expanded', menu.classList.contains('is-open') ? 'true' : 'false');
}

function toggleProductsMenu() {
    const menu = document.getElementById('mobileProductsMenu');
    menu.classList.toggle('hidden');
}

function toggleCadServicesMenu() {
    const menu = document.getElementById('mobileCadServicesMenu');
    menu.classList.toggle('hidden');
}

function toggleVideosMenu() {
    const menu = document.getElementById('mobileVideosMenu');
    menu.classList.toggle('hidden');
}

</script>

</body>
</html>
