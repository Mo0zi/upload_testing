<?php
$categoryData = [
    'slug' => 'sports-wear',
    'title' => 'Sports Wear',
    'h1' => 'Custom Sportswear & Team Uniform Manufacturer in Sialkot',
    'metaTitle' => 'Sportswear & Sublimation Team Uniform Manufacturer Pakistan | Hassh Wears',
    'metaDescription' => 'Sportswear manufacturer in Sialkot, Pakistan producing custom sublimated football kits, soccer, basketball, cricket, baseball, hockey uniforms, cycling wear, and team tracksuits.',
    'heroImage' => 'images/cat_sportswear.png',
    'introKicker' => 'Sportswear Factory Sialkot &bull; Athletic & Teamwear',
    'introTitle' => 'Sublimation Sportswear & Custom Team Uniform Manufacturing',
    'introDesc' => 'Private label sportswear, club football kits, basketball, cricket, baseball & hockey uniforms, cycling wear, and running apparel engineered with moisture-wicking knits and fade-proof sublimation.',
    'subcategories' => [
        ['image' => 'images/team_jerseys.png', 'alt' => 'Custom sublimated football kits and soccer uniforms', 'title' => 'Team Jerseys & Kits', 'desc' => 'Football, soccer, basketball, cricket, baseball & hockey uniforms'],
        ['image' => 'images/training_tops.png', 'alt' => 'Custom athletic training tops, cycling wear and running apparel', 'title' => 'Training, Cycling & Running', 'desc' => 'Quick-dry training tees, cycling jerseys & running apparel'],
        ['image' => 'images/leggings_shorts.png', 'alt' => 'Compression shorts and athletic team bottoms', 'title' => 'Compression & Shorts', 'desc' => 'Four-way stretch nylon-spandex team compression & shorts'],
        ['image' => 'images/tracksuits_warmups.png', 'alt' => 'Custom club tracksuits and warm-up sets', 'title' => 'Tracksuits & Warm-Ups', 'desc' => 'Club zip jackets, warm-up pants & team travel sets'],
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
    'ctaTitle' => 'Ready to Produce Your Team Kits or Sportswear Line?',
    'ctaDesc' => 'Request fabric swatches, custom sublimation jersey pricing, or a bulk club quote.',
    'whatsappText' => "Hi, I'm interested in Sports Wear manufacturing with Hassh Wears.",
    'relatedLinks' => [
        ['href' => 'activewear-gymwear.php', 'label' => 'Activewear & Gym Wear Manufacturer'],
        ['href' => 'fightwear-mma.php', 'label' => 'Fightwear, MMA & Boxing Apparel'],
        ['href' => 'manufacturing-guide.php', 'label' => 'How Custom Sports Uniforms Are Made'],
    ],
];
require __DIR__ . '/../partials/category-page.php';
