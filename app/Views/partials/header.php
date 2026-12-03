<?php
declare(strict_types=1);

$isHome = $isHome ?? false;
$prefix = $isHome ? '' : '/';
$activePage = $activePage ?? '';
?>
<div class="topbar">
  <div class="container topbar-inner">
    <div class="topbar-meta">
      <span>Shah Street, Mohalla Nasir Road, Sialkot 51310, Pakistan</span>
      <span class="topbar-sep" aria-hidden="true">|</span>
      <a href="tel:+923480074374">+92 348 0074374</a>
      <span class="topbar-sep" aria-hidden="true">|</span>
      <a href="mailto:hasshwears@gmail.com">hasshwears@gmail.com</a>
    </div>
    <div class="topbar-note">OEM &amp; Private Label Apparel Manufacturer</div>
  </div>
</div>

<header id="main-header" class="site-header">
  <div class="container nav-container">
    <a href="<?= $isHome ? '#hero' : '/' ?>" class="logo" id="header-logo" aria-label="Hassh Wears Home">
      <img src="images/logo.svg" alt="Hassh Wears" class="logo-img">
      <span class="logo-wordmark">
        <strong>HASSH WEARS</strong>
        <small>Apparel Mfg.</small>
      </span>
    </a>

    <nav aria-label="Main Navigation">
      <ul class="nav-menu" id="nav-links">
        <li><a href="<?= $isHome ? '#hero' : '/' ?>" class="nav-link<?= $isHome ? ' active' : '' ?>">Home</a></li>
        <li><a href="<?= $prefix ?>#about" class="nav-link">About</a></li>
        <li class="nav-dropdown">
          <a href="<?= $prefix ?>#products" class="nav-link<?= in_array($activePage, ['street-wear', 'fashion-wear', 'sports-wear', 'activewear-gymwear', 'fightwear-mma', 'work-wear'], true) ? ' active' : '' ?>">Categories</a>
          <ul class="nav-submenu">
            <li><a href="street-wear.php">Street Wear</a></li>
            <li><a href="sports-wear.php">Sports Wear</a></li>
            <li><a href="activewear-gymwear.php">Activewear &amp; Gym</a></li>
            <li><a href="fightwear-mma.php">Fightwear &amp; MMA</a></li>
            <li><a href="fashion-wear.php">Fashion Wear</a></li>
            <li><a href="work-wear.php">Work Wear</a></li>
          </ul>
        </li>
        <li><a href="<?= $prefix ?>#services" class="nav-link">Customization</a></li>
        <li><a href="<?= $prefix ?>#process" class="nav-link">Process</a></li>
        <li><a href="manufacturing-guide.php" class="nav-link<?= $activePage === 'manufacturing-guide' ? ' active' : '' ?>">Guide</a></li>
        <li><a href="de-hersteller.php" class="nav-link<?= $activePage === 'de-hersteller' ? ' active' : '' ?>" hreflang="de">DE</a></li>
        <li class="nav-mobile-cta"><a href="<?= $prefix ?>#rfq" class="btn btn-primary">Get A Quote</a></li>
      </ul>
    </nav>

    <div class="header-actions">
      <a href="<?= $prefix ?>#rfq" class="btn btn-primary" id="btn-header-cta">Get A Quote</a>
      <button class="mobile-menu-toggle" id="mobile-toggle" type="button" aria-label="Open navigation" aria-controls="nav-links" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>
