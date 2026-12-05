<?php
$pageTitle = 'Bekleidungshersteller & Sportbekleidung Hersteller Pakistan | Hassh Wears';
$metaDescription = 'Hassh Wears ist Ihr Textilhersteller und Bekleidungshersteller in Sialkot, Pakistan für Private Label Kleidung, Streetwear, Fitnessbekleidung und Trikots ab niedriger MOQ.';
$canonicalUrl = 'https://hasshwears.com/de-hersteller.php';

$schemaGraph = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://hasshwears.com/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Bekleidungshersteller Pakistan', 'item' => $canonicalUrl],
            ],
        ],
        [
            '@type' => 'Service',
            'name' => 'Bekleidungshersteller & Private Label Textilproduktion Pakistan',
            'description' => $metaDescription,
            'url' => $canonicalUrl,
            'provider' => [
                '@type' => 'Organization',
                '@id' => 'https://hasshwears.com/#organization',
                'name' => 'Hassh Wears',
                'url' => 'https://hasshwears.com/',
            ],
            'areaServed' => ['DE', 'AT', 'CH', 'EU'],
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'Was ist die Mindestbestellmenge (MOQ) bei Hassh Wears?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Als flexibler Kleidungshersteller in Pakistan bieten wir Kleinserien ab 10–30 Stück pro Modell und Farbe für Startups sowie skalierbare Großproduktionen für europäische Marken.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Liefert Hassh Wears direkt nach Deutschland, Österreich und in die Schweiz?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Ja, wir versenden direkt ab Werk in Sialkot per DHL Express, Luftfracht oder Seefracht inklusive aller Exportdokumente in den gesamten DACH-Raum.',
                    ],
                ],
            ],
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="robots" content="index, follow, max-image-preview:large">
  <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
  <link rel="alternate" hreflang="en" href="https://hasshwears.com/">
  <link rel="alternate" hreflang="de" href="https://hasshwears.com/de-hersteller.php">
  <link rel="alternate" hreflang="x-default" href="https://hasshwears.com/">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="de_DE">
  <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:image" content="https://hasshwears.com/images/cat_streetwear.png">
  <link rel="icon" type="image/svg+xml" href="images/logo.svg">
  <link rel="stylesheet" href="index.css">
  <script type="application/ld+json"><?= json_encode($schemaGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body>
  <a class="skip-link" href="#main-content">Zum Inhalt springen</a>

  <?php
  $isHome = false;
  $activePage = 'de-hersteller';
  include __DIR__ . '/../partials/header.php';
  ?>

  <main id="main-content">
    <section class="page-banner" style="background-image: url('images/stitching2.jpg');">
      <div class="container page-banner-inner">
        <h1>Bekleidungshersteller &amp; Sportbekleidung Hersteller Pakistan</h1>
        <div class="breadcrumb">
          <a href="/">Startseite</a> / Bekleidungshersteller Pakistan
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="section-header section-header--center">
          <span class="section-kicker">Textilhersteller Pakistan &bull; Sialkot 51310</span>
          <h2>Private Label Kleidung Hersteller für Marken in Deutschland, Österreich &amp; Schweiz</h2>
          <p>Hassh Wears fertigt als direkter Kleidungshersteller in Pakistan maßgeschneiderte Kollektionen nach Ihren Schnittmustern (Cut &amp; Sew) inklusive Webetiketten, Stickerei, Siebdruck und individueller Verpackung.</p>
        </div>

        <div class="subcat-grid">
          <a href="street-wear.php" class="subcat-card">
            <img src="images/cat_streetwear.png" alt="Streetwear Hersteller Pakistan Heavyweight Hoodies">
            <div class="subcat-card-body">
              <h3>Streetwear Hersteller</h3>
              <p>Heavyweight Hoodies (380&ndash;500 GSM), Oversized T-Shirts, Jogger &amp; Trainingsanzüge.</p>
            </div>
          </a>
          <a href="sports-wear.php" class="subcat-card">
            <img src="images/team_jerseys.png" alt="Sportbekleidung und Trikots Hersteller Sialkot">
            <div class="subcat-card-body">
              <h3>Sportbekleidung &amp; Trikots Hersteller</h3>
              <p>Sublimierte Fußball-, Basketball- &amp; Vereins-Trikots sowie Teamwear ab 10 Stück.</p>
            </div>
          </a>
          <a href="activewear-gymwear.php" class="subcat-card">
            <img src="images/leggings_shorts.png" alt="Fitnessbekleidung Hersteller Leggings und Sport-BHs">
            <div class="subcat-card-body">
              <h3>Fitnessbekleidung Hersteller</h3>
              <p>Blickdichte Gym-Leggings, Sport-BHs, Kompressionsshirts &amp; Yoga-Sets.</p>
            </div>
          </a>
          <a href="fightwear-mma.php" class="subcat-card">
            <img src="images/cat_fightwear.png" alt="Kampfsport und MMA Bekleidung Hersteller Pakistan">
            <div class="subcat-card-body">
              <h3>Fightwear &amp; Arbeitskleidung</h3>
              <p>Custom Rashguards, MMA Shorts, Boxhosen sowie Workwear &amp; Berufsbekleidung.</p>
            </div>
          </a>
        </div>
      </div>
    </section>

    <section class="section section-alt">
      <div class="container" style="max-width: 900px;">
        <div class="section-header section-header--center">
          <span class="section-kicker">Warum Hassh Wears</span>
          <h2>Direkte Produktion ab Fabrik in Sialkot</h2>
        </div>
        <div class="specs-table-wrap">
          <table class="specs-table">
            <thead>
              <tr>
                <th>Leistung</th>
                <th>Details für DACH-Marken</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Mindestbestellmenge (MOQ)</td>
                <td>Ab 10 Stück (Testserie) bis 30+ Stück Serienfertigung pro Modell</td>
              </tr>
              <tr>
                <td>Musterproduktion</td>
                <td>Vorproduktionsmuster (Proto &amp; PP Sample) innerhalb von 7&ndash;10 Tagen</td>
              </tr>
              <tr>
                <td>Veredelung &amp; Branding</td>
                <td>3D-Stickerei, Siebdruck, Sublimation, gewebte Etiketten &amp; Polybeutel</td>
              </tr>
              <tr>
                <td>Versand nach Europa</td>
                <td>Tür-zu-Tür Lieferung per DHL Express, Luftfracht oder Seefracht</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section class="cta-band">
      <div class="container cta-band-inner">
        <div>
          <h2>Angebot als Bekleidungshersteller anfordern</h2>
          <p>Senden Sie Ihr Tech Pack oder Ihre Produktideen für ein unverbindliches Angebot innerhalb von 12 Stunden.</p>
        </div>
        <div class="cta-band-actions">
          <a href="/#rfq" class="btn btn-primary">Angebot Anfordern</a>
          <a href="https://wa.me/923480074374" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">WhatsApp Kontakt</a>
        </div>
      </div>
    </section>
  </main>

  <?php include __DIR__ . '/../partials/footer.php'; ?>
  <script src="app.js"></script>
</body>
</html>
