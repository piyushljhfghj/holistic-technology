<!-- Intro Section -->
<section class="bg-white text-slate-900 py-16 sm:py-20 px-4 sm:px-8 lg:px-24 font-sans">
    <div class="max-w-7xl mx-auto">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <div class="lg:col-span-6">
                <span class="inline-flex items-center gap-2 px-3 py-1 bg-[#0ea5e9]/10 border border-[#0ea5e9]/20 rounded-full text-xs font-semibold text-[#0180be] mb-5 tracking-wider uppercase">
                    Outsourced Engineering
                </span>
                <h2 class="text-3xl sm:text-4xl font-black text-[#0B1B3D] tracking-tight leading-tight">
                    Your Design Office Partner, On Demand
                </h2>
                <p class="text-slate-600 mt-5 leading-relaxed">
                    Holistic Technology LLP offers dedicated CAD and design automation services that help manufacturing and engineering businesses save time and reduce costs. Our capabilities span CAD customization, parametric modelling, 2D drafting, 3D modelling, CAD conversion, 3D scanning, photorealistic rendering, and reverse engineering &mdash; delivered by a team that understands both design intent and shop-floor reality.
                </p>
                <p class="text-slate-600 mt-4 leading-relaxed">
                    CAD customization means extending your standard CAD software with tools and workflows built around how your team actually works. We help you add capabilities your default software doesn&rsquo;t offer, automate repetitive modelling and drafting tasks, cut down on manual design errors, and keep your software and hardware talking to each other &mdash; so your engineers spend less time on repetitive work and more time on high-value design.
                </p>
            </div>

            <div class="lg:col-span-6 grid sm:grid-cols-2 gap-4">
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6">
                    <p class="text-3xl font-black text-[#0180be]">01</p>
                    <h3 class="font-bold text-lg mt-3">Faster Design Cycles</h3>
                    <p class="text-sm text-slate-500 mt-2 leading-relaxed">Automated, repeatable workflows that shrink design cycle time.</p>
                </div>
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6">
                    <p class="text-3xl font-black text-[#0180be]">02</p>
                    <h3 class="font-bold text-lg mt-3">Fewer Manual Errors</h3>
                    <p class="text-sm text-slate-500 mt-2 leading-relaxed">Rule-based automation that reduces repetitive tasks and rework.</p>
                </div>
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6">
                    <p class="text-3xl font-black text-[#0180be]">03</p>
                    <h3 class="font-bold text-lg mt-3">Quicker Turnaround</h3>
                    <p class="text-sm text-slate-500 mt-2 leading-relaxed">Faster response to customer design change requests.</p>
                </div>
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6">
                    <p class="text-3xl font-black text-[#0180be]">04</p>
                    <h3 class="font-bold text-lg mt-3">Digitized Outputs</h3>
                    <p class="text-sm text-slate-500 mt-2 leading-relaxed">Clean 2D drawings and 3D models with better speed and accuracy.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Grid (dropdown target) -->
<section id="cad-design-services" class="bg-slate-50 text-slate-900 py-16 sm:py-20 px-4 sm:px-8 lg:px-24 font-sans scroll-mt-28">
    <div class="max-w-7xl mx-auto">
        <div class="max-w-2xl mb-10">
            <span class="text-xs font-bold tracking-[0.3em] text-[#0180be] uppercase">Our Services</span>
            <h2 class="text-3xl sm:text-4xl font-black text-[#0B1B3D] mt-3">CAD & Design Automation Services</h2>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php
            $cadServices = [
                ['DriveWorks Implementation', 'End-to-end setup of DriveWorks to automate your design and quoting workflows.'],
                ['DriveWorks Support', 'Ongoing troubleshooting, upgrades, and rule maintenance for existing DriveWorks projects.'],
                ['DriveWorks Training', 'Hands-on training so your team can build and maintain automation rules independently.'],
                ['CAD Customization', 'Custom forms, toolbars, macros, and workflows built around your design process.'],
                ['Engineering Services', 'General mechanical engineering support across design, analysis, and documentation.'],
                ['Solidworks Modeling', 'Detailed 3D part and assembly modelling in SolidWorks.'],
                ['Sheet Metal Design', 'Manufacturable sheet metal parts with accurate flat patterns and bend data.'],
                ['Millwork Design & Drafting', 'Shop drawings and cut lists for custom millwork and fabrication projects.'],
                ['CAD Conversion', 'Converting between CAD formats and legacy drawings into usable native files.'],
                ['Reverse Engineering', '3D scan-to-CAD modelling from physical parts and existing components.'],
                ['3D Animation', 'Assembly sequences and product animations for training and presentations.'],
                ['3D Visualization', 'Photorealistic renders for marketing, proposals, and design reviews.'],
            ];
            foreach ($cadServices as $service):
            ?>
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="w-10 h-10 rounded-xl bg-[#0ea5e9]/10 text-[#0180be] flex items-center justify-center mb-4">
                    <i class="fa-solid fa-diagram-project text-sm"></i>
                </div>
                <h3 class="font-bold text-slate-900"><?php echo htmlspecialchars($service[0], ENT_QUOTES, 'UTF-8'); ?></h3>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed"><?php echo htmlspecialchars($service[1], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Capability Categories -->
<section class="bg-white text-slate-900 py-16 sm:py-20 px-4 sm:px-8 lg:px-24 font-sans">
    <div class="max-w-7xl mx-auto">
        <div class="max-w-2xl mb-10">
            <span class="text-xs font-bold tracking-[0.3em] text-[#0180be] uppercase">Capabilities</span>
            <h2 class="text-3xl sm:text-4xl font-black text-[#0B1B3D] mt-3">Custom CAD Automation Capabilities</h2>
        </div>

        <div class="grid sm:grid-cols-2 gap-x-10 gap-y-8">
            <?php
            $capabilities = [
                ['Custom CAD Automation', ['Design and implement automation that streamlines repetitive modelling tasks', 'Enhance workflows and reduce manual workload']],
                ['User Interface (UI) Customization', ['Tailor the CAD interface to match your team\'s specific needs', 'Improve day-to-day usability and design efficiency']],
                ['Parametric Modelling', ['Build parametric models that make design changes fast and predictable', 'Increase flexibility across product variants']],
                ['Integration With Third-Party Tools', ['Connect your CAD software with other tools and systems', 'Ensure clean data exchange across your engineering stack']],
                ['Scripting & Macros', ['Develop custom scripts and macros for repetitive actions', 'Provide shortcuts and automation for common design tasks']],
            ];
            foreach ($capabilities as $cap):
            ?>
            <div>
                <h3 class="font-bold text-lg text-[#0B1B3D] border-b border-slate-200 pb-3 mb-3"><?php echo htmlspecialchars($cap[0], ENT_QUOTES, 'UTF-8'); ?></h3>
                <ul class="space-y-2">
                    <?php foreach ($cap[1] as $point): ?>
                    <li class="flex items-start gap-3 text-sm text-slate-600">
                        <span class="w-5 h-5 rounded-full bg-[#0ea5e9] text-white flex items-center justify-center shrink-0 mt-0.5"><i class="fa-solid fa-check text-[10px]"></i></span>
                        <?php echo htmlspecialchars($point, ENT_QUOTES, 'UTF-8'); ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="bg-[#0b0f19] text-white py-16 sm:py-20 px-4 sm:px-8 lg:px-24 font-sans">
    <div class="max-w-7xl mx-auto">
        <div class="max-w-2xl mb-10">
            <span class="text-xs font-bold tracking-[0.3em] text-[#0ea5e9] uppercase">Why Us</span>
            <h2 class="text-3xl sm:text-4xl font-black mt-3">Why Choose Holistic Technology LLP for CAD Customization</h2>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php
            $whyUs = [
                'Experienced team of CAD customization specialists',
                'Proven track record across manufacturing and engineering clients',
                'Collaborative approach to understanding and meeting your requirements',
                'Continuous support and updates for every customized solution',
            ];
            foreach ($whyUs as $point):
            ?>
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5">
                <span class="w-8 h-8 rounded-lg bg-[#0ea5e9]/15 text-[#0ea5e9] flex items-center justify-center mb-3"><i class="fa-solid fa-check text-sm"></i></span>
                <p class="text-sm text-slate-300 leading-relaxed"><?php echo htmlspecialchars($point, ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Features & Examples -->
<section class="bg-slate-50 py-16 sm:py-20 px-4 sm:px-8 lg:px-24 font-sans">
    <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-12">

        <div>
            <span class="text-xs font-bold tracking-[0.3em] text-[#0180be] uppercase">Features</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#0B1B3D] mt-3 mb-6">Features Of Our CAD Customization Work</h2>
            <ul class="space-y-3">
                <?php
                $features = [
                    'Custom forms, toolbars, and menus built into your CAD software',
                    'Automation of repetitive, rule-based design tasks',
                    'Reduced design time and fewer manual errors',
                    'Customer design rules and logic built directly into your workflow',
                    'Automated BOM generation and drawing creation',
                    'Excel-driven, data-based drawing generation',
                ];
                foreach ($features as $feature):
                ?>
                <li class="flex items-start gap-3 text-sm text-slate-700">
                    <span class="w-5 h-5 rounded-full bg-[#0ea5e9] text-white flex items-center justify-center shrink-0 mt-0.5"><i class="fa-solid fa-check text-[10px]"></i></span>
                    <?php echo htmlspecialchars($feature, ENT_QUOTES, 'UTF-8'); ?>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div>
            <span class="text-xs font-bold tracking-[0.3em] text-[#0180be] uppercase">Examples</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#0B1B3D] mt-3 mb-6">What Our CAD Automation Covers</h2>
            <ul class="space-y-3">
                <?php
                $examples = [
                    'Process automation across the design workflow',
                    'Automated detailing and drafting',
                    'API-driven macros and toolbar personalization',
                    'Custom reporting, analysis, and data integration',
                    'PDM, SAP, and SQL server integration tools',
                    'Knowledge-based tools and automated product variants',
                ];
                foreach ($examples as $example):
                ?>
                <li class="flex items-start gap-3 text-sm text-slate-700">
                    <span class="w-5 h-5 rounded-full bg-[#0ea5e9] text-white flex items-center justify-center shrink-0 mt-0.5"><i class="fa-solid fa-check text-[10px]"></i></span>
                    <?php echo htmlspecialchars($example, ENT_QUOTES, 'UTF-8'); ?>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>

    </div>
</section>

<!-- CTA -->
<section class="bg-[#0B1B3D] text-white py-16 px-4 sm:px-8 lg:px-24 font-sans">
    <div class="max-w-5xl mx-auto text-center">
        <h2 class="text-3xl sm:text-4xl font-black">Discuss Your CAD & Design Automation Requirement</h2>
        <p class="text-slate-300 mt-4 max-w-2xl mx-auto leading-relaxed">Tell us about your current CAD workflow and where it's slowing you down. We'll help you find the right automation and customization approach.</p>
        <a href="/ContactUsPage/ContactUsFiles.php?subject=CAD%20%26%20Design%20Automation%20Requirement#contact-form" class="inline-flex mt-8 px-7 py-4 rounded-xl bg-[#0ea5e9] text-white font-bold hover:bg-[#0180be] transition">Discuss Your Requirement</a>
    </div>
</section>
