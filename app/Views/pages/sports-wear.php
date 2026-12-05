<?php
$categoryData = [
    'slug' => 'sports-wear',
    'title' => 'Sports Wear',
    'h1' => 'Sportswear Manufacturer & Custom Team Uniform Factory',
    'metaTitle' => 'Sportswear Manufacturer Pakistan | Custom Team Uniforms | Hassh Wears',
    'metaDescription' => 'Leading sportswear manufacturer in Sialkot, Pakistan producing custom sublimated football kits, soccer, basketball, cricket, baseball & hockey uniforms, cycling wear, and tracksuits.',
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
            'title' => 'Performance Knit Fabrics & Reinforced Athletic Seams',
            'paragraphs' => [
                'Competitive team uniforms require breathable moisture-wicking airflow, high tear resistance, and colorfast sublimation across every match.',
                'As a dedicated sportswear manufacturer, we stitch kits on 4-needle 6-thread flatlock and interlock machines using 140–240 GSM micro-mesh, eyelet, dry-fit, and tricot fleece.',
            ],
            'bullets' => ['140–240 GSM Breathable Dry-Fit & Micro-Mesh', 'Reinforced Collar Plackets & Raglan Sleeves', '4-Needle Flatlock Chafe-Free Seams'],
            'image' => 'images/stitching2.jpg',
            'alt' => 'Sportswear stitching and team uniform production',
        ],
    ],
    'specs' => [
        ['product' => 'Sublimated Team Jerseys', 'moq' => '10 pcs', 'leadTime' => '2–3 Weeks', 'customization' => 'Full Sublimation, Mesh Panels, Names'],
        ['product' => 'Football, Basketball & Cricket Kits', 'moq' => '10 sets', 'leadTime' => '2–3 Weeks', 'customization' => 'Woven Crests, Heat Transfers, Roster Sizing'],
        ['product' => 'Cycling & Running Apparel', 'moq' => '10 pcs', 'leadTime' => '2–3 Weeks', 'customization' => 'Full-Zip Jerseys, Silicone Grippers, Pockets'],
        ['product' => 'Team Tracksuits & Warm-Ups', 'moq' => '10 pcs', 'leadTime' => '3–4 Weeks', 'customization' => 'Embroidery, Sublimation, Reflective Piping'],
    ],
    'faqs' => [
        ['question' => 'Can you customize individual team names and numbers?', 'answer' => 'Yes. Our sublimated team uniforms support unique player names, numbers, sponsor logos, and full youth-to-3XL roster sizing within a single order.'],
        ['question' => 'What fabrics do you use as a custom sportswear manufacturer?', 'answer' => 'We use 140–240 GSM breathable polyester micro-mesh, moisture-wicking interlock dry-fit, elastane cycling knits, and 260 GSM brushed tricot for club tracksuits.'],
        ['question' => 'Do you offer private label sportswear tags and team packaging?', 'answer' => 'Yes, including heat-seal tagless neck prints, woven club crests, custom silicone hang tags, and individual player-labeled polybags.'],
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
