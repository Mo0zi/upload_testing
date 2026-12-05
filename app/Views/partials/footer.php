<?php
$fBrand = $site['brand'] ?? [];
$fCats = $site['categories'] ?? [];
$fCore = ['street-wear', 'sports-wear', 'activewear-gymwear', 'fightwear-mma', 'fashion-wear', 'work-wear'];
$fCatUrl = static fn (string $slug): string => in_array($slug, $fCore, true) ? '/' . $slug . '.php' : '/category/' . $slug;
$fEsc = static fn (mixed $v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$waNum = preg_replace('/[^0-9]/', '', (string) ($fBrand['whatsapp_number'] ?? '923480074374'));
?>
<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-brand-col">
      <a href="/" class="footer-brand-link" aria-label="Hassh Wears Home">
        <img src="/images/logo.svg" alt="Hassh Wears" class="footer-logo-img">
        <span class="footer-brand-name notranslate" translate="no"><?= $fEsc($fBrand['name'] ?? 'HASSH WEARS') ?></span>
      </a>
      <p class="footer-brand-desc">
        <?= $fEsc($fBrand['footer_desc'] ?? 'Sialkot-based cut-and-sew manufacturer producing custom streetwear, fashion apparel, sportswear, and workwear for global brands.') ?>
      </p>
      <div class="footer-socials">
        <a href="<?= $fEsc($fBrand['facebook_url'] ?? 'https://www.facebook.com/HASSHWEARS') ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
        </a>
        <a href="<?= $fEsc($fBrand['instagram_url'] ?? 'https://www.instagram.com/hassh_wears/') ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
        </a>
        <a href="<?= $fEsc($fBrand['tiktok_url'] ?? 'https://www.tiktok.com/@hassh_wears') ?>" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>
        </a>
        <a href="<?= $fEsc($fBrand['linkedin_url'] ?? 'https://www.linkedin.com/company/102901404') ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
        </a>
      </div>
    </div>

    <div class="footer-col">
      <h4>Categories</h4>
      <ul>
        <?php foreach ($fCats as $cSlug => $cObj): if (empty($cObj['enabled'])) continue; ?>
          <li><a href="<?= $fEsc($fCatUrl((string) $cSlug)) ?>"><?= $fEsc($cObj['card_title'] ?? $cObj['title'] ?? $cSlug) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Company &amp; Guides</h4>
      <ul>
        <li><a href="/manufacturing-guide.php">Manufacturing &amp; GSM Guide</a></li>
        <li><a href="/#services">Customization &amp; Labels</a></li>
        <li><a href="/#process">Production Process</a></li>
        <li><a href="/#reviews">Client Reviews</a></li>
        <li><a href="/#rfq">Request A Quote</a></li>
        <li><a href="/de-hersteller.php">European Brands Export</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Quick Contacts</h4>
      <ul class="footer-contact-list">
        <li>
          <strong>Factory Address</strong>
          <span><?= $fEsc($fBrand['address'] ?? 'Shah Street, Mohalla Nasir Road, Sialkot 51310, Pakistan') ?></span>
        </li>
        <li>
          <strong>Phone / WhatsApp</strong>
          <a href="tel:<?= $fEsc(preg_replace('/[^0-9+]/', '', (string) ($fBrand['phone'] ?? '+923480074374'))) ?>"><?= $fEsc($fBrand['phone'] ?? '+92 348 0074374') ?></a>
        </li>
        <li>
          <strong>Email</strong>
          <a href="mailto:<?= $fEsc($fBrand['email'] ?? 'hasshwears@gmail.com') ?>"><?= $fEsc($fBrand['email'] ?? 'hasshwears@gmail.com') ?></a>
        </li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <div class="container footer-bottom-inner">
      <p>Copyright &copy; 2026 Hassh Wears. All Rights Reserved.</p>
      <div class="footer-legal-links">
        <a href="/privacy-policy.php">Privacy Policy</a>
        <a href="/terms-of-service.php">Terms Of Service</a>
        <a href="/#faq">FAQ</a>
      </div>
    </div>
  </div>
</footer>

<div class="sticky-actions">
  <a href="https://wa.me/<?= $fEsc($waNum) ?>" class="float-whatsapp" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
      <path d="M12 2C6.477 2 2 6.477 2 12c0 1.884.52 3.654 1.423 5.176L2.04 21.724a.5.5 0 00.636.636l4.548-1.383A9.957 9.957 0 0012 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm.05 18.25c-1.573 0-3.094-.416-4.44-1.207a.5.5 0 00-.472-.036l-2.9.883.883-2.9a.5.5 0 00-.036-.472c-.791-1.346-1.207-2.867-1.207-4.44 0-4.825 3.925-8.75 8.75-8.75s8.75 3.925 8.75 8.75-3.925 8.75-8.75 8.75z"/>
    </svg>
  </a>
</div>
