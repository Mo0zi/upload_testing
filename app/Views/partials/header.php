<?php
declare(strict_types=1);

$isHome = $isHome ?? false;
$prefix = $isHome ? '' : '/';
$activePage = $activePage ?? '';
$brand = $site['brand'] ?? [];
$navCategories = $site['categories'] ?? [];
$coreSlugs = ['street-wear', 'sports-wear', 'activewear-gymwear', 'fightwear-mma', 'fashion-wear', 'work-wear'];
$catUrl = static fn (string $slug): string => in_array($slug, $coreSlugs, true) ? '/' . $slug . '.php' : '/category/' . $slug;
$esc = static fn (mixed $v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
?>
<div class="topbar">
  <div class="container topbar-inner">
    <div class="topbar-meta">
      <span><?= $esc($brand['address'] ?? 'Shah Street, Mohalla Nasir Road, Sialkot 51310, Pakistan') ?></span>
      <span class="topbar-sep" aria-hidden="true">|</span>
      <a href="tel:<?= $esc(preg_replace('/[^0-9+]/', '', (string) ($brand['phone'] ?? '+923480074374'))) ?>"><?= $esc($brand['phone'] ?? '+92 348 0074374') ?></a>
      <span class="topbar-sep" aria-hidden="true">|</span>
      <a href="mailto:<?= $esc($brand['email'] ?? 'hasshwears@gmail.com') ?>"><?= $esc($brand['email'] ?? 'hasshwears@gmail.com') ?></a>
    </div>
    <div class="topbar-note"><?= $esc($brand['topbar_note'] ?? 'OEM & Private Label Apparel Manufacturer') ?></div>
  </div>
</div>

<header id="main-header" class="site-header">
  <div class="container nav-container">
    <a href="<?= $isHome ? '#hero' : '/' ?>" class="logo" id="header-logo" aria-label="Hassh Wears Home">
      <img src="/images/logo.svg" alt="Hassh Wears" class="logo-img">
      <span class="logo-wordmark notranslate" translate="no">
        <strong><?= $esc($brand['name'] ?? 'HASSH WEARS') ?></strong>
        <small><?= $esc($brand['tagline'] ?? 'Apparel Mfg.') ?></small>
      </span>
    </a>

    <nav aria-label="Main Navigation">
      <ul class="nav-menu" id="nav-links">
        <li><a href="<?= $isHome ? '#hero' : '/' ?>" class="nav-link<?= $isHome ? ' active' : '' ?>">Home</a></li>
        <li><a href="<?= $prefix ?>#about" class="nav-link">About</a></li>
        <li class="nav-dropdown">
          <a href="<?= $prefix ?>#products" class="nav-link<?= isset($navCategories[$activePage]) ? ' active' : '' ?>">Categories</a>
          <ul class="nav-submenu">
            <?php foreach ($navCategories as $cSlug => $cObj): if (empty($cObj['enabled'])) continue; ?>
              <li><a href="<?= $esc($catUrl((string) $cSlug)) ?>"><?= $esc($cObj['nav_label'] ?? $cObj['title'] ?? $cSlug) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </li>
        <li><a href="<?= $prefix ?>#services" class="nav-link">Customization</a></li>
        <li><a href="<?= $prefix ?>#process" class="nav-link">Process</a></li>
        <li><a href="/manufacturing-guide.php" class="nav-link<?= $activePage === 'manufacturing-guide' ? ' active' : '' ?>">Guide</a></li>
        <li><a href="/de-hersteller.php" class="nav-link<?= $activePage === 'de-hersteller' ? ' active' : '' ?>">Europe</a></li>
        <li class="nav-mobile-cta"><a href="<?= $prefix ?>#rfq" class="btn btn-primary">Get A Quote</a></li>
      </ul>
    </nav>

    <div class="header-actions">
      <div class="lang-switcher notranslate" translate="no">
        <svg class="lang-switcher-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <circle cx="12" cy="12" r="10"/>
          <line x1="2" y1="12" x2="22" y2="12"/>
          <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
        </svg>
        <select id="site-lang-select" class="lang-select" aria-label="Translate website language">
          <option value="en">EN &middot; English</option>
          <option value="de">DE &middot; Deutsch</option>
          <option value="fr">FR &middot; Fran&ccedil;ais</option>
          <option value="es">ES &middot; Espa&ntilde;ol</option>
          <option value="it">IT &middot; Italiano</option>
          <option value="nl">NL &middot; Nederlands</option>
          <option value="pt">PT &middot; Portugu&ecirc;s</option>
          <option value="pl">PL &middot; Polski</option>
          <option value="sv">SV &middot; Svenska</option>
          <option value="da">DA &middot; Dansk</option>
          <option value="no">NO &middot; Norsk</option>
          <option value="fi">FI &middot; Suomi</option>
          <option value="tr">TR &middot; T&uuml;rk&ccedil;e</option>
          <option value="ar">AR &middot; &#1575;&#1604;&#1593;&#1585;&#1576;&#1610;&#1577;</option>
          <option value="ur">UR &middot; &#1575;&#1585;&#1583;&#1608;</option>
          <option value="hi">HI &middot; &#2361;&#2367;&#2344;&#2381;&#2342;&#2368;</option>
          <option value="zh-CN">ZH &middot; &#20013;&#25991;</option>
          <option value="ja">JA &middot; &#26085;&#26412;&#35486;</option>
          <option value="ko">KO &middot; &#54620;&#44397;&#50612;</option>
          <option value="ru">RU &middot; &#1056;&#1091;&#1089;&#1089;&#1082;&#1080;&#1081;</option>
          <option value="id">ID &middot; Indonesia</option>
          <option value="vi">VI &middot; Ti&#7871;ng Vi&#7879;t</option>
          <option value="th">TH &middot; &#3652;&#3607;&#3618;</option>
          <option value="el">EL &middot; &#917;&#955;&#955;&#951;&#957;&#953;&#954;&#940;</option>
          <option value="cs">CS &middot; &#268;e&scaron;tina</option>
          <option value="ro">RO &middot; Rom&acirc;n&#259;</option>
        </select>
        <div id="google_translate_element" class="visually-hidden" aria-hidden="true"></div>
      </div>
      <a href="<?= $prefix ?>#rfq" class="btn btn-primary" id="btn-header-cta">Get A Quote</a>
      <button class="mobile-menu-toggle" id="mobile-toggle" type="button" aria-label="Open navigation" aria-controls="nav-links" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>
