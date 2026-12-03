<?php
$categoryData = [
    'slug' => 'work-wear',
    'title' => 'Work Wear',
    'h1' => 'Custom Workwear & Industrial Uniform Manufacturer',
    'metaTitle' => 'Custom Workwear & Uniform Clothing Manufacturer Pakistan | Hassh Wears',
    'metaDescription' => 'Industrial workwear and corporate uniform manufacturer in Pakistan producing reinforced cargo trousers, hi-vis jackets, coveralls, mechanic overalls, and uniform shirts.',
    'heroImage' => 'images/cat_workwear.png',
    'introKicker' => 'Industrial & Corporate Uniforms',
    'introTitle' => 'Durable Custom Workwear Manufacturing',
    'introDesc' => 'Reinforced utility garments and corporate uniforms built from heavy poly-cotton twill, ripstop, and high-visibility safety fabrics.',
    'subcategories' => [
        ['image' => 'images/uniform_shirts.png', 'alt' => 'Corporate uniform shirts and polos', 'title' => 'Uniform Shirts & Polos', 'desc' => 'Heavy pique polos and crisp twill work shirts'],
        ['image' => 'images/hivis_workwear.png', 'alt' => 'High-visibility safety jackets', 'title' => 'Hi-Vis Workwear', 'desc' => 'Fluorescent fabrics and reflective tape trims'],
        ['image' => 'images/cargo_trousers.png', 'alt' => 'Reinforced cargo work trousers', 'title' => 'Cargo Work Trousers', 'desc' => 'Holster pockets, knee-pad slots, triple stitching'],
        ['image' => 'images/coveralls_jackets.png', 'alt' => 'Industrial coveralls and overalls', 'title' => 'Coveralls & Jackets', 'desc' => 'Full boiler suits, aprons, and cold-weather layers'],
    ],
    'capabilities' => [
        [
            'title' => 'Reinforced Construction & Utility Hardware',
            'paragraphs' => [
                'Industrial workwear endures daily abrasion, repeated laundering, and heavy tool loads. We reinforce stress points with bar-tack stitching, triple-needle felled seams, and Cordura-style knee panels.',
                'All zippers, snap fasteners, and hook-and-loop closures are specified for heavy-duty field use.',
            ],
            'bullets' => ['Triple-Needle Seams & Bar-Tack Stress Points', 'Heavyweight Poly-Cotton Twill & Ripstop', 'Reflective Tape & Knee-Pad Pocket Options'],
            'image' => 'images/cutting.jpg',
            'alt' => 'Workwear fabric cutting and reinforcement',
        ],
        [
            'title' => 'Company Branding & Uniform Identification',
            'paragraphs' => [
                'We apply company logos using high-stitch-count industrial embroidery, heat-sealed emblems, or screen printing designed to hold up to commercial washing.',
                'Orders can be packed individually by employee size or bundled by department for straightforward site distribution.',
            ],
            'bullets' => ['Commercial-Wash Embroidery & Patches', 'Custom Corporate Color Matching', 'Individual Size-Sorted Polybag Packing'],
            'image' => 'images/embroidery.png',
            'alt' => 'Embroidered corporate uniform branding',
        ],
    ],
    'specs' => [
        ['product' => 'Cargo Work Pants & Shorts', 'moq' => '10 pcs', 'leadTime' => '3–4 Weeks', 'customization' => 'Utility Pockets, Bar-Tacks, Knee Panels'],
        ['product' => 'Hi-Vis Jackets & Vests', 'moq' => '10 pcs', 'leadTime' => '3–4 Weeks', 'customization' => 'Reflective Tape, Logo Embroidery, Zippers'],
        ['product' => 'Work Shirts & Pique Polos', 'moq' => '10 pcs', 'leadTime' => '2–3 Weeks', 'customization' => 'Chest Embroidery, Screen Print, Labels'],
        ['product' => 'Coveralls & Boiler Suits', 'moq' => '10 pcs', 'leadTime' => '4–5 Weeks', 'customization' => 'Two-Way Zippers, Tool Loops, Badges'],
    ],
    'faqs' => [
        ['question' => 'What fabric weights are standard for work trousers and coveralls?', 'answer' => 'We typically manufacture work trousers and coveralls in 240–320 GSM poly-cotton twill (65/35 or 80/20) and 100% cotton drill or ripstop depending on site requirements.'],
        ['question' => 'Can you match our company uniform colors and logo placement?', 'answer' => 'Yes. Share your Pantone codes and logo vector files and we will prepare a pre-production sample with exact placement.'],
        ['question' => 'Do you support mixed size breakdowns in one order?', 'answer' => 'Yes, you can split quantities across standard and extended sizes (S–5XL) within each style order.'],
    ],
    'ctaTitle' => 'Need Reliable Uniforms for Your Workforce or Brand?',
    'ctaDesc' => 'Send your uniform specs for factory pricing and sample lead times.',
    'whatsappText' => "Hi, I'm interested in Work Wear manufacturing with Hassh Wears.",
    'relatedLinks' => [
        ['href' => 'sports-wear.php', 'label' => 'Custom Teamwear & Uniforms'],
        ['href' => 'manufacturing-guide.php', 'label' => 'Sampling & Quality Control Process'],
    ],
];
require __DIR__ . '/../partials/category-page.php';
