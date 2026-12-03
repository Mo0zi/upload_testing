<?php
$categoryData = [
    'slug' => 'street-wear',
    'title' => 'Street Wear',
    'h1' => 'Custom & Private Label Streetwear Manufacturer',
    'metaTitle' => 'Custom Streetwear & Heavyweight Hoodie Manufacturer Pakistan | Hassh Wears',
    'metaDescription' => 'Hassh Wears is a custom streetwear manufacturer in Pakistan producing heavyweight hoodies, oversized t-shirts, sweatshirts, joggers, cargo pants, and private label tracksuits.',
    'heroImage' => 'images/cat_streetwear.png',
    'introKicker' => 'Streetwear Clothing Factory &bull; Sialkot, Pakistan',
    'introTitle' => 'Cut & Sew Heavyweight Fleece & Streetwear Production',
    'introDesc' => 'Boxy silhouettes, drop-shoulder fits, enzyme and acid washes, 380–500 GSM heavyweight fleece hoodies, oversized tees, joggers, and custom tracksuits tailored for streetwear brands.',
    'subcategories' => [
        ['image' => 'images/cat_streetwear.png', 'alt' => 'Custom heavyweight streetwear hoodies', 'title' => 'Hoodies & Crewnecks', 'desc' => '380–500 GSM French terry and brushed fleece'],
        ['image' => 'images/sw_oversized_tees.png', 'alt' => 'Oversized streetwear t-shirts', 'title' => 'Oversized Tees', 'desc' => '240–300 GSM combed cotton and vintage washes'],
        ['image' => 'images/sw_cargos_sweatpants.png', 'alt' => 'Cargo pants and heavyweight joggers', 'title' => 'Cargos & Sweatpants', 'desc' => 'Twill cargos, raw-hem sweats, and track pants'],
        ['image' => 'images/sw_varsity_outerwear.png', 'alt' => 'Varsity and bomber jackets', 'title' => 'Varsity & Outerwear', 'desc' => 'Wool-leather varsity, bombers, and denim jackets'],
    ],
    'sliderItems' => [
        ['image' => 'images/sw_boxy_zip_hoodie.png', 'title' => 'Boxy Zip Hoodie'],
        ['image' => 'images/sw_puff_hoodie.png', 'title' => '3D Puff Fleece Hoodie'],
        ['image' => 'images/sw_acid_wash_tee.png', 'title' => 'Acid-Wash Drop Tee'],
        ['image' => 'images/sw_denim_varsity.png', 'title' => 'Denim & Varsity Cut'],
        ['image' => 'images/sw_heavy_twill_cargo.png', 'title' => 'Heavy Twill Cargo'],
    ],
    'capabilities' => [
        [
            'title' => 'Heavyweight Fleece & Wash Treatments',
            'paragraphs' => [
                'Streetwear garments rely on structure and drape. We mill 100% cotton loopback French terry and heavy brushed fleece between 380 and 500 GSM.',
                'In-house laundry finishing supports enzyme washes, pigment dyeing, stone washing, and sun-fade distressing.',
            ],
            'bullets' => ['380–500 GSM Loopback & Fleece', 'Custom Pantone & Acid Washes', 'Pre-Shrunk Ribbed Cuffs & Collars'],
            'image' => 'images/sourcing.jpg',
            'alt' => 'Streetwear cotton fabric sourcing',
        ],
        [
            'title' => 'High-Density Prints & 3D Embroidery',
            'paragraphs' => [
                'Run bold front and back graphics with plastisol, puff ink, crackle ink, discharge prints, or multi-head 3D puff and chenille embroidery.',
                'Every print lot is wash-tested before packing to verify ink adhesion and color fastness.',
            ],
            'bullets' => ['Puff, Crackle & Discharge Screen Print', 'Chenille Patches & 3D Embroidery', 'Custom Woven Labels & Hardware'],
            'image' => 'images/embroidery.png',
            'alt' => 'Streetwear puff embroidery',
        ],
    ],
    'specs' => [
        ['product' => 'Hoodies & Sweatshirts', 'moq' => '10 pcs', 'leadTime' => '3–4 Weeks', 'customization' => 'Embroidery, Puff Print, Washes, Labels'],
        ['product' => 'Oversized T-Shirts', 'moq' => '10 pcs', 'leadTime' => '2–3 Weeks', 'customization' => 'Screen Print, DTG, Acid Wash, Labels'],
        ['product' => 'Joggers & Cargo Pants', 'moq' => '10 pcs', 'leadTime' => '3–4 Weeks', 'customization' => 'Custom Pockets, Drawcords, Embroidery'],
        ['product' => 'Varsity & Bomber Jackets', 'moq' => '10 pcs', 'leadTime' => '4–5 Weeks', 'customization' => 'Chenille Patches, Quilted Lining, Snaps'],
    ],
    'faqs' => [
        ['question' => 'What is the minimum order quantity for streetwear?', 'answer' => 'Trial runs start at 10 pieces per style on stock fabrics, with standard custom-dyed bulk orders starting at 100 pieces per colorway.'],
        ['question' => 'Can I get samples before placing a bulk order?', 'answer' => 'Yes. Prototype samples ship in 7–10 days after tech pack approval so you can inspect fit, GSM, and prints first.'],
        ['question' => 'Do you offer private label tags and polybags?', 'answer' => 'Yes. We produce custom woven neck labels, care tags, hang tags, and frosted or recyclable branded polybags.'],
    ],
    'ctaTitle' => 'Ready to Launch Your Streetwear Collection?',
    'ctaDesc' => 'Send your tech pack or sketches for custom hoodies, oversized tees, or tracksuits and get pricing within 12 hours.',
    'whatsappText' => "Hi, I'm interested in Street Wear manufacturing with Hassh Wears.",
    'relatedLinks' => [
        ['href' => 'manufacturing-guide.php', 'label' => 'Best GSM for Heavyweight Hoodies Guide'],
        ['href' => 'activewear-gymwear.php', 'label' => 'Activewear & Gym Wear Manufacturing'],
        ['href' => 'sports-wear.php', 'label' => 'Sublimated Sportswear & Teamwear'],
    ],
];
require __DIR__ . '/../partials/category-page.php';
