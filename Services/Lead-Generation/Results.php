<?php
$stats = [
    ['value' => '500+', 'label' => 'Leads Monthly'],
    ['value' => '40%', 'label' => 'Conversion Rate'],
    ['value' => '3x', 'label' => 'Qualified Leads'],
    ['value' => '250%', 'label' => 'Growth'],
];
?>

<section class="py-10 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        
        <!-- Heading -->
        <div class="text-center mb-12">
            <h2 class="text-4xl md:text-4xl font-bold text-gray-900">
                Proven Results That <span class="text-green-600">Drive Growth</span>
            </h2>
        </div>

        <!-- Stats Row -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-8">
            <?php foreach ($stats as $stat): ?>
                <div class="text-center p-6 border-b-4 border-emerald-500 bg-emerald-50 rounded-xl transition-transform hover:scale-105">
                    <div class="text-4xl md:text-5xl font-black text-green-700 mb-2">
                        <?= $stat['value'] ?>
                    </div>
                    <div class="text-sm md:text-base font-semibold text-gray-600 uppercase tracking-wide">
                        <?= $stat['label'] ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
    </div>
</section>