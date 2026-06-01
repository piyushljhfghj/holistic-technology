<?php
$steps = [
    [
        "title" => "Concept",
        "desc" => "Researching your brand and sketching initial ideas to build a solid foundation.",
        "icon" => "M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"
    ],
    [
        "title" => "Design",
        "desc" => "Transforming concepts into high-fidelity visuals using premium design principles.",
        "icon" => "M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"
    ],
    [
        "title" => "Review",
        "desc" => "Collaborative feedback loop to refine every pixel until it aligns with your vision.",
        "icon" => "M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
    ],
    [
        "title" => "Final Delivery",
        "desc" => "Handoff of all source files, assets, and documentation ready for launch.",
        "icon" => "M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
    ]
];
?>

<section class="bg-[#dcfce7] py-10 px-4">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-6">
            <h2 class="text-4xl font-black text-slate-900 mb-4">Our Design <span class="text-green-600">Process</span></h2>
            <p class="text-slate-500 max-w-lg mx-auto">A streamlined workflow designed to deliver excellence from initial thought to the final pixel.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
            
            <div class="hidden md:block absolute top-10 left-0 w-full h-1.5 bg-gray-600 z-0"></div>

            <?php foreach ($steps as $index => $step): ?>
                <div class="relative z-10 text-center group">
                    <div class="w-20 h-20 bg-white border-4 border-black-300 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:border-green-500 group-hover:scale-110 transition-all duration-300 shadow-sm">
                        <div class="w-14 h-14 bg-green-600 rounded-full flex items-center justify-center text-white shadow-lg">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo $step['icon']; ?>"></path>
                            </svg>
                        </div>
                    </div>

                    <h3 class="text-xl font-bold text-slate-900 mb-2"><?php echo $step['title']; ?></h3>
                    <p class="text-slate-500 text-base leading-relaxed px-4">
                        <?php echo $step['desc']; ?>
                    </p>

                    <div class="mt-4 inline-block px-3 py-1 bg-green-50 text-green-700 text-xs font-bold rounded-full uppercase tracking-widest">
                        Step 0<?php echo $index + 1; ?>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>