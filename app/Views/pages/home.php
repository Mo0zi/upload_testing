<?php
declare(strict_types=1);
/** @var array<string, mixed> $content */
/** @var string $csrfToken */
/** @var string $successMessage */
/** @var string $errorMessage */

$esc = static fn (mixed $v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$site = $content['site'] ?? [];
$slides = $content['hero_slides'] ?? [];
$about = $content['about'] ?? [];
$categories = $content['categories'] ?? [];
$why = $content['why_choose'] ?? [];
$services = $content['services'] ?? [];
$processSteps = $content['process_steps'] ?? [];
$fabrics = $content['fabrics'] ?? [];
$statsBand = $content['stats_band'] ?? [];
$faqs = $content['faqs'] ?? [];
$waDigits = preg_replace('/\D+/', '', (string) ($site['whatsapp'] ?? '923480074374')) ?: '923480074374';
$defaultRfqKey = (string) ($categories[0]['rfq_key'] ?? 'streetwear');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title><?= $esc($site['brand_name'] ?? 'Hassh Wears') ?> | OEM &amp; Private Label Apparel Manufacturer in Sialkot</title>
  <meta name="description" content="Hassh Wears is an OEM and private label clothing manufacturer in Sialkot, Pakistan producing custom streetwear, fashion wear, sportswear, and workwear for global brands.">
  <meta name="robots" content="index, follow">

  <meta property="og:type" content="website">
  <meta property="og:url" content="https://hasshwears.com/">
  <meta property="og:title" content="Hassh Wears | OEM &amp; Private Label Apparel Manufacturer">
  <meta property="og:description" content="Custom streetwear, fashion wear, sportswear, and workwear manufactured in Sialkot, Pakistan with low MOQs and worldwide shipping.">
  <meta property="og:image" content="https://hasshwears.com/images/cat_streetwear.png">
  <link rel="canonical" href="https://hasshwears.com/">
  <link rel="icon" type="image/svg+xml" href="images/logo.svg">
  <link rel="stylesheet" href="index.css">
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to content</a>

  <?php if (!empty($successMessage) || !empty($errorMessage)): ?>
    <div class="flash-banner<?= !empty($errorMessage) ? ' flash-banner--error' : '' ?>" role="status">
      <span><?= $esc($successMessage ?: $errorMessage) ?></span>
      <button type="button" class="flash-close" onclick="this.parentElement.style.display='none'" aria-label="Dismiss notification">&times;</button>
    </div>
  <?php endif; ?>

  <?php
  $isHome = true;
  $activePage = 'home';
  include __DIR__ . '/../partials/header.php';
  ?>

  <main id="main-content">
    <?php if (!empty($slides)): ?>
      <section class="hero-slider" id="hero" aria-label="Featured manufacturing capabilities">
        <div class="hero-slides">
          <?php foreach ($slides as $slideIndex => $slide): ?>
            <div class="hero-slide<?= $slideIndex === 0 ? ' is-active' : '' ?>" style="background-image: url('<?= $esc($slide['bg_image'] ?? 'images/stitching2.jpg') ?>');">
              <div class="hero-slide-accent" aria-hidden="true"></div>
              <div class="container">
                <div class="hero-layout">
                  <div class="hero-content">
                    <?php if (!empty($slide['eyebrow'])): ?>
                      <span class="hero-eyebrow"><?= $esc($slide['eyebrow']) ?></span>
                    <?php endif; ?>
                    <h1><?= $esc($slide['title'] ?? '') ?></h1>
                    <p><?= $esc($slide['description'] ?? '') ?></p>
                    <div class="hero-cta-group">
                      <?php if (!empty($slide['primary_cta_label'])): ?>
                        <a href="<?= $esc($slide['primary_cta_url'] ?? '#rfq') ?>" class="btn btn-primary"><?= $esc($slide['primary_cta_label']) ?></a>
                      <?php endif; ?>
                      <?php if (!empty($slide['secondary_cta_label'])): ?>
                        <a href="<?= $esc($slide['secondary_cta_url'] ?? '#products') ?>" class="btn btn-outline-light"><?= $esc($slide['secondary_cta_label']) ?></a>
                      <?php endif; ?>
                    </div>
                  </div>

                  <div class="hero-showcase">
                    <div class="hero-showcase-col">
                      <div class="hero-frame hero-frame--tall">
                        <img src="<?= $esc($slide['main_image'] ?? 'images/cat_streetwear.png') ?>" alt="<?= $esc($slide['main_image_alt'] ?? $slide['title'] ?? '') ?>"<?= $slideIndex > 0 ? ' loading="lazy"' : '' ?>>
                      </div>
                      <?php if (!empty($slide['points'])): ?>
                        <div class="hero-points-card">
                          <ul>
                            <?php foreach ($slide['points'] as $pt): ?>
                              <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                <?= $esc($pt) ?>
                              </li>
                            <?php endforeach; ?>
                          </ul>
                        </div>
                      <?php endif; ?>
                    </div>
                    <?php if (!empty($slide['side_image'])): ?>
                      <div class="hero-frame hero-frame--square">
                        <img src="<?= $esc($slide['side_image']) ?>" alt="<?= $esc($slide['side_image_alt'] ?? $slide['title'] ?? '') ?>"<?= $slideIndex > 0 ? ' loading="lazy"' : '' ?>>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <?php if (count($slides) > 1): ?>
          <div class="hero-controls" aria-label="Slide controls">
            <div class="container hero-controls-inner">
              <div class="hero-dots">
                <?php foreach ($slides as $dotIndex => $_): ?>
                  <button type="button" class="hero-dot<?= $dotIndex === 0 ? ' is-active' : '' ?>" data-slide="<?= $dotIndex ?>" aria-label="Slide <?= $dotIndex + 1 ?>"></button>
                <?php endforeach; ?>
              </div>
              <div class="hero-arrows">
                <button type="button" class="hero-nav-btn" id="hero-prev" aria-label="Previous slide">&#10094;</button>
                <button type="button" class="hero-nav-btn" id="hero-next" aria-label="Next slide">&#10095;</button>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </section>
    <?php endif; ?>

    <!-- Who We Are / About Section -->
    <section class="section" id="about">
      <div class="container about-grid">
        <div class="about-media">
          <img src="<?= $esc($about['image'] ?? 'images/order_trigger.jpg') ?>" alt="<?= $esc($about['image_alt'] ?? 'Hassh Wears manufacturing') ?>" loading="lazy">
          <div class="about-stat-box">
            <div>
              <strong><?= $esc($about['stat_1_value'] ?? '1,000+') ?></strong>
              <span><?= $esc($about['stat_1_label'] ?? 'Brands Supplied') ?></span>
            </div>
            <div>
              <strong><?= $esc($about['stat_2_value'] ?? '50+') ?></strong>
              <span><?= $esc($about['stat_2_label'] ?? 'Export Markets') ?></span>
            </div>
          </div>
        </div>

        <div class="about-copy">
          <span class="section-kicker"><?= $esc($about['kicker'] ?? '') ?></span>
          <h2><?= $esc($about['title'] ?? '') ?></h2>
          <p><?= $esc($about['paragraph_1'] ?? '') ?></p>
          <?php if (!empty($about['paragraph_2'])): ?>
            <p><?= $esc($about['paragraph_2']) ?></p>
          <?php endif; ?>

          <ul class="check-list">
            <?php foreach ($about['checks'] ?? [] as $check): ?>
              <li>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                <?= $esc($check) ?>
              </li>
            <?php endforeach; ?>
          </ul>

          <a href="#rfq" class="btn btn-primary"><?= $esc($about['cta_label'] ?? 'Request Factory Quote') ?></a>
        </div>
      </div>
    </section>

    <!-- Product Categories -->
    <section class="section section-alt" id="products">
      <div class="container">
        <div class="section-header section-header--center">
          <span class="section-kicker">Explore Our Product Range</span>
          <h2>Core Manufacturing Categories</h2>
          <p>Dedicated production lines engineered for streetwear labels, fashion houses, athletic teams, and industrial buyers.</p>
        </div>

        <div class="categories-grid">
          <?php foreach ($categories as $cat): ?>
            <?php $slug = (string) ($cat['slug'] ?? ''); ?>
            <a href="<?= $esc($slug) ?>.php" class="category-card" id="cat-<?= $esc($slug) ?>">
              <div class="category-card-media">
                <img src="<?= $esc($cat['image'] ?? 'images/cat_streetwear.png') ?>" alt="<?= $esc($cat['title'] ?? '') ?>" loading="lazy">
              </div>
              <div class="category-card-body">
                <h3><?= $esc($cat['title'] ?? '') ?></h3>
                <p><?= $esc($cat['short_description'] ?? '') ?></p>
                <span class="category-link">View <?= $esc($cat['title'] ?? '') ?> &rarr;</span>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Why Choose Us -->
    <section class="section">
      <div class="container why-grid">
        <div>
          <div class="section-header" style="margin-bottom: 12px;">
            <span class="section-kicker"><?= $esc($why['kicker'] ?? '') ?></span>
            <h2><?= $esc($why['title'] ?? '') ?></h2>
            <p><?= $esc($why['description'] ?? '') ?></p>
          </div>

          <div class="pillar-list">
            <?php foreach ($why['pillars'] ?? [] as $pillar): ?>
              <div class="pillar-item">
                <h3><?= $esc($pillar['title'] ?? '') ?></h3>
                <p><?= $esc($pillar['description'] ?? '') ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="why-media">
          <img src="<?= $esc($why['image'] ?? 'images/finishing.jpg') ?>" alt="<?= $esc($why['image_alt'] ?? 'Quality inspection') ?>" loading="lazy">
        </div>
      </div>
    </section>

    <!-- Customization & Branding Options -->
    <section class="section section-alt" id="services">
      <div class="container">
        <div class="section-header section-header--center">
          <span class="section-kicker">Customization &amp; Branding Options</span>
          <h2>In-House Decoration &amp; Finishing</h2>
          <p>All branding, printing, embroidery, and private-label packaging is executed under one roof.</p>
        </div>

        <div class="capabilities-grid">
          <?php foreach ($services as $service): ?>
            <article class="capability-card">
              <div class="capability-media">
                <img src="<?= $esc($service['image'] ?? '') ?>" alt="<?= $esc($service['alt'] ?? $service['title'] ?? '') ?>" loading="lazy">
              </div>
              <div class="capability-body">
                <h3><?= $esc($service['title'] ?? '') ?></h3>
                <p><?= $esc($service['description'] ?? '') ?></p>
                <a href="<?= $esc($service['link_url'] ?? '#rfq') ?>"><?= $esc($service['link_label'] ?? 'Inquire now') ?> &rarr;</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Production Process -->
    <section class="section" id="process">
      <div class="container">
        <div class="section-header section-header--center">
          <span class="section-kicker">How Production Works</span>
          <h2>Factory Production Workflow</h2>
          <p>Transparent milestones from your first tech pack or reference sample through final global shipment.</p>
        </div>

        <div class="process-grid">
          <?php foreach ($processSteps as $step): ?>
            <div class="process-card">
              <div class="process-thumb">
                <img src="<?= $esc($step['image'] ?? '') ?>" alt="<?= $esc($step['alt'] ?? $step['title'] ?? '') ?>" loading="lazy">
                <span class="process-step-num"><?= $esc($step['step_number'] ?? '') ?></span>
              </div>
              <div class="process-body">
                <h3><?= $esc($step['title'] ?? '') ?></h3>
                <p><?= $esc($step['description'] ?? '') ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Fabric Library -->
    <section class="section section-alt" id="fabrics">
      <div class="container">
        <div class="section-header section-header--center">
          <span class="section-kicker">Material Specifications</span>
          <h2>Fabric Library</h2>
          <p>Standard milled stocks available immediately alongside custom yarn blends and Pantone-matched dye lots.</p>
        </div>

        <div class="fabrics-grid">
          <?php foreach ($fabrics as $fabric): ?>
            <div class="fabric-card">
              <span class="fabric-weight"><?= $esc($fabric['weight'] ?? '') ?></span>
              <h3><?= $esc($fabric['title'] ?? '') ?></h3>
              <p><?= $esc($fabric['description'] ?? '') ?></p>
              <dl class="fabric-specs">
                <div><dt>Composition</dt><dd><?= $esc($fabric['composition'] ?? '') ?></dd></div>
                <div><dt><?= $esc($fabric['spec_label'] ?? 'Finishes') ?></dt><dd><?= $esc($fabric['spec_value'] ?? '') ?></dd></div>
                <div><dt>Primary Use</dt><dd><?= $esc($fabric['primary_use'] ?? '') ?></dd></div>
              </dl>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Factory Stats Band -->
    <?php if (!empty($statsBand)): ?>
      <section class="stats-band" aria-label="Manufacturing scale metrics">
        <div class="container stats-band-grid">
          <?php foreach ($statsBand as $stat): ?>
            <div class="stats-band-item">
              <strong><?= $esc($stat['value'] ?? '') ?></strong>
              <span><?= $esc($stat['label'] ?? '') ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- MOQ Estimator & RFQ Form -->
    <section class="section" id="rfq">
      <div class="container">
        <div class="section-header section-header--center">
          <span class="section-kicker">Start Your Production Order</span>
          <h2>MOQ Estimator &amp; Request For Quote</h2>
          <p>Configure your estimated order run on the left and submit your project specs for a factory quote within 12 hours.</p>
        </div>

        <div class="rfq-grid">
          <div class="panel-card">
            <h3>MOQ Estimator</h3>
            <div class="form-group">
              <label class="form-label" for="calc-category">Garment Category</label>
              <select class="form-control" id="calc-category">
                <?php foreach ($categories as $cat): ?>
                  <option value="<?= $esc($cat['rfq_key'] ?? $cat['slug'] ?? '') ?>"><?= $esc($cat['title'] ?? '') ?></option>
                <?php endforeach; ?>
                <option value="casualwear">Casual Wear (Polos / Tees)</option>
              </select>
            </div>

            <div class="form-group">
              <label class="form-label" for="calc-quantity">Quantity (Minimum 10 pcs)</label>
              <input type="number" class="form-control" id="calc-quantity" min="10" value="10">
            </div>

            <div class="form-group">
              <span class="form-label">Customizations Needed</span>
              <div class="checkbox-grid">
                <label class="checkbox-item"><input type="checkbox" id="custom-print" checked> Custom Print</label>
                <label class="checkbox-item"><input type="checkbox" id="custom-embroid"> Custom Embroidery</label>
                <label class="checkbox-item"><input type="checkbox" id="custom-label" checked> Custom Labels</label>
              </div>
            </div>

            <div class="estimator-summary">
              <div class="estimator-row">
                <span>Selected Run Size:</span>
                <span class="estimator-value" id="est-moq">10 pcs</span>
              </div>
              <button type="button" class="btn btn-primary" style="width: 100%;" id="btn-apply-estimate">Apply Estimate to RFQ Form</button>
            </div>
          </div>

          <div class="panel-card" id="rfq-form-container">
            <h3>Request an Instant Bulk Quote</h3>
            <form id="rfq-form" method="POST" action="rfq">
              <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
              <input type="hidden" name="category" id="rfq-category" value="<?= $esc($defaultRfqKey) ?>">
              <input type="hidden" name="quantity" id="rfq-quantity" value="10">
              <div class="form-honeypot" aria-hidden="true">
                <label for="rfq-website">Website</label>
                <input type="text" name="website" id="rfq-website" tabindex="-1" autocomplete="off">
              </div>

              <div class="form-group">
                <label class="form-label" for="rfq-name">Your Name</label>
                <input type="text" class="form-control" name="name" id="rfq-name" required placeholder="John Doe">
              </div>

              <div class="form-group">
                <label class="form-label" for="rfq-email">Business Email</label>
                <input type="email" class="form-control" name="email" id="rfq-email" required placeholder="john@brandname.com">
              </div>

              <div class="form-group">
                <label class="form-label" for="rfq-phone">Phone / WhatsApp (Optional)</label>
                <input type="tel" class="form-control" name="phone" id="rfq-phone" placeholder="+1 (555) 000-0000">
              </div>

              <div class="form-group">
                <label class="form-label" for="rfq-details">Project Specifications</label>
                <textarea class="form-control" name="details" id="rfq-details" rows="4" required maxlength="3000" placeholder="Mention garment style, fabric GSM, print or embroidery placement, sizing breakdown..."></textarea>
              </div>

              <button type="submit" class="btn btn-primary" style="width: 100%;">Submit RFQ Request</button>
            </form>
          </div>
        </div>
      </div>
    </section>

    <!-- Frequently Asked Questions -->
    <section class="section section-alt" id="faq">
      <div class="container">
        <div class="section-header section-header--center">
          <span class="section-kicker">FAQ</span>
          <h2>Frequently Asked Questions</h2>
          <p>Answers on minimum order quantities, sampling lead times, fabric customization, and international freight.</p>
        </div>

        <div class="faq-list">
          <?php foreach ($faqs as $faqIndex => $faq): ?>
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

    <!-- Direct Contact Band -->
    <section class="cta-band">
      <div class="container cta-band-inner">
        <div>
          <h2><?= $esc($site['cta_band_title'] ?? 'Ready to Start Your Next Production Run?') ?></h2>
          <p><?= $esc($site['cta_band_desc'] ?? '') ?></p>
        </div>
        <div class="cta-band-actions">
          <a href="https://wa.me/<?= $esc($waDigits) ?>?text=Hi%2C%20I%27m%20interested%20in%20bulk%20manufacturing%20with%20Hassh%20Wears." target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">
            WhatsApp Us Now
          </a>
          <a href="mailto:<?= $esc($site['email'] ?? 'hasshwears@gmail.com') ?>" class="btn btn-outline-light">
            Email Tech Pack
          </a>
        </div>
      </div>
    </section>
  </main>

  <?php include __DIR__ . '/../partials/footer.php'; ?>
  <script src="app.js"></script>
</body>
</html>
