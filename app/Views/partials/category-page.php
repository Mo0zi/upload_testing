<?php
declare(strict_types=1);
/** @var array<string, mixed> $categoryData */
/** @var array<string, mixed> $content */

$esc = static fn (mixed $v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$site = $content['site'] ?? [];
$waDigits = preg_replace('/\D+/', '', (string) ($site['whatsapp'] ?? '923480074374')) ?: '923480074374';
$sliderItems = $categoryData['slider_items'] ?? $categoryData['sliderItems'] ?? [];
$metaDesc = $categoryData['meta_description'] ?? $categoryData['metaDescription'] ?? '';
$heroImg = $categoryData['image'] ?? $categoryData['heroImage'] ?? 'images/cat_streetwear.png';
$introKicker = $categoryData['intro_kicker'] ?? $categoryData['introKicker'] ?? '';
$introTitle = $categoryData['intro_title'] ?? $categoryData['introTitle'] ?? ($categoryData['title'] ?? '');
$introDesc = $categoryData['intro_desc'] ?? $categoryData['introDesc'] ?? '';
$ctaTitle = $categoryData['cta_title'] ?? $categoryData['ctaTitle'] ?? '';
$ctaDesc = $categoryData['cta_desc'] ?? $categoryData['ctaDesc'] ?? '';
$whatsappText = $categoryData['whatsapp_text'] ?? $categoryData['whatsappText'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $esc($categoryData['title'] ?? '') ?> Manufacturing | <?= $esc($site['brand_name'] ?? 'Hassh Wears') ?></title>
  <meta name="description" content="<?= $esc($metaDesc) ?>">
  <link rel="icon" type="image/svg+xml" href="images/logo.svg">
  <link rel="stylesheet" href="index.css">
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to content</a>

  <?php
  $isHome = false;
  $activePage = (string) ($categoryData['slug'] ?? '');
  include __DIR__ . '/header.php';
  ?>

  <main id="main-content">
    <section class="page-banner" style="background-image: url('<?= $esc($heroImg) ?>');">
      <div class="container page-banner-inner">
        <h1><?= $esc($categoryData['title'] ?? '') ?></h1>
        <div class="breadcrumb">
          <a href="index.php">Home</a> / <?= $esc($categoryData['title'] ?? '') ?>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="section-header section-header--center">
          <span class="section-kicker"><?= $esc($introKicker) ?></span>
          <h2><?= $esc($introTitle) ?></h2>
          <p><?= $esc($introDesc) ?></p>
        </div>

        <div class="subcat-grid">
          <?php foreach ($categoryData['subcategories'] ?? [] as $item): ?>
            <div class="subcat-card">
              <img src="<?= $esc($item['image'] ?? '') ?>" alt="<?= $esc($item['alt'] ?? $item['title'] ?? '') ?>" loading="lazy">
              <div class="subcat-card-body">
                <h3><?= $esc($item['title'] ?? '') ?></h3>
                <p><?= $esc($item['desc'] ?? '') ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <?php if (!empty($sliderItems)): ?>
          <div class="product-slider-wrap">
            <button type="button" class="slider-btn prev" id="sliderPrev" aria-label="Scroll products left">&#10094;</button>
            <button type="button" class="slider-btn next" id="sliderNext" aria-label="Scroll products right">&#10095;</button>
            <div class="product-scroller" id="productScroller">
              <?php foreach ($sliderItems as $slide): ?>
                <div class="product-slide-item">
                  <img src="<?= $esc($slide['image'] ?? '') ?>" alt="<?= $esc($slide['title'] ?? '') ?>" loading="lazy">
                  <h3><?= $esc($slide['title'] ?? '') ?></h3>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <?php if (!empty($categoryData['capabilities'])): ?>
      <section class="section section-alt">
        <div class="container">
          <?php foreach ($categoryData['capabilities'] as $index => $cap): ?>
            <div class="split-row<?= $index % 2 === 1 ? ' split-row--reverse' : '' ?>">
              <div class="split-text">
                <h2><?= $esc($cap['title'] ?? '') ?></h2>
                <?php foreach ($cap['paragraphs'] ?? [] as $paragraph): ?>
                  <p><?= $esc($paragraph) ?></p>
                <?php endforeach; ?>
                <?php if (!empty($cap['bullets'])): ?>
                  <ul class="check-list" style="grid-template-columns: 1fr; margin: 16px 0 0;">
                    <?php foreach ($cap['bullets'] as $bullet): ?>
                      <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        <?= $esc($bullet) ?>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                <?php endif; ?>
              </div>
              <div class="split-media">
                <img src="<?= $esc($cap['image'] ?? '') ?>" alt="<?= $esc($cap['alt'] ?? $cap['title'] ?? '') ?>" loading="lazy">
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <?php if (!empty($categoryData['specs'])): ?>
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
                    <td><?= $esc($row['product'] ?? '') ?></td>
                    <td><?= $esc($row['moq'] ?? '') ?></td>
                    <td><?= $esc($row['leadTime'] ?? '') ?></td>
                    <td><?= $esc($row['customization'] ?? '') ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <?php if (!empty($categoryData['faqs'])): ?>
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
                  <h3><?= $esc($faq['question'] ?? '') ?></h3>
                  <span class="faq-icon" aria-hidden="true"><?= $faqIndex === 0 ? '-' : '+' ?></span>
                </button>
                <div class="faq-answer">
                  <p><?= $esc($faq['answer'] ?? '') ?></p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <section class="cta-band">
      <div class="container cta-band-inner">
        <div>
          <h2><?= $esc($ctaTitle) ?></h2>
          <p><?= $esc($ctaDesc) ?></p>
        </div>
        <div class="cta-band-actions">
          <a href="https://wa.me/<?= $esc($waDigits) ?>?text=<?= rawurlencode((string) $whatsappText) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">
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
