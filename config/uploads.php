<?php

return [
    'directories'            => ['products', 'categories', 'variants'],
    'max_bytes'              => 5 * 1024 * 1024,   // আপলোডের সর্বোচ্চ ফাইল সাইজ
    'max_pixels'             => 16_000_000,        // ≈ 4000×4000
    'min_side'               => 100,
    'max_dimension'          => 1600,              // এর বড় হলে ছোট করা হবে
    'quality'                => 82,
    'max_images_per_product' => 8,
];