<?php
$categoryData = [
    'slug' => 'fashion-wear',
    'title' => 'Fashion Wear',
    'h1' => 'Custom Fashion Wear & Tailored Apparel Manufacturer',
    'metaTitle' => 'Custom Fashion Wear & Private Label Apparel Manufacturer | Hassh Wears',
    'metaDescription' => 'Cut and sew fashion wear manufacturer in Pakistan producing tailored blazers, co-ord sets, dresses, knit tops, and wide-leg trousers for boutique and independent clothing brands.',
    'heroImage' => 'images/cat_fashionwear.png',
    'introKicker' => 'Contemporary Apparel',
    'introTitle' => 'Custom Fashion Wear Manufacturing',
    'introDesc' => 'Structured tailoring, clean drape, and refined finishing for contemporary fashion labels, boutique collections, and private-label brands.',
    'subcategories' => [
        ['image' => 'images/fashion_tailored_set.png', 'alt' => 'Tailored vest, shirt, and wide-leg trousers', 'title' => 'Dresses & Skirts', 'desc' => 'Woven, satin, linen, and stretch silhouettes'],
        ['image' => 'images/tops_blouses.png', 'alt' => 'Blouses and knit tops', 'title' => 'Tops & Blouses', 'desc' => 'Button-downs, rib knits, and custom trims'],
        ['image' => 'images/coord_sets.png', 'alt' => 'Matched co-ord sets', 'title' => 'Co-ord Sets', 'desc' => 'Color-matched two-piece resort and lounge sets'],
        ['image' => 'images/tailored_outerwear.png', 'alt' => 'Tailored blazers and trousers', 'title' => 'Tailored Outerwear', 'desc' => 'Blazers, trench coats, and wide-leg trousers'],
    ],
    'capabilities' => [
        [
            'title' => 'Pattern Drafting & Garment Drape',
            'paragraphs' => [
                'Contemporary fashion pieces depend on balanced proportions, clean darting, and accurate grading across size runs.',
                'Our pattern masters develop first blocks directly from your sketches, spec sheets, or reference garments and refine fit through proto and PP sampling.',
            ],
            'bullets' => ['CAD Pattern Grading (XS–3XL)', 'Clean French Seams & Concealed Zippers', 'Interlining & Fusing for Structured Collars'],
            'image' => 'images/patternmaking.png',
            'alt' => 'Fashion pattern drafting and grading',
        ],
        [
            'title' => 'Woven, Satin & Fine Knit Sourcing',
            'paragraphs' => [
                'We source cotton poplin, linen blends, twill suiting, viscose, crepe, and fine-gauge combed cotton knits matched to your seasonal palette.',
                'Custom dyed buttons, piping, branded metal trims, and woven care labels complete each garment for retail hangers.',
            ],
            'bullets' => ['Cotton Poplin, Linen & Suiting Twill', 'Pantone Color Matching & Lab Dips', 'Retail Pressing & Hanger-Ready Packing'],
            'image' => 'images/sourcing.jpg',
            'alt' => 'Fashion textile sourcing',
        ],
    ],
    'specs' => [
        ['product' => 'Co-ord Sets & Loungewear', 'moq' => '10 pcs', 'leadTime' => '3–4 Weeks', 'customization' => 'Custom Cuts, Piping, Woven Labels'],
        ['product' => 'Dresses & Skirts', 'moq' => '10 pcs', 'leadTime' => '3–4 Weeks', 'customization' => 'Lining, Zippers, Custom Prints'],
        ['product' => 'Button-Downs & Blouses', 'moq' => '10 pcs', 'leadTime' => '2–3 Weeks', 'customization' => 'Embossed Buttons, Collar Stays, Embroidery'],
        ['product' => 'Blazers & Tailored Trousers', 'moq' => '10 pcs', 'leadTime' => '4–5 Weeks', 'customization' => 'Full Lining, Interlining, Branded Trims'],
    ],
    'faqs' => [
        ['question' => 'Can you produce garments from reference photos or sketches?', 'answer' => 'Yes. Share sketches, measurements, or a physical sample and our pattern team will create the tech pack and prototype sample.'],
        ['question' => 'What is the sample turnaround time for fashion wear?', 'answer' => 'First prototype samples are typically completed within 7–10 days after fabric and trim confirmation.'],
        ['question' => 'Do you handle custom labels and retail packaging?', 'answer' => 'Yes, including woven neck labels, size tabs, swing tags, branded tissue, and polybags.'],
    ],
    'ctaTitle' => 'Ready to Develop Your Fashion Line?',
    'ctaDesc' => 'Send your tech pack or style references for pricing within 12 hours.',
    'whatsappText' => "Hi, I'm interested in Fashion Wear manufacturing with Hassh Wears.",
    'relatedLinks' => [
        ['href' => 'street-wear.php', 'label' => 'Custom Streetwear & Fleece'],
        ['href' => 'manufacturing-guide.php', 'label' => 'Private Label vs Cut & Sew Guide'],
    ],
];
require __DIR__ . '/../partials/category-page.php';
