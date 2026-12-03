<?php
declare(strict_types=1);

$isHome = $isHome ?? false;
$prefix = $isHome ? '' : 'index.php';
$activePage = $activePage ?? '';
$content = $content ?? [];
$site = $content['site'] ?? [];
$navCategories = $content['categories'] ?? [];
$esc = static fn (mixed $v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$telHref = preg_replace('/[^+\d]/', '', (string) ($site['phone'] ?? '+923480074374')) ?: '+923480074374';
$catSlugs = array_map(static fn (array $c): string => (string) ($c['slug'] ?? ''), $navCategories);
?>
<div class="topbar">
  <div class="container topbar-inner">
    <div class="topbar-meta">
      <span><?= $esc($site['address'] ?? 'Shah Street, Mohalla Nasir Road, Sialkot 51310, Pakistan') ?></span>
      <span class="topbar-sep" aria-hidden="true">|</span>
      <a href="tel:<?= $esc($telHref) ?>"><?= $esc($site['phone'] ?? '+92 348 0074374') ?></a>
      <span class="topbar-sep" aria-hidden="true">|</span>
      <a href="mailto:<?= $esc($site['email'] ?? 'hasshwears@gmail.com') ?>"><?= $esc($site['email'] ?? 'hasshwears@gmail.com') ?></a>
    </div>
    <div class="topbar-note"><?= $esc($site['topbar_note'] ?? 'OEM & Private Label Apparel Manufacturer') ?></div>
  </div>
</div>

<header id="main-header" class="site-header">
  <div class="container nav-container">
    <a href="<?= $isHome ? '#hero' : 'index.php' ?>" class="logo" id="header-logo" aria-label="<?= $esc($site['brand_name'] ?? 'Hassh Wears') ?> Home">
      <img src="images/logo.svg" alt="<?= $esc($site['brand_name'] ?? 'Hassh Wears') ?>" class="logo-img">
      <span class="logo-wordmark">
        <strong><?= $esc($site['brand_name'] ?? 'HASSH WEARS') ?></strong>
        <small><?= $esc($site['brand_tagline'] ?? 'Apparel Mfg.') ?></small>
      </span>
    </a>

    <nav aria-label="Main Navigation">
      <ul class="nav-menu" id="nav-links">
        <li><a href="<?= $isHome ? '#hero' : 'index.php' ?>" class="nav-link<?= $isHome ? ' active' : '' ?>">Home</a></li>
        <li><a href="<?= $prefix ?>#about" class="nav-link">About</a></li>
        <li class="nav-dropdown">
          <a href="<?= $prefix ?>#products" class="nav-link<?= in_array($activePage, $catSlugs, true) ? ' active' : '' ?>">Categories</a>
          <ul class="nav-submenu">
            <?php foreach ($navCategories as $navCat): ?>
              <?php $catSlug = (string) ($navCat['slug'] ?? ''); ?>
              <li><a href="<?= $esc($catSlug) ?>.php"><?= $esc($navCat['title'] ?? '') ?></a></li>
            <?php endforeach; ?>
          </ul>
        </li>
        <li><a href="<?= $prefix ?>#services" class="nav-link">Customization</a></li>
        <li><a href="<?= $prefix ?>#process" class="nav-link">Process</a></li>
        <li><a href="<?= $prefix ?>#fabrics" class="nav-link">Fabrics</a></li>
        <li><a href="<?= $prefix ?>#faq" class="nav-link">FAQ</a></li>
      </ul>
    </nav>

    <div class="header-actions">
      <a href="<?= $prefix ?>#rfq" class="btn btn-primary" id="btn-header-cta"><?= $esc($site['header_cta_text'] ?? 'Get A Quote') ?></a>
      <button class="mobile-menu-toggle" id="mobile-toggle" type="button" aria-label="Open navigation" aria-controls="nav-links" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>
