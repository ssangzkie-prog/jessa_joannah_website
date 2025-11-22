<?php
function getServices() {
    // Sample services data - replace with your database query
    return [
        [
            'id' => 1,
            'name' => 'Bridal Makeup',
            'price' => 2500.00,
            'duration' => '2-3 hours',
            'features' => 'Full face makeup|False eyelashes|Touch-up kit|Hair styling consultation'
        ],
        [
            'id' => 2,
            'name' => 'Debut Makeup',
            'price' => 2000.00,
            'duration' => '2 hours',
            'features' => 'Full face makeup|False eyelashes|Color consultation|Pre-event skin prep advice'
        ],
        [
            'id' => 3,
            'name' => 'Editorial Makeup',
            'price' => 3000.00,
            'duration' => '3-4 hours',
            'features' => 'Creative makeup design|Photoshoot ready|Multiple looks|Professional lighting consultation'
        ],
        [
            'id' => 4,
            'name' => 'Special Events',
            'price' => 1500.00,
            'duration' => '1.5 hours',
            'features' => 'Full face makeup|Long-lasting formula|Skin prep|Color matching'
        ]
    ];
}

function getProducts($limit = 4) {
    // Sample products data - replace with your database query
    return [
        [
            'id' => 1,
            'name' => 'Matte Lipstick Set',
            'category' => 'Lip Products',
            'price' => 899.00
        ],
        [
            'id' => 2,
            'name' => 'Foundation Palette',
            'category' => 'Face Products',
            'price' => 1200.00
        ],
        [
            'id' => 3,
            'name' => 'Eyeshadow Collection',
            'category' => 'Eye Products',
            'price' => 1500.00
        ],
        [
            'id' => 4,
            'name' => 'Makeup Brushes Set',
            'category' => 'Tools',
            'price' => 1800.00
        ]
    ];
}
?>