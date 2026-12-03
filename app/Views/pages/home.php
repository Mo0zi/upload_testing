<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Hassh Wears | OEM &amp; Private Label Apparel Manufacturer in Sialkot</title>
  <meta name="description" content="Hassh Wears is an OEM and private label clothing manufacturer in Sialkot, Pakistan producing custom streetwear, fashion wear, sportswear, and workwear for global brands.">
  <meta name="robots" content="index, follow">

  <meta property="og:type" content="website">
  <meta property="og:url" content="https://hasshwears.com/">
  <meta property="og:title" content="Hassh Wears | OEM &amp; Private Label Apparel Manufacturer">
  <meta property="og:description" content="Custom streetwear, fashion wear, sportswear, and workwear manufactured in Sialkot, Pakistan with low MOQs and worldwide shipping.">
  <meta property="og:image" content="https://hasshwears.com/images/cat_streetwear.png">
  <meta name="google-site-verification" content="35prNkPyF78oWivRJtRWPLqUvDKV8KqBThQBHhaRxtI" />
  <link rel="canonical" href="https://hasshwears.com/">
  <link rel="icon" type="image/svg+xml" href="images/logo.svg">
  <link rel="stylesheet" href="index.css">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "Organization",
        "@id": "https://hasshwears.com/#organization",
        "name": "Hassh Wears",
        "url": "https://hasshwears.com/",
        "logo": "https://hasshwears.com/images/logo.svg",
        "sameAs": [
          "https://www.linkedin.com/company/102901404",
          "https://www.instagram.com/hassh_wears/",
          "https://www.tiktok.com/@hassh_wears",
          "https://www.facebook.com/HASSHWEARS"
        ]
      },
      {
        "@type": "LocalBusiness",
        "@id": "https://hasshwears.com/#localbusiness",
        "name": "Hassh Wears Factory",
        "image": "https://hasshwears.com/images/stitching2.jpg",
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "Shah street moh nasir road",
          "addressLocality": "Sialkot",
          "addressRegion": "Punjab",
          "postalCode": "51310",
          "addressCountry": "PK"
        },
        "telephone": "+923480074374"
      }
    ]
  }
  </script>
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to content</a>

  <?php if (!empty($successMessage) || !empty($errorMessage)): ?>
    <div class="flash-banner<?= !empty($errorMessage) ? ' flash-banner--error' : '' ?>" role="status">
      <span><?= htmlspecialchars($successMessage ?: $errorMessage, ENT_QUOTES, 'UTF-8') ?></span>
      <button type="button" class="flash-close" onclick="this.parentElement.style.display='none'" aria-label="Dismiss notification">&times;</button>
    </div>
  <?php endif; ?>

  <?php
  $isHome = true;
  $activePage = 'home';
  include __DIR__ . '/../partials/header.php';
  ?>

  <main id="main-content">
    <!-- Hero Slider (ZainFit-inspired 2-column showcase) -->
    <section class="hero-slider" id="hero" aria-label="Featured manufacturing capabilities">
      <div class="hero-slides">
        <div class="hero-slide is-active" style="background-image: url('images/stitching2.jpg');">
          <div class="hero-slide-accent" aria-hidden="true"></div>
          <div class="container">
            <div class="hero-layout">
              <div class="hero-content">
                <span class="hero-eyebrow">Custom Streetwear &amp; Fleece</span>
                <h1>OEM &amp; Private Label Apparel Manufacturer</h1>
                <p>Cut-and-sew production in Sialkot for heavyweight hoodies, oversized tees, cargos, and outerwear tailored to your brand specs.</p>
                <div class="hero-cta-group">
                  <a href="#rfq" class="btn btn-primary" id="btn-hero-rfq">Get A Quote</a>
                  <a href="street-wear.php" class="btn btn-outline-light">Explore Streetwear</a>
                </div>
              </div>

              <div class="hero-showcase">
                <div class="hero-showcase-col">
                  <div class="hero-frame hero-frame--tall">
                    <img src="images/cat_streetwear.png" alt="Custom streetwear hoodies manufactured by Hassh Wears">
                  </div>
                  <div class="hero-points-card">
                    <ul>
                      <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        In-House Cut &amp; Sew
                      </li>
                      <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        Private Label | Low MOQ
                      </li>
                      <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        Strict Multi-Stage QC
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="hero-frame hero-frame--square">
                  <img src="images/embroidery.png" alt="3D puff embroidery finish on custom fleece">
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="hero-slide" style="background-image: url('images/sourcing.jpg');">
          <div class="hero-slide-accent" aria-hidden="true"></div>
          <div class="container">
            <div class="hero-layout">
              <div class="hero-content">
                <span class="hero-eyebrow">Sportswear &amp; Teamwear</span>
                <h1>Custom Sportswear &amp; Activewear Manufacturer</h1>
                <p>Performance-driven team jerseys, compression leggings, gym shorts, and tracksuits with full sublimation and flatlock seams.</p>
                <div class="hero-cta-group">
                  <a href="#rfq" class="btn btn-primary">Request Sample Run</a>
                  <a href="sports-wear.php" class="btn btn-outline-light">Explore Sportswear</a>
                </div>
              </div>

              <div class="hero-showcase">
                <div class="hero-showcase-col">
                  <div class="hero-frame hero-frame--tall">
                    <img src="images/cat_sportswear.png" alt="Custom athletic sportswear and jerseys" loading="lazy">
                  </div>
                  <div class="hero-points-card">
                    <ul>
                      <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        Full-Bleed Sublimation
                      </li>
                      <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        4-Way Stretch Fabrics
                      </li>
                      <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        7&ndash;10 Day Sample Dispatch
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="hero-frame hero-frame--square">
                  <img src="images/printing.png" alt="Sublimation printing press for performance apparel" loading="lazy">
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="hero-slide" style="background-image: url('images/cutting.jpg');">
          <div class="hero-slide-accent" aria-hidden="true"></div>
          <div class="container">
            <div class="hero-layout">
              <div class="hero-content">
                <span class="hero-eyebrow">Fashion &amp; Utility Workwear</span>
                <h1>Tailored Collections &amp; Industrial Uniforms</h1>
                <p>Structured fashion co-ords, blazers, reinforced cargo trousers, and corporate uniforms built from certified textiles.</p>
                <div class="hero-cta-group">
                  <a href="#process" class="btn btn-primary">See Production Process</a>
                  <a href="work-wear.php" class="btn btn-outline-light">Explore Workwear</a>
                </div>
              </div>

              <div class="hero-showcase">
                <div class="hero-showcase-col">
                  <div class="hero-frame hero-frame--tall">
                    <img src="images/cat_fashionwear.png" alt="Tailored fashion apparel manufactured by Hassh Wears" loading="lazy">
                  </div>
                  <div class="hero-points-card">
                    <ul>
                      <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        CAD Pattern Grading
                      </li>
                      <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        Custom Hardware &amp; Trims
                      </li>
                      <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        Global Air &amp; Sea Freight
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="hero-frame hero-frame--square">
                  <img src="images/cat_workwear.png" alt="Industrial workwear and reinforced trousers" loading="lazy">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="hero-controls" aria-label="Slide controls">
        <div class="container hero-controls-inner">
          <div class="hero-dots">
            <button type="button" class="hero-dot is-active" data-slide="0" aria-label="Slide 1"></button>
            <button type="button" class="hero-dot" data-slide="1" aria-label="Slide 2"></button>
            <button type="button" class="hero-dot" data-slide="2" aria-label="Slide 3"></button>
          </div>
          <div class="hero-arrows">
            <button type="button" class="hero-nav-btn" id="hero-prev" aria-label="Previous slide">&#10094;</button>
            <button type="button" class="hero-nav-btn" id="hero-next" aria-label="Next slide">&#10095;</button>
          </div>
        </div>
      </div>
    </section>

    <!-- Who We Are / About Section -->
    <section class="section" id="about">
      <div class="container about-grid">
        <div class="about-media">
          <img src="images/order_trigger.jpg" alt="Hassh Wears garment manufacturing floor in Sialkot" loading="lazy">
          <div class="about-stat-box">
            <div>
              <strong>1000+</strong>
              <span>Brands Supplied</span>
            </div>
            <div>
              <strong>50+</strong>
              <span>Export Markets</span>
            </div>
          </div>
        </div>

        <div class="about-copy">
          <span class="section-kicker">Who We Are &mdash; Hassh Wears</span>
          <h2>Sialkot Apparel Manufacturing &amp; Global Export</h2>
          <p>
            Hassh Wears manufactures custom garments for independent labels, sportswear teams, and wholesale buyers from our facility in Sialkot, Pakistan. Every stage &mdash; from fabric sourcing and pattern grading to embroidery, printing, and final packing &mdash; is managed in-house.
          </p>
          <p>
            Whether you are sampling a capsule drop or scaling a recurring seasonal program, our production team matches your GSM, fit chart, and wash tolerances before bulk cutting begins.
          </p>

          <ul class="check-list">
            <li>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
              Certified Fabrics &amp; Custom Dyeing
            </li>
            <li>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
              Factory-Direct Bulk Pricing
            </li>
            <li>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
              Pre-Production Sample Approval
            </li>
            <li>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
              Complete Private Label Packaging
            </li>
          </ul>

          <a href="#rfq" class="btn btn-primary">Request Factory Quote</a>
        </div>
      </div>
    </section>

    <!-- Product Categories -->
    <section class="section section-alt" id="products">
      <div class="container">
        <div class="section-header section-header--center">
          <span class="section-kicker">Explore Our Product Range</span>
          <h2>Core Manufacturing Categories</h2>
          <p>Four dedicated production lines engineered for streetwear labels, fashion houses, athletic teams, and industrial buyers.</p>
        </div>

        <div class="categories-grid">
          <a href="street-wear.php" class="category-card" id="cat-streetwear">
            <div class="category-card-media">
              <img src="images/cat_streetwear.png" alt="Custom streetwear hoodies and oversized tees" loading="lazy">
            </div>
            <div class="category-card-body">
              <h3>Street Wear</h3>
              <p>Heavyweight hoodies, oversized tees, French terry joggers, cargo pants, and varsity jackets.</p>
              <span class="category-link">View Street Wear &rarr;</span>
            </div>
          </a>

          <a href="fashion-wear.php" class="category-card" id="cat-fashionwear">
            <div class="category-card-media">
              <img src="images/cat_fashionwear.png" alt="Custom fashion wear co-ord sets and tailored pieces" loading="lazy">
            </div>
            <div class="category-card-body">
              <h3>Fashion Wear</h3>
              <p>Tailored blazers, co-ord sets, dresses, knit tops, button-down shirts, and wide-leg trousers.</p>
              <span class="category-link">View Fashion Wear &rarr;</span>
            </div>
          </a>

          <a href="sports-wear.php" class="category-card" id="cat-sportswear">
            <div class="category-card-media">
              <img src="images/cat_sportswear.png" alt="Custom performance sportswear and team uniforms" loading="lazy">
            </div>
            <div class="category-card-body">
              <h3>Sports Wear</h3>
              <p>Sublimated jerseys, compression tights, gym shorts, sports bras, tracksuits, and training tops.</p>
              <span class="category-link">View Sports Wear &rarr;</span>
            </div>
          </a>

          <a href="work-wear.php" class="category-card" id="cat-workwear">
            <div class="category-card-media">
              <img src="images/cat_workwear.png" alt="Custom industrial workwear and uniforms" loading="lazy">
            </div>
            <div class="category-card-body">
              <h3>Work Wear</h3>
              <p>Cargo work trousers, hi-vis jackets, coveralls, mechanic overalls, polos, and corporate uniforms.</p>
              <span class="category-link">View Work Wear &rarr;</span>
            </div>
          </a>
        </div>
      </div>
    </section>

    <!-- Why Choose Us -->
    <section class="section">
      <div class="container why-grid">
        <div>
          <div class="section-header" style="margin-bottom: 12px;">
            <span class="section-kicker">Why Choose Hassh Wears</span>
            <h2>Built for Repeat Production Consistency</h2>
            <p>Consistent sizing, clean stitching, and predictable turnaround across reorders so your collection stays uniform across drops.</p>
          </div>

          <div class="pillar-list">
            <div class="pillar-item">
              <h3>In-Line Quality Control</h3>
              <p>Measurements, seam strength, print curing, and fabric shading are checked at cutting, stitching, and finishing.</p>
            </div>
            <div class="pillar-item">
              <h3>OEM &amp; Custom Trims</h3>
              <p>Custom hardware, zipper pulls, woven neck labels, care tags, and frosted or recycled polybags.</p>
            </div>
            <div class="pillar-item">
              <h3>Sample Before Bulk</h3>
              <p>Prototype samples ship in 7&ndash;10 days after tech pack confirmation so you verify fit and fabric handfeel first.</p>
            </div>
            <div class="pillar-item">
              <h3>Direct Export Handling</h3>
              <p>Clear packing lists, commercial invoices, and scheduled air or sea dispatch to USA, UK, EU, Canada, and UAE.</p>
            </div>
          </div>
        </div>

        <div class="why-media">
          <img src="images/finishing.jpg" alt="Garment pressing and final quality inspection" loading="lazy">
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
          <article class="capability-card">
            <div class="capability-media">
              <img src="images/embroidery.png" alt="3D puff and flat multi-head embroidery" loading="lazy">
            </div>
            <div class="capability-body">
              <h3>Custom Embroidery</h3>
              <p>Flat, 3D puff, chenille patches, and chain-stitch embroidery run on multi-head industrial Tajima machines.</p>
              <a href="#rfq">Inquire about embroidery &rarr;</a>
            </div>
          </article>

          <article class="capability-card">
            <div class="capability-media">
              <img src="images/screenprinting.png" alt="Multi-color plastisol screen printing press" loading="lazy">
            </div>
            <div class="capability-body">
              <h3>Screen Printing</h3>
              <p>Plastisol, water-based, discharge, puff, and crackle ink prints cured for wash fastness on heavy fleece and tees.</p>
              <a href="#rfq">Inquire about screen print &rarr;</a>
            </div>
          </article>

          <article class="capability-card">
            <div class="capability-media">
              <img src="images/printing.png" alt="All-over sublimation printing for athletic wear" loading="lazy">
            </div>
            <div class="capability-body">
              <h3>Sublimation &amp; Heat Transfer</h3>
              <p>Full-bleed dye sublimation for polyester sportswear alongside silicone, reflective, and DTF heat transfers.</p>
              <a href="#rfq">Inquire about sublimation &rarr;</a>
            </div>
          </article>

          <article class="capability-card">
            <div class="capability-media">
              <img src="images/patternmaking.png" alt="Custom apparel pattern drafting and grading" loading="lazy">
            </div>
            <div class="capability-body">
              <h3>Pattern Making &amp; Grading</h3>
              <p>Custom silhouettes drafted from your tech pack or reference garment and graded across XS&ndash;3XL size runs.</p>
              <a href="#rfq">Inquire about patterns &rarr;</a>
            </div>
          </article>

          <article class="capability-card">
            <div class="capability-media">
              <img src="images/labeling.png" alt="Woven labels and custom cardboard hang tags" loading="lazy">
            </div>
            <div class="capability-body">
              <h3>Private Labeling</h3>
              <p>Damask woven neck labels, satin care labels, neck taping, custom embossed buttons, and die-cut hang tags.</p>
              <a href="#rfq">Inquire about labeling &rarr;</a>
            </div>
          </article>

          <article class="capability-card">
            <div class="capability-media">
              <img src="images/packaging.png" alt="Custom frosted polybag and retail box packaging" loading="lazy">
            </div>
            <div class="capability-body">
              <h3>Custom Packaging</h3>
              <p>Branded zipper bags, biodegradable mailers, barcode stickers, and export cartons ready for fulfillment centers.</p>
              <a href="#rfq">Inquire about packaging &rarr;</a>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- 8-Step Production Process -->
    <section class="section" id="process">
      <div class="container">
        <div class="section-header section-header--center">
          <span class="section-kicker">How Production Works</span>
          <h2>8-Stage Factory Workflow</h2>
          <p>Transparent milestones from your first tech pack or reference sample through final global shipment.</p>
        </div>

        <div class="process-grid">
          <div class="process-card">
            <div class="process-thumb">
              <img src="images/order_trigger.jpg" alt="Tech pack review and order confirmation" loading="lazy">
              <span class="process-step-num">01</span>
            </div>
            <div class="process-body">
              <h3>Tech Pack &amp; Quote</h3>
              <p>Review sketches, size specs, target GSM, and quantities; receive pricing and timeline within 12&ndash;24 hours.</p>
            </div>
          </div>

          <div class="process-card">
            <div class="process-thumb">
              <img src="images/sourcing.jpg" alt="Fabric and Pantone color sourcing" loading="lazy">
              <span class="process-step-num">02</span>
            </div>
            <div class="process-body">
              <h3>Fabric &amp; Dye Sourcing</h3>
              <p>Mill knitting, Pantone lab dips, enzyme washes, and trim sourcing matched to your material sheet.</p>
            </div>
          </div>

          <div class="process-card">
            <div class="process-thumb">
              <img src="images/cutting.jpg" alt="CAD pattern grading and fabric cutting" loading="lazy">
              <span class="process-step-num">03</span>
            </div>
            <div class="process-body">
              <h3>Pattern &amp; Cutting</h3>
              <p>CAD grading across all sizes followed by fabric relaxation and precision layer cutting.</p>
            </div>
          </div>

          <div class="process-card">
            <div class="process-thumb">
              <img src="images/stitching2.jpg" alt="Cut and sew garment assembly line" loading="lazy">
              <span class="process-step-num">04</span>
            </div>
            <div class="process-body">
              <h3>Cut &amp; Sew Assembly</h3>
              <p>Flatlock, overlock, coverstitch, and twin-needle reinforcement handled by dedicated line operators.</p>
            </div>
          </div>

          <div class="process-card">
            <div class="process-thumb">
              <img src="images/embroidery_print.jpg" alt="Garment printing and embroidery decoration" loading="lazy">
              <span class="process-step-num">05</span>
            </div>
            <div class="process-body">
              <h3>Print &amp; Embroidery</h3>
              <p>In-house screen printing, sublimation, DTG, and multi-head embroidery with heat curing.</p>
            </div>
          </div>

          <div class="process-card">
            <div class="process-thumb">
              <img src="images/finishing.jpg" alt="Steam pressing and measurement QC" loading="lazy">
              <span class="process-step-num">06</span>
            </div>
            <div class="process-body">
              <h3>Inspection &amp; Pressing</h3>
              <p>Thread trimming, steam pressing, needle detection, and tolerance verification against approved sample.</p>
            </div>
          </div>

          <div class="process-card">
            <div class="process-thumb">
              <img src="images/labeling.png" alt="Hang tags and private label packing" loading="lazy">
              <span class="process-step-num">07</span>
            </div>
            <div class="process-body">
              <h3>Labeling &amp; Packing</h3>
              <p>Woven tags, size stickers, folding, and polybagging into double-wall export cartons.</p>
            </div>
          </div>

          <div class="process-card">
            <div class="process-thumb">
              <img src="images/delivery.jpg" alt="Export freight dispatch worldwide" loading="lazy">
              <span class="process-step-num">08</span>
            </div>
            <div class="process-body">
              <h3>Global Dispatch</h3>
              <p>Express air courier (DHL/FedEx) or consolidated sea freight with full export documentation.</p>
            </div>
          </div>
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
          <div class="fabric-card">
            <span class="fabric-weight">380 &ndash; 500 GSM</span>
            <h3>Heavyweight Loopback &amp; Brushed Fleece</h3>
            <p>Engineered for boxy hoodies, crewnecks, and structured sweatpants with low shrinkage and clean print surface.</p>
            <dl class="fabric-specs">
              <div><dt>Composition</dt><dd>100% Cotton / 80-20 CVC</dd></div>
              <div><dt>Finishes</dt><dd>Enzyme, Acid, Vintage Wash</dd></div>
              <div><dt>Primary Use</dt><dd>Hoodies, Sweatpants</dd></div>
            </dl>
          </div>

          <div class="fabric-card">
            <span class="fabric-weight">180 &ndash; 280 GSM</span>
            <h3>Combed &amp; Organic Cotton Jersey</h3>
            <p>Compact-spun ring cotton with smooth handfeel for oversized streetwear tees, fashion tops, and polos.</p>
            <dl class="fabric-specs">
              <div><dt>Composition</dt><dd>100% Combed / GOTS Organic</dd></div>
              <div><dt>Knits</dt><dd>Single Jersey, Pique, Interlock</dd></div>
              <div><dt>Primary Use</dt><dd>Tees, Polos, Loungewear</dd></div>
            </dl>
          </div>

          <div class="fabric-card">
            <span class="fabric-weight">220 &ndash; 320 GSM</span>
            <h3>Performance Nylon &amp; Poly-Spandex</h3>
            <p>Four-way stretch recovery, moisture wicking, and abrasion resistance for activewear and industrial workwear.</p>
            <dl class="fabric-specs">
              <div><dt>Composition</dt><dd>Nylon/Elastane &amp; Poly Twill</dd></div>
              <div><dt>Properties</dt><dd>4-Way Stretch, Quick-Dry</dd></div>
              <div><dt>Primary Use</dt><dd>Leggings, Jerseys, Cargos</dd></div>
            </dl>
          </div>
        </div>
      </div>
    </section>

    <!-- Factory Stats Band -->
    <section class="stats-band" aria-label="Manufacturing scale metrics">
      <div class="container stats-band-grid">
        <div class="stats-band-item">
          <strong>1M+</strong>
          <span>Garments Produced</span>
        </div>
        <div class="stats-band-item">
          <strong>10&ndash;15 Days</strong>
          <span>Average Bulk Turnaround</span>
        </div>
        <div class="stats-band-item">
          <strong>1,000+</strong>
          <span>Global Brand Clients</span>
        </div>
        <div class="stats-band-item">
          <strong>30 pcs</strong>
          <span>Standard Bulk MOQ</span>
        </div>
      </div>
    </section>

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
                <option value="streetwear">Streetwear (Hoodies / Sweats)</option>
                <option value="fashionwear">Fashion Wear (Dresses / Co-ords)</option>
                <option value="casualwear">Casual Wear (Polos / Tees)</option>
                <option value="sportswear">Sportswear (Jerseys / Leggings)</option>
                <option value="workwear">Workwear (Cargos / Uniforms)</option>
              </select>
            </div>

            <div class="form-group">
              <label class="form-label" for="calc-quantity">Quantity (Minimum 30 pcs)</label>
              <input type="number" class="form-control" id="calc-quantity" min="30" value="30">
            </div>

            <div class="form-group">
              <span class="form-label">Customizations Needed</span>
              <div class="checkbox-grid">
                <label class="checkbox-item">
                  <input type="checkbox" id="custom-print" checked> Custom Print
                </label>
                <label class="checkbox-item">
                  <input type="checkbox" id="custom-embroid"> Custom Embroidery
                </label>
                <label class="checkbox-item">
                  <input type="checkbox" id="custom-label" checked> Custom Labels
                </label>
              </div>
            </div>

            <div class="estimator-summary">
              <div class="estimator-row">
                <span>Selected Run Size:</span>
                <span class="estimator-value" id="est-moq">30 pcs</span>
              </div>
              <button type="button" class="btn btn-primary" style="width: 100%;" id="btn-apply-estimate">Apply Estimate to RFQ Form</button>
            </div>
          </div>

          <div class="panel-card" id="rfq-form-container">
            <h3>Request an Instant Bulk Quote</h3>
            <form id="rfq-form" method="POST" action="rfq">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
              <input type="hidden" name="category" id="rfq-category" value="streetwear">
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
                <textarea class="form-control" name="details" id="rfq-details" rows="4" required maxlength="3000" placeholder="Mention garment style, fabric GSM, print or embroidery placement, sizing breakdown, or attachable notes..."></textarea>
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
          <div class="faq-item active">
            <button type="button" class="faq-question" aria-expanded="true">
              <h3>What is your minimum order quantity (MOQ) for custom clothing?</h3>
              <span class="faq-icon" aria-hidden="true">-</span>
            </button>
            <div class="faq-answer">
              <p>Our standard bulk MOQ is 30 pieces per style and color, with flexible trial runs starting from 10 pieces per style for select stock-fabric programs so startups can test collections before scaling.</p>
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-question" aria-expanded="false">
              <h3>Do you provide pre-production samples before bulk manufacturing?</h3>
              <span class="faq-icon" aria-hidden="true">+</span>
            </button>
            <div class="faq-answer">
              <p>Yes. Pre-production samples ship within 7&ndash;10 days after your tech pack and fabric GSM are confirmed. You approve fit, stitching, and print/embroidery quality before bulk cutting starts.</p>
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-question" aria-expanded="false">
              <h3>What fabric options do you offer for streetwear and sportswear?</h3>
              <span class="faq-icon" aria-hidden="true">+</span>
            </button>
            <div class="faq-answer">
              <p>We produce with 100% loopback and brushed cotton fleece (380&ndash;500 GSM), combed and GOTS organic cotton jersey (180&ndash;240 GSM), nylon-spandex athletic blends, and durable poly-cotton twills, plus custom Pantone dyeing.</p>
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-question" aria-expanded="false">
              <h3>Where are you located, and do you ship worldwide?</h3>
              <span class="faq-icon" aria-hidden="true">+</span>
            </button>
            <div class="faq-answer">
              <p>Our factory is in Sialkot, Pakistan. We deliver door-to-door worldwide via DHL, FedEx, air cargo, and sea freight to the USA, UK, Canada, Europe, Australia, and the Middle East.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Direct Contact Band -->
    <section class="cta-band">
      <div class="container cta-band-inner">
        <div>
          <h2>Ready to Start Your Next Production Run?</h2>
          <p>Speak directly with our Sialkot production desk on WhatsApp or email your tech pack.</p>
        </div>
        <div class="cta-band-actions">
          <a href="https://wa.me/923480074374?text=Hi%2C%20I%27m%20interested%20in%20bulk%20manufacturing%20with%20Hassh%20Wears." target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">
            WhatsApp Us Now
          </a>
          <a href="mailto:hasshwears@gmail.com" class="btn btn-outline-light">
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
