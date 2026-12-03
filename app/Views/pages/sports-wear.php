<?php
$categoryData = [
    'slug' => 'sports-wear',
    'title' => 'Sports Wear',
    'metaDescription' => 'Custom Sports Wear Manufacturing at Hassh Wears. Sublimated team jerseys, compression tights, gym leggings, shorts, and tracksuits.',
    'heroImage' => 'images/cat_sportswear.png',
    'introKicker' => 'Athletic & Teamwear',
    'introTitle' => 'Performance Sportswear Manufacturing',
    'introDesc' => 'Engineered activewear and team uniforms with moisture-wicking knits, flatlock seam construction, and fade-proof sublimation.',
    'subcategories' => [
        ['image' => 'images/team_jerseys.png', 'alt' => 'Sublimated team jerseys', 'title' => 'Team Jerseys', 'desc' => 'Breathable interlock and mesh performance knits'],
        ['image' => 'images/training_tops.png', 'alt' => 'Training tops and tees', 'title' => 'Training Tops', 'desc' => 'Lightweight quick-dry athletic tees and tanks'],
        ['image' => 'images/leggings_shorts.png', 'alt' => 'Compression leggings and shorts', 'title' => 'Leggings & Shorts', 'desc' => 'Four-way stretch nylon-spandex compression'],
        ['image' => 'images/tracksuits_warmups.png', 'alt' => 'Athletic tracksuits', 'title' => 'Tracksuits & Warm-Ups', 'desc' => 'Zip jackets, training pants, and team sets'],
    ],
    'capabilities' => [
        [
            'title' => 'Full-Bleed Sublimation & Heat Transfers',
            'paragraphs' => [
                'Our digital dye-sublimation lines infuse team colors, gradients, and player numbers directly into polyester fibers so graphics never crack, peel, or block airflow.',
                'For cotton-poly and nylon activewear, we apply stretchable silicone, matte vinyl, and reflective safety transfers.',
            ],
            'bullets' => ['All-Over Fade-Proof Sublimation', 'Reflective & Silicone Active Logos', 'Individual Player Names & Numbering'],
            'image' => 'images/printing.png',
            'alt' => 'Sportswear sublimation printing',
        ],
        [
            'title' => '4-Way Stretch Fabrics & Flatlock Seams',
            'paragraphs' => [
                'Activewear requires squat-proof opacity, recovery after repeated stretch, and chafe-free seams.',
                'We stitch compression and gym sets on 4-needle 6-thread flatlock machines using 220–320 GSM nylon-spandex and polyester-elastane blends.',
            ],
            'bullets' => ['4-Needle Flatlock Chafe-Free Seams', 'Moisture-Wicking & Anti-Odor Finishes', '220–320 GSM Nylon & Poly-Elastane'],
            'image' => 'images/stitching2.jpg',
            'alt' => 'Flatlock sportswear stitching',
        ],
    ],
    'specs' => [
        ['product' => 'Sublimated Team Jerseys', 'moq' => '10 pcs', 'leadTime' => '2–3 Weeks', 'customization' => 'Full Sublimation, Mesh Panels, Names'],
        ['product' => 'Compression Tights & Leggings', 'moq' => '10 pcs', 'leadTime' => '3–4 Weeks', 'customization' => 'Flatlock Seams, Silicone Logos, Waistbands'],
        ['product' => 'Gym Shorts & Training Tees', 'moq' => '10 pcs', 'leadTime' => '2–3 Weeks', 'customization' => 'Zipper Pockets, Heat Transfer, Labels'],
        ['product' => 'Team Tracksuits', 'moq' => '10 pcs', 'leadTime' => '3–4 Weeks', 'customization' => 'Embroidery, Sublimation, Reflective Piping'],
    ],
    'faqs' => [
        ['question' => 'Can you customize individual team names and numbers?', 'answer' => 'Yes. Sublimated team kits support unique player names, numbers, and roster sizing within a single order.'],
        ['question' => 'What fabrics do you use for gym leggings and sports bras?', 'answer' => 'We use 240–320 GSM nylon-spandex and polyester-elastane blends tested for opacity, stretch recovery, and sweat wicking.'],
        ['question' => 'Do you offer private label gym wear packaging?', 'answer' => 'Yes, including heat-seal care labels (tagless inside necks), silicone hang tags, and custom polybags.'],
    ],
    'ctaTitle' => 'Ready to Produce Your Activewear or Team Kits?',
    'ctaDesc' => 'Request fabric swatches, sample pricing, or a bulk production quote.',
    'whatsappText' => "Hi, I'm interested in Sports Wear manufacturing with Hassh Wears.",
];
require __DIR__ . '/../partials/category-page.php';
