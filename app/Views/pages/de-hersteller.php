<?php
$pageTitle = 'Custom Apparel & Sportswear Manufacturer for European Brands | Hassh Wears';
$metaDescription = 'Hassh Wears is a cut-and-sew OEM clothing and sportswear manufacturer in Sialkot, Pakistan supplying private label streetwear, gym wear, and team uniforms to Germany, Austria, Switzerland, and Europe.';
$canonicalUrl = 'https://hasshwears.com/de-hersteller.php';

$schemaGraph = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://hasshwears.com/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'European Brands Export', 'item' => $canonicalUrl],
            ],
        ],
        [
            '@type' => 'Service',
            'name' => 'OEM Clothing & Private Label Apparel Manufacturing for European Brands',
            'description' => $metaDescription,
            'url' => $canonicalUrl,
            'provider' => [
                '@type' => 'Organization',
                '@id' => 'https://hasshwears.com/#organization',
                'name' => 'Hassh Wears',
                'url' => 'https://hasshwears.com/',
            ],
            'areaServed' => ['DE', 'AT', 'CH', 'EU', 'GB'],
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'What is the minimum order quantity (MOQ) for European brands?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'As a flexible apparel manufacturer in Pakistan, we offer small-batch trial runs starting from 10 to 30 pieces per style and color for startups, plus scalable bulk production for established European brands.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Does Hassh Wears ship directly to Germany, Austria, Switzerland, and the EU?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Yes. We ship factory-direct from Sialkot via DHL Express, air cargo, or sea freight with complete commercial export documentation across Germany, Austria, Switzerland, and the wider EU.',
                    ],
                ],
            ],
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="robots" content="index, follow, max-image-preview:large">
  <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_US">
  <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:image" content="https://hasshwears.com/images/cat_streetwear.png">
  <link rel="icon" type="image/svg+xml" href="/images/logo.svg">
  <link rel="stylesheet" href="/index.css">
  <?php include __DIR__ . '/../partials/theme-vars.php'; ?>
  <script type="application/ld+json"><?= json_encode($schemaGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to content</a>

  <?php
  $isHome = false;
  $activePage = 'de-hersteller';
  include __DIR__ . '/../partials/header.php';
  ?>

  <main id="main-content">
    <section class="page-banner" style="background-image: url('images/stitching2.jpg');">
      <div class="container page-banner-inner">
        <h1>OEM Clothing &amp; Sportswear Manufacturer for European Brands</h1>
        <div class="breadcrumb">
          <a href="/">Home</a> / European Brands Export
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="section-header section-header--center">
          <span class="section-kicker">Garment Factory Pakistan &bull; Sialkot 51310</span>
          <h2>Private Label Apparel Manufacturing for Germany, Austria, Switzerland &amp; EU</h2>
          <p>Hassh Wears is a direct cut-and-sew manufacturer in Pakistan producing custom collections built to your exact tech packs &mdash; complete with woven neck labels, embroidery, screen printing, sublimation, and branded packaging.</p>
        </div>

        <div class="subcat-grid">
          <a href="street-wear.php" class="subcat-card">
            <img src="images/cat_streetwear.png" alt="Streetwear manufacturer Pakistan heavyweight hoodies">
            <div class="subcat-card-body">
              <h3>Streetwear Manufacturing</h3>
              <p>Heavyweight hoodies (380&ndash;500 GSM), oversized T-shirts, joggers &amp; tracksuits.</p>
            </div>
          </a>
          <a href="sports-wear.php" class="subcat-card">
            <img src="images/team_jerseys.png" alt="Sportswear and sublimated team uniform manufacturer Sialkot">
            <div class="subcat-card-body">
              <h3>Sportswear &amp; Team Uniforms</h3>
              <p>Sublimated football, basketball &amp; club jerseys plus teamwear starting from 10 pieces.</p>
            </div>
          </a>
          <a href="activewear-gymwear.php" class="subcat-card">
            <img src="images/leggings_shorts.png" alt="Activewear manufacturer gym leggings and sports bras">
            <div class="subcat-card-body">
              <h3>Activewear &amp; Gym Wear</h3>
              <p>Squat-proof gym leggings, sports bras, compression tops &amp; yoga sets.</p>
            </div>
          </a>
          <a href="fightwear-mma.php" class="subcat-card">
            <img src="images/cat_fightwear.png" alt="Fightwear and MMA clothing manufacturer Pakistan">
            <div class="subcat-card-body">
              <h3>Fightwear &amp; Workwear</h3>
              <p>Custom rash guards, MMA shorts, boxing trunks plus industrial &amp; hi-vis workwear.</p>
            </div>
          </a>
        </div>
      </div>
    </section>

    <section class="section section-alt">
      <div class="container" style="max-width: 900px;">
        <div class="section-header section-header--center">
          <span class="section-kicker">Why Hassh Wears</span>
          <h2>Factory-Direct Production from Sialkot to Europe</h2>
        </div>
        <div class="specs-table-wrap">
          <table class="specs-table">
            <thead>
              <tr>
                <th>Service</th>
                <th>Details for European &amp; DACH Brands</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Minimum Order Quantity (MOQ)</td>
                <td>From 10 pieces (trial batch) to 30+ pieces bulk production per style</td>
              </tr>
              <tr>
                <td>Sample Turnaround</td>
                <td>Proto &amp; pre-production samples dispatched within 7&ndash;10 days</td>
              </tr>
              <tr>
                <td>Decoration &amp; Branding</td>
                <td>3D embroidery, screen printing, sublimation, woven labels &amp; custom polybags</td>
              </tr>
              <tr>
                <td>Shipping to Europe</td>
                <td>Door-to-door delivery via DHL Express, air freight, or sea freight</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section class="cta-band">
      <div class="container cta-band-inner">
        <div>
          <h2>Request Your European Export Factory Quote</h2>
          <p>Send your tech pack or product requirements for a detailed factory quote within 12 hours.</p>
        </div>
        <div class="cta-band-actions">
          <a href="/#rfq" class="btn btn-primary">Request Quote</a>
          <a href="https://wa.me/923480074374" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">WhatsApp Us</a>
        </div>
      </div>
    </section>
  </main>

  <?php include __DIR__ . '/../partials/footer.php'; ?>
  <script src="app.js"></script>
</body>
</html>
