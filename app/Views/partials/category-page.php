<?php
declare(strict_types=1);
/** @var array{
 *   slug: string,
 *   title: string,
 *   metaDescription: string,
 *   heroImage: string,
 *   introKicker: string,
 *   introTitle: string,
 *   introDesc: string,
 *   subcategories: list<array{image:string,alt:string,title:string,desc:string}>,
 *   sliderItems?: list<array{image:string,title:string}>,
 *   capabilities: list<array{title:string,paragraphs:list<string>,bullets?:list<string>,image:string,alt:string}>,
 *   specs: list<array{product:string,moq:string,leadTime:string,customization:string}>,
 *   faqs: list<array{question:string,answer:string}>,
 *   ctaTitle: string,
 *   ctaDesc: string,
 *   whatsappText: string
 * } $categoryData */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($categoryData['title'], ENT_QUOTES, 'UTF-8') ?> Manufacturing | Hassh Wears</title>
  <meta name="description" content="<?= htmlspecialchars($categoryData['metaDescription'], ENT_QUOTES, 'UTF-8') ?>">
  <link rel="icon" type="image/svg+xml" href="images/logo.svg">
  <link rel="stylesheet" href="index.css">
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to content</a>

  <?php
  $isHome = false;
  $activePage = $categoryData['slug'];
  include __DIR__ . '/header.php';
  ?>

  <main id="main-content">
    <section class="page-banner" style="background-image: url('<?= htmlspecialchars($categoryData['heroImage'], ENT_QUOTES, 'UTF-8') ?>');">
      <div class="container page-banner-inner">
        <h1><?= htmlspecialchars($categoryData['title'], ENT_QUOTES, 'UTF-8') ?></h1>
        <div class="breadcrumb">
          <a href="index.php">Home</a> / <?= htmlspecialchars($categoryData['title'], ENT_QUOTES, 'UTF-8') ?>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="section-header section-header--center">
          <span class="section-kicker"><?= htmlspecialchars($categoryData['introKicker'], ENT_QUOTES, 'UTF-8') ?></span>
          <h2><?= htmlspecialchars($categoryData['introTitle'], ENT_QUOTES, 'UTF-8') ?></h2>
          <p><?= htmlspecialchars($categoryData['introDesc'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>

        <div class="subcat-grid">
          <?php foreach ($categoryData['subcategories'] as $item): ?>
            <div class="subcat-card">
              <img src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($item['alt'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
              <div class="subcat-card-body">
                <h3><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= htmlspecialchars($item['desc'], ENT_QUOTES, 'UTF-8') ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <?php if (!empty($categoryData['sliderItems'])): ?>
          <div class="product-slider-wrap">
            <button type="button" class="slider-btn prev" id="sliderPrev" aria-label="Scroll products left">&#10094;</button>
            <button type="button" class="slider-btn next" id="sliderNext" aria-label="Scroll products right">&#10095;</button>
            <div class="product-scroller" id="productScroller">
              <?php foreach ($categoryData['sliderItems'] as $slide): ?>
                <div class="product-slide-item">
                  <img src="<?= htmlspecialchars($slide['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($slide['title'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                  <h3><?= htmlspecialchars($slide['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <section class="section section-alt">
      <div class="container">
        <?php foreach ($categoryData['capabilities'] as $index => $cap): ?>
          <div class="split-row<?= $index % 2 === 1 ? ' split-row--reverse' : '' ?>">
            <div class="split-text">
              <h2><?= htmlspecialchars($cap['title'], ENT_QUOTES, 'UTF-8') ?></h2>
              <?php foreach ($cap['paragraphs'] as $paragraph): ?>
                <p><?= htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8') ?></p>
              <?php endforeach; ?>
              <?php if (!empty($cap['bullets'])): ?>
                <ul class="check-list" style="grid-template-columns: 1fr; margin: 16px 0 0;">
                  <?php foreach ($cap['bullets'] as $bullet): ?>
                    <li>
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                      <?= htmlspecialchars($bullet, ENT_QUOTES, 'UTF-8') ?>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            </div>
            <div class="split-media">
              <img src="<?= htmlspecialchars($cap['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($cap['alt'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="section-header section-header--center">
          <span class="section-kicker">Production Specifications</span>
          <h2>MOQ &amp; Lead Times at a Glance</h2>
        </div>
        <div class="specs-table-wrap">
          <table class="specs-table">
            <thead>
              <tr>
                <th>Product</th>
                <th>Min MOQ</th>
                <th>Lead Time</th>
                <th>Customization</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($categoryData['specs'] as $row): ?>
                <tr>
                  <td><?= htmlspecialchars($row['product'], ENT_QUOTES, 'UTF-8') ?></td>
                  <td><?= htmlspecialchars($row['moq'], ENT_QUOTES, 'UTF-8') ?></td>
                  <td><?= htmlspecialchars($row['leadTime'], ENT_QUOTES, 'UTF-8') ?></td>
                  <td><?= htmlspecialchars($row['customization'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section class="section section-alt">
      <div class="container">
        <div class="section-header section-header--center">
          <span class="section-kicker">FAQ</span>
          <h2>Common Questions</h2>
        </div>
        <div class="faq-list">
          <?php foreach ($categoryData['faqs'] as $faqIndex => $faq): ?>
            <div class="faq-item<?= $faqIndex === 0 ? ' active' : '' ?>">
              <button type="button" class="faq-question" aria-expanded="<?= $faqIndex === 0 ? 'true' : 'false' ?>">
                <h3><?= htmlspecialchars($faq['question'], ENT_QUOTES, 'UTF-8') ?></h3>
                <span class="faq-icon" aria-hidden="true"><?= $faqIndex === 0 ? '-' : '+' ?></span>
              </button>
              <div class="faq-answer">
                <p><?= htmlspecialchars($faq['answer'], ENT_QUOTES, 'UTF-8') ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="cta-band">
      <div class="container cta-band-inner">
        <div>
          <h2><?= htmlspecialchars($categoryData['ctaTitle'], ENT_QUOTES, 'UTF-8') ?></h2>
          <p><?= htmlspecialchars($categoryData['ctaDesc'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div class="cta-band-actions">
          <a href="https://wa.me/923480074374?text=<?= rawurlencode($categoryData['whatsappText']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">
            WhatsApp Us Now
          </a>
          <a href="index.php#rfq" class="btn btn-primary">
            Get A Quote
          </a>
        </div>
      </div>
    </section>
  </main>

  <?php include __DIR__ . '/footer.php'; ?>
  <script src="app.js"></script>
</body>
</html>
