<?php
declare(strict_types=1);
/** @var bool $isAuthenticated */
/** @var string $csrfToken */
/** @var string $flashSuccess */
/** @var string $flashError */
/** @var array<string, mixed> $site */
/** @var list<string> $images */
/** @var list<array<string, mixed>> $rfqs */
/** @var string $activeTab */
/** @var string $activeCat */
/** @var bool $isReadOnlyHost */

$h = static fn (mixed $v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$imgUrl = static fn (string $u): string => (str_starts_with($u, 'data:') || str_starts_with($u, 'http://') || str_starts_with($u, 'https://')) ? $u : '/' . ltrim($u, '/');
$theme = $site['theme'] ?? [];
$brand = $site['brand'] ?? [];
$home = $site['home'] ?? [];
$categories = $site['categories'] ?? [];
if ($activeTab === 'theme' && !isset($_GET['tab'])) {
    $activeTab = 'categories';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>Admin Panel | Hassh Wears</title>
  <link rel="icon" type="image/svg+xml" href="/images/logo.svg">
  <style>
    :root {
      --red: <?= $h($theme['red_primary'] ?? '#d91a22') ?>;
      --red-dark: <?= $h($theme['red_dark'] ?? '#b11219') ?>;
      --bg: #f4f6f9;
      --card: #ffffff;
      --dark: #11151d;
      --text: #131722;
      --muted: #64748b;
      --border: #e2e8f0;
    }
    * { box-sizing: border-box; }
    body { margin: 0; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: var(--bg); color: var(--text); }
    a { color: inherit; text-decoration: none; }
    .login-wrap { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; background: var(--dark); }
    .login-card { width: 100%; max-width: 390px; background: #fff; border-radius: 14px; padding: 32px; box-shadow: 0 24px 60px rgba(0,0,0,.35); }
    .login-card h1 { margin: 12px 0 6px; font-size: 1.4rem; }
    .login-card p { margin: 0 0 20px; color: var(--muted); font-size: .9rem; }
    .admin-shell { display: grid; grid-template-columns: 240px 1fr; min-height: 100vh; }
    .sidebar { background: var(--dark); color: #e2e8f0; padding: 20px 14px; display: flex; flex-direction: column; gap: 6px; }
    .sidebar-brand { display: flex; align-items: center; gap: 10px; padding: 4px 10px 16px; border-bottom: 1px solid rgba(255,255,255,.1); margin-bottom: 8px; }
    .sidebar-brand img { width: 30px; height: 30px; }
    .sidebar-brand strong { font-size: .95rem; display: block; }
    .sidebar-brand small { color: #94a3b8; font-size: .74rem; }
    .nav-btn { display: flex; align-items: center; gap: 10px; padding: 11px 12px; border-radius: 9px; font-size: .92rem; font-weight: 600; color: #cbd5e1; border: 0; background: transparent; cursor: pointer; text-align: left; width: 100%; transition: .15s; }
    .nav-btn:hover { background: rgba(255,255,255,.08); color: #fff; }
    .nav-btn.is-active { background: var(--red); color: #fff; }
    .sidebar-footer { margin-top: auto; padding-top: 14px; border-top: 1px solid rgba(255,255,255,.1); display: flex; flex-direction: column; gap: 8px; }
    .main { padding: 24px 28px 64px; max-width: 1160px; }
    .topbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 18px; }
    .topbar h1 { margin: 0; font-size: 1.45rem; }
    .topbar p { margin: 4px 0 0; color: var(--muted); font-size: .88rem; }
    .card { background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 20px; margin-bottom: 18px; }
    .card-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--border); }
    .card-head h2 { margin: 0; font-size: 1.12rem; }
    .grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
    .field { display: flex; flex-direction: column; gap: 5px; margin-bottom: 12px; }
    .field label { font-size: .8rem; font-weight: 700; color: #334155; }
    .field input[type="text"], .field input[type="password"], .field input[type="email"], .field select, .field textarea {
      width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit; font-size: .92rem; background: #fff;
    }
    .field textarea { min-height: 74px; resize: vertical; }
    .color-row { display: flex; align-items: center; gap: 8px; }
    .color-row input[type="color"] { width: 46px; height: 40px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 2px; cursor: pointer; background: #fff; }
    .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 10px 16px; border-radius: 8px; font-weight: 700; font-size: .88rem; cursor: pointer; border: 1px solid transparent; transition: .15s; }
    .btn-primary { background: var(--red); color: #fff; }
    .btn-primary:hover { background: var(--red-dark); }
    .btn-outline { background: #fff; border-color: #cbd5e1; color: var(--text); }
    .btn-outline:hover { border-color: var(--text); }
    .btn-danger { background: #fee2e2; color: #b91c1c; border-color: #fecaca; }
    .btn-sm { padding: 7px 12px; font-size: .8rem; }
    .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: .9rem; font-weight: 600; }
    .alert-ok { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
    .alert-err { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    .alert-warn { background: #fef9c3; color: #854d0e; border: 1px solid #fde047; }
    .cat-pills { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
    .cat-pill { padding: 9px 15px; border-radius: 999px; background: #fff; border: 1px solid #cbd5e1; font-size: .86rem; font-weight: 700; }
    .cat-pill.is-active { background: var(--red); color: #fff; border-color: var(--red); }

    /* Visual Image Picker Widget */
    .img-picker-box { display: flex; align-items: center; gap: 12px; padding: 10px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; }
    .img-picker-thumb { width: 84px; height: 63px; object-fit: cover; border-radius: 7px; border: 1px solid #cbd5e1; background: #fff; flex-shrink: 0; }
    .img-picker-actions { display: flex; flex-direction: column; gap: 6px; flex: 1; min-width: 0; }
    .img-picker-path { font-size: .74rem; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

    /* Product Item Row */
    .item-row { display: grid; grid-template-columns: 160px 1fr; gap: 16px; padding: 16px; border: 1px solid var(--border); border-radius: 10px; background: #f8fafc; margin-bottom: 12px; align-items: start; }
    .item-row-photo { display: flex; flex-direction: column; gap: 8px; }
    .item-row-photo img { width: 160px; height: 120px; object-fit: cover; border-radius: 8px; border: 1px solid #cbd5e1; background: #fff; }
    .item-row-fields { display: flex; flex-direction: column; gap: 8px; }

    details.advanced-box { border: 1px solid var(--border); border-radius: 10px; padding: 14px 16px; margin-top: 16px; background: #fafbfc; }
    details.advanced-box summary { font-weight: 700; font-size: .92rem; cursor: pointer; color: #334155; }

    /* Modal Gallery */
    .modal-backdrop { position: fixed; inset: 0; background: rgba(15, 23, 42, .65); display: none; align-items: center; justify-content: center; padding: 20px; z-index: 9999; }
    .modal-backdrop.is-open { display: flex; }
    .modal-panel { width: 100%; max-width: 820px; max-height: 86vh; background: #fff; border-radius: 14px; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 24px 60px rgba(0,0,0,.35); }
    .modal-head { padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .modal-head h3 { margin: 0; font-size: 1.05rem; }
    .modal-upload-bar { padding: 14px 20px; background: #f8fafc; border-bottom: 1px solid var(--border); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; }
    .modal-body { padding: 18px 20px; overflow-y: auto; display: grid; grid-template-columns: repeat(auto-fill, minmax(132px, 1fr)); gap: 12px; }
    .gallery-opt { border: 2px solid var(--border); border-radius: 9px; padding: 6px; background: #fff; cursor: pointer; text-align: center; transition: .12s; }
    .gallery-opt:hover { border-color: var(--red); transform: translateY(-2px); }
    .gallery-opt img { width: 100%; height: 88px; object-fit: cover; border-radius: 6px; }
    .gallery-opt span { display: block; font-size: .7rem; margin-top: 5px; color: #334155; word-break: break-all; }

    .tab-pane { display: none; }
    .tab-pane.is-active { display: block; }
    table { width: 100%; border-collapse: collapse; font-size: .86rem; }
    th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid var(--border); vertical-align: top; }
    th { background: #f8fafc; font-size: .75rem; text-transform: uppercase; color: var(--muted); }
    @media (max-width: 900px) {
      .admin-shell { grid-template-columns: 1fr; }
      .grid-2, .grid-3, .item-row { grid-template-columns: 1fr; }
      .item-row-photo img { width: 100%; height: 180px; }
    }
  </style>
</head>
<body>
<?php if (!$isAuthenticated): ?>
  <div class="login-wrap">
    <form class="login-card" method="POST" action="/admin/login">
      <input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
      <img src="/images/logo.svg" alt="Hassh Wears" style="width:42px;height:42px;">
      <h1>Hassh Wears Admin</h1>
      <p>Sign in to easily change colors, photos, categories, products, and videos.</p>
      <?php if ($flashError !== ''): ?>
        <div class="alert alert-err"><?= $h($flashError) ?></div>
      <?php endif; ?>
      <div class="field">
        <label for="admin-password">Admin Password</label>
        <input id="admin-password" type="password" name="password" required autofocus placeholder="Enter admin password">
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;">Sign In</button>
      <div style="margin-top:14px;text-align:center;">
        <a href="/" style="font-size:.82rem;color:#64748b;">&larr; Back to Website</a>
      </div>
    </form>
  </div>
<?php else: ?>
  <div class="admin-shell">
    <aside class="sidebar">
      <div class="sidebar-brand">
        <img src="/images/logo.svg" alt="HW">
        <div>
          <strong>HASSH WEARS</strong>
          <small>Easy Site Manager</small>
        </div>
      </div>
      <button type="button" class="nav-btn <?= $activeTab === 'categories' ? 'is-active' : '' ?>" data-tab="categories">&#128230; Categories &amp; Items</button>
      <button type="button" class="nav-btn <?= $activeTab === 'theme' ? 'is-active' : '' ?>" data-tab="theme">&#127912; Colors</button>
      <button type="button" class="nav-btn <?= $activeTab === 'home' ? 'is-active' : '' ?>" data-tab="home">&#127968; Homepage &amp; Videos</button>
      <button type="button" class="nav-btn <?= $activeTab === 'brand' ? 'is-active' : '' ?>" data-tab="brand">&#128222; Contact &amp; Socials</button>
      <button type="button" class="nav-btn <?= $activeTab === 'media' ? 'is-active' : '' ?>" data-tab="media">&#128444; Photo Gallery</button>
      <button type="button" class="nav-btn <?= $activeTab === 'rfqs' ? 'is-active' : '' ?>" data-tab="rfqs">&#128233; Customer Quotes (<?= count($rfqs) ?>)</button>

      <div class="sidebar-footer">
        <a href="/" target="_blank" class="btn btn-outline btn-sm" style="width:100%;">View Live Website &nearr;</a>
        <a href="/admin/export" class="btn btn-outline btn-sm" style="width:100%;">Download Backup (site.json)</a>
        <form method="POST" action="/admin/logout" style="margin:0;">
          <input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
          <button type="submit" class="btn btn-danger btn-sm" style="width:100%;">Sign Out</button>
        </form>
      </div>
    </aside>

    <main class="main">
      <div class="topbar">
        <div>
          <h1>Website Control Panel</h1>
          <p>Pick a tab on the left, make your changes, and click <strong>Save</strong>.</p>
        </div>
        <form method="POST" action="/admin/reset" onsubmit="return confirm('Reset all changes back to default?');">
          <input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
          <button type="submit" class="btn btn-outline btn-sm">Reset Defaults</button>
        </form>
      </div>

      <?php if ($flashSuccess !== ''): ?>
        <div class="alert alert-ok"><?= $h($flashSuccess) ?></div>
      <?php endif; ?>
      <?php if ($flashError !== ''): ?>
        <div class="alert alert-err"><?= $h($flashError) ?></div>
      <?php endif; ?>
      <?php if ($isReadOnlyHost): ?>
        <div class="alert alert-warn">
          Note: On Vercel, live edits apply immediately in this server instance. To keep changes permanently across future deployments, click <strong>Download Backup (site.json)</strong> and commit it to <code>data/site.json</code>.
        </div>
      <?php endif; ?>

      <!-- TAB: CATEGORIES & ITEMS -->
      <section class="tab-pane <?= $activeTab === 'categories' ? 'is-active' : '' ?>" id="tab-categories">
        <div class="cat-pills">
          <?php foreach ($categories as $slug => $catObj): ?>
            <a href="/admin?tab=categories&cat=<?= urlencode((string) $slug) ?>" class="cat-pill <?= $slug === $activeCat ? 'is-active' : '' ?>">
              <?= $h($catObj['title'] ?? $slug) ?> <?= empty($catObj['enabled']) ? '(Hidden)' : '' ?>
            </a>
          <?php endforeach; ?>
        </div>

        <?php if (isset($categories[$activeCat])): $cat = $categories[$activeCat]; ?>
          <form class="card" method="POST" action="/admin/save-category">
            <input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
            <input type="hidden" name="cat_slug" value="<?= $h($activeCat) ?>">
            <div class="card-head">
              <h2><?= $h($cat['title'] ?? $activeCat) ?> &mdash; Settings &amp; Photos</h2>
              <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>

            <div class="field" style="flex-direction:row;align-items:center;gap:8px;margin-bottom:16px;">
              <input type="checkbox" id="cat-enabled" name="cat[enabled]" value="1" <?= !empty($cat['enabled']) ? 'checked' : '' ?> style="width:18px;height:18px;">
              <label for="cat-enabled" style="margin:0;font-size:.9rem;">Show this category on the website</label>
            </div>

            <div class="grid-2">
              <div class="field"><label>Category Name</label><input type="text" name="cat[title]" value="<?= $h($cat['title'] ?? '') ?>"></div>
              <div class="field"><label>Homepage Card Title</label><input type="text" name="cat[card_title]" value="<?= $h($cat['card_title'] ?? '') ?>"></div>
            </div>
            <div class="field"><label>Short Description (Shown on Homepage)</label><textarea name="cat[card_desc]"><?= $h($cat['card_desc'] ?? '') ?></textarea></div>

            <div class="grid-2">
              <div class="field">
                <label>Homepage Card Photo</label>
                <div class="img-picker-box">
                  <img src="<?= $h($imgUrl((string) ($cat['card_image'] ?? 'images/cat_streetwear.png'))) ?>" class="img-picker-thumb" id="prev-card-img" alt="">
                  <div class="img-picker-actions">
                    <input type="hidden" name="cat[card_image]" id="inp-card-img" value="<?= $h($cat['card_image'] ?? '') ?>">
                    <button type="button" class="btn btn-outline btn-sm" onclick="openImagePicker('inp-card-img','prev-card-img')">Change Photo</button>
                    <span class="img-picker-path" id="lbl-card-img"><?= $h(str_starts_with((string) ($cat['card_image'] ?? ''), 'data:') ? 'Custom uploaded photo' : ($cat['card_image'] ?? '')) ?></span>
                  </div>
                </div>
              </div>

              <div class="field">
                <label>Category Page Top Banner Photo</label>
                <div class="img-picker-box">
                  <img src="<?= $h($imgUrl((string) ($cat['heroImage'] ?? 'images/cat_streetwear.png'))) ?>" class="img-picker-thumb" id="prev-hero-img" alt="">
                  <div class="img-picker-actions">
                    <input type="hidden" name="cat[heroImage]" id="inp-hero-img" value="<?= $h($cat['heroImage'] ?? '') ?>">
                    <button type="button" class="btn btn-outline btn-sm" onclick="openImagePicker('inp-hero-img','prev-hero-img')">Change Photo</button>
                    <span class="img-picker-path" id="lbl-hero-img"><?= $h(str_starts_with((string) ($cat['heroImage'] ?? ''), 'data:') ? 'Custom uploaded photo' : ($cat['heroImage'] ?? '')) ?></span>
                  </div>
                </div>
              </div>
            </div>

            <div class="card-head" style="margin-top:22px;">
              <h2>Items / Subcategories inside <?= $h($cat['title'] ?? $activeCat) ?></h2>
              <button type="button" class="btn btn-outline btn-sm" onclick="addSubcat()">+ Add New Item</button>
            </div>

            <div id="subcats-list">
              <?php foreach (($cat['subcategories'] ?? []) as $idx => $sub):
                $sImg = (string) ($sub['image'] ?? 'images/cat_streetwear.png');
              ?>
                <div class="item-row">
                  <div class="item-row-photo">
                    <img src="<?= $h($imgUrl($sImg)) ?>" id="prev-sub-<?= $idx ?>" alt="">
                    <input type="hidden" name="cat[subcategories][<?= $idx ?>][image]" id="inp-sub-<?= $idx ?>" value="<?= $h($sImg) ?>">
                    <button type="button" class="btn btn-outline btn-sm" onclick="openImagePicker('inp-sub-<?= $idx ?>','prev-sub-<?= $idx ?>')">Change Photo</button>
                  </div>
                  <div class="item-row-fields">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                      <strong style="font-size:.86rem;color:#334155;">Item #<?= $idx + 1 ?></strong>
                      <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.item-row').remove()">Remove</button>
                    </div>
                    <div class="field" style="margin:0;"><label>Item Name</label><input type="text" name="cat[subcategories][<?= $idx ?>][title]" value="<?= $h($sub['title'] ?? '') ?>"></div>
                    <div class="field" style="margin:0;"><label>Description</label><input type="text" name="cat[subcategories][<?= $idx ?>][desc]" value="<?= $h($sub['desc'] ?? '') ?>"></div>
                    <input type="hidden" name="cat[subcategories][<?= $idx ?>][alt]" value="<?= $h($sub['alt'] ?? '') ?>">
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

            <details class="advanced-box">
              <summary>Advanced Settings (Page Headings, SEO Tags, MOQ Table &amp; FAQs)</summary>
              <div style="margin-top:14px;">
                <div class="grid-3">
                  <div class="field"><label>Menu Label</label><input type="text" name="cat[nav_label]" value="<?= $h($cat['nav_label'] ?? '') ?>"></div>
                  <div class="field"><label>Card Button Text</label><input type="text" name="cat[card_cta]" value="<?= $h($cat['card_cta'] ?? '') ?>"></div>
                  <div class="field"><label>Page H1 Heading</label><input type="text" name="cat[h1]" value="<?= $h($cat['h1'] ?? '') ?>"></div>
                </div>
                <div class="grid-2">
                  <div class="field"><label>SEO Title</label><input type="text" name="cat[metaTitle]" value="<?= $h($cat['metaTitle'] ?? '') ?>"></div>
                  <div class="field"><label>Intro Title</label><input type="text" name="cat[introTitle]" value="<?= $h($cat['introTitle'] ?? '') ?>"></div>
                </div>
                <div class="field"><label>SEO Meta Description</label><textarea name="cat[metaDescription]"><?= $h($cat['metaDescription'] ?? '') ?></textarea></div>
                <div class="field"><label>Intro Description</label><textarea name="cat[introDesc]"><?= $h($cat['introDesc'] ?? '') ?></textarea></div>
                <input type="hidden" name="cat[introKicker]" value="<?= $h($cat['introKicker'] ?? '') ?>">
                <input type="hidden" name="cat[ctaTitle]" value="<?= $h($cat['ctaTitle'] ?? '') ?>">
                <input type="hidden" name="cat[ctaDesc]" value="<?= $h($cat['ctaDesc'] ?? '') ?>">
                <input type="hidden" name="cat[whatsappText]" value="<?= $h($cat['whatsappText'] ?? '') ?>">
                <?php foreach (($cat['sliderItems'] ?? []) as $sIdx => $sl): ?>
                  <input type="hidden" name="cat[sliderItems][<?= $sIdx ?>][title]" value="<?= $h($sl['title'] ?? '') ?>">
                  <input type="hidden" name="cat[sliderItems][<?= $sIdx ?>][image]" value="<?= $h($sl['image'] ?? '') ?>">
                <?php endforeach; ?>
                <?php foreach (($cat['specs'] ?? []) as $spIdx => $sp): ?>
                  <input type="hidden" name="cat[specs][<?= $spIdx ?>][product]" value="<?= $h($sp['product'] ?? '') ?>">
                  <input type="hidden" name="cat[specs][<?= $spIdx ?>][moq]" value="<?= $h($sp['moq'] ?? '') ?>">
                  <input type="hidden" name="cat[specs][<?= $spIdx ?>][leadTime]" value="<?= $h($sp['leadTime'] ?? '') ?>">
                  <input type="hidden" name="cat[specs][<?= $spIdx ?>][customization]" value="<?= $h($sp['customization'] ?? '') ?>">
                <?php endforeach; ?>
                <?php foreach (($cat['faqs'] ?? []) as $fqIdx => $fq): ?>
                  <input type="hidden" name="cat[faqs][<?= $fqIdx ?>][question]" value="<?= $h($fq['question'] ?? '') ?>">
                  <input type="hidden" name="cat[faqs][<?= $fqIdx ?>][answer]" value="<?= $h($fq['answer'] ?? '') ?>">
                <?php endforeach; ?>
              </div>
            </details>

            <div style="margin-top:18px;display:flex;justify-content:flex-end;">
              <button type="submit" class="btn btn-primary">Save Category &amp; All Items</button>
            </div>
          </form>
        <?php endif; ?>

        <div class="card">
          <div class="card-head"><h2>+ Add a Brand New Category</h2></div>
          <form method="POST" action="/admin/add-category" style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;">
            <input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
            <div class="field" style="margin:0;flex:1;min-width:220px;"><label>New Category Name</label><input type="text" name="new_title" required placeholder="e.g. Hoodies &amp; Fleece"></div>
            <button type="submit" class="btn btn-primary">Create Category</button>
          </form>
        </div>
      </section>

      <!-- TAB: COLORS -->
      <section class="tab-pane <?= $activeTab === 'theme' ? 'is-active' : '' ?>" id="tab-theme">
        <form class="card" method="POST" action="/admin/save-theme">
          <input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
          <div class="card-head">
            <h2>Website Colors</h2>
            <button type="submit" class="btn btn-primary">Save Colors</button>
          </div>
          <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px;">
            <button type="button" class="btn btn-outline btn-sm" onclick="applyPreset('#d91a22','#b11219','#fdf1f2','#ffffff','#f7f8fa','#11151d')">Hassh Red (Default)</button>
            <button type="button" class="btn btn-outline btn-sm" onclick="applyPreset('#1d4ed8','#1e40af','#eff6ff','#ffffff','#f8fafc','#0f172a')">Athletic Blue</button>
            <button type="button" class="btn btn-outline btn-sm" onclick="applyPreset('#0f766e','#115e59','#f0fdfa','#ffffff','#f8fafc','#0f172a')">Studio Green</button>
            <button type="button" class="btn btn-outline btn-sm" onclick="applyPreset('#ea580c','#c2410c','#fff7ed','#ffffff','#f8fafc','#18181b')">Amber Orange</button>
          </div>
          <div class="grid-3">
            <?php
            $colorLabels = [
              'red_primary' => 'Main Brand Color (Buttons & Accents)',
              'red_dark' => 'Button Hover Color',
              'red_tint' => 'Light Highlight Background',
              'bg_page' => 'Page Background',
              'bg_alt' => 'Section Gray Background',
              'bg_dark' => 'Dark Footer & Stats Background',
              'text_primary' => 'Heading Text Color',
              'text_secondary' => 'Paragraph Text Color',
              'text_muted' => 'Small Label Color',
            ];
            foreach ($colorLabels as $cKey => $cLabel):
              $cVal = $theme[$cKey] ?? '#000000';
            ?>
              <div class="field">
                <label><?= $h($cLabel) ?></label>
                <div class="color-row">
                  <input type="color" value="<?= $h($cVal) ?>" oninput="this.nextElementSibling.value=this.value">
                  <input type="text" name="theme[<?= $h($cKey) ?>]" value="<?= $h($cVal) ?>" pattern="^#[0-9a-fA-F]{6}$" oninput="if(/^#[0-9a-fA-F]{6}$/.test(this.value))this.previousElementSibling.value=this.value">
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </form>
      </section>

      <!-- TAB: HOMEPAGE & VIDEOS -->
      <section class="tab-pane <?= $activeTab === 'home' ? 'is-active' : '' ?>" id="tab-home">
        <form class="card" method="POST" action="/admin/save-home">
          <input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
          <div class="card-head">
            <h2>Homepage Banners, About &amp; Videos</h2>
            <button type="submit" class="btn btn-primary">Save Homepage</button>
          </div>

          <h3 style="margin:0 0 10px;">Top Banner Slides</h3>
          <?php foreach (($home['hero_slides'] ?? []) as $si => $slide):
            $bgImg = (string) ($slide['bg_image'] ?? 'images/stitching2.jpg');
          ?>
            <div class="item-row">
              <div class="item-row-photo">
                <img src="<?= $h($imgUrl($bgImg)) ?>" id="prev-slide-<?= $si ?>" alt="">
                <input type="hidden" name="home[hero_slides][<?= $si ?>][bg_image]" id="inp-slide-<?= $si ?>" value="<?= $h($bgImg) ?>">
                <button type="button" class="btn btn-outline btn-sm" onclick="openImagePicker('inp-slide-<?= $si ?>','prev-slide-<?= $si ?>')">Change Banner Photo</button>
              </div>
              <div class="item-row-fields">
                <strong>Banner Slide #<?= $si + 1 ?></strong>
                <div class="grid-2">
                  <div class="field" style="margin:0;"><label>Small Top Label</label><input type="text" name="home[hero_slides][<?= $si ?>][eyebrow]" value="<?= $h($slide['eyebrow'] ?? '') ?>"></div>
                  <div class="field" style="margin:0;"><label>Main Heading</label><input type="text" name="home[hero_slides][<?= $si ?>][title]" value="<?= $h($slide['title'] ?? '') ?>"></div>
                </div>
                <div class="field" style="margin:0;"><label>Short Description</label><textarea name="home[hero_slides][<?= $si ?>][description]"><?= $h($slide['description'] ?? '') ?></textarea></div>
                <div class="grid-2">
                  <div class="field" style="margin:0;"><label>Button Text</label><input type="text" name="home[hero_slides][<?= $si ?>][cta_text]" value="<?= $h($slide['cta_text'] ?? '') ?>"></div>
                  <div class="field" style="margin:0;"><label>Button Link</label><input type="text" name="home[hero_slides][<?= $si ?>][cta_href]" value="<?= $h($slide['cta_href'] ?? '') ?>"></div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>

          <h3 style="margin:20px 0 10px;">Client Review Videos (Paste YouTube or Shorts Link)</h3>
          <div class="grid-3">
            <?php foreach (($home['reviews'] ?? []) as $ri => $rev): ?>
              <div class="card" style="margin:0;background:#f8fafc;">
                <div class="field"><label>Video #<?= $ri + 1 ?> YouTube URL / ID</label><input type="text" name="home[reviews][<?= $ri ?>][youtube_id]" value="<?= $h($rev['youtube_id'] ?? '') ?>"></div>
                <div class="field"><label>Title</label><input type="text" name="home[reviews][<?= $ri ?>][title]" value="<?= $h($rev['title'] ?? '') ?>"></div>
                <div class="field" style="margin:0;"><label>Subtitle</label><input type="text" name="home[reviews][<?= $ri ?>][subtitle]" value="<?= $h($rev['subtitle'] ?? '') ?>"></div>
                <input type="hidden" name="home[reviews][<?= $ri ?>][badge]" value="<?= $h($rev['badge'] ?? '') ?>">
                <input type="hidden" name="home[reviews][<?= $ri ?>][tag]" value="<?= $h($rev['tag'] ?? '') ?>">
              </div>
            <?php endforeach; ?>
          </div>

          <details class="advanced-box">
            <summary>Edit About Section, Stats &amp; Homepage SEO</summary>
            <div style="margin-top:14px;">
              <div class="grid-2">
                <div class="field"><label>SEO Title</label><input type="text" name="home[meta_title]" value="<?= $h($home['meta_title'] ?? '') ?>"></div>
                <div class="field"><label>SEO Description</label><input type="text" name="home[meta_description]" value="<?= $h($home['meta_description'] ?? '') ?>"></div>
                <div class="field"><label>About Heading</label><input type="text" name="home[about_title]" value="<?= $h($home['about_title'] ?? '') ?>"></div>
                <div class="field">
                  <label>About Photo</label>
                  <div class="img-picker-box">
                    <img src="<?= $h($imgUrl((string) ($home['about_image'] ?? 'images/order_trigger.jpg'))) ?>" class="img-picker-thumb" id="prev-about-img" alt="">
                    <input type="hidden" name="home[about_image]" id="inp-about-img" value="<?= $h($home['about_image'] ?? '') ?>">
                    <button type="button" class="btn btn-outline btn-sm" onclick="openImagePicker('inp-about-img','prev-about-img')">Change Photo</button>
                  </div>
                </div>
              </div>
              <input type="hidden" name="home[about_kicker]" value="<?= $h($home['about_kicker'] ?? '') ?>">
              <input type="hidden" name="home[brands_supplied]" value="<?= $h($home['brands_supplied'] ?? '1000+') ?>">
              <input type="hidden" name="home[export_markets]" value="<?= $h($home['export_markets'] ?? '50+') ?>">
              <div class="field"><label>About Paragraph 1</label><textarea name="home[about_p1]"><?= $h($home['about_p1'] ?? '') ?></textarea></div>
              <div class="field"><label>About Paragraph 2</label><textarea name="home[about_p2]"><?= $h($home['about_p2'] ?? '') ?></textarea></div>
              <?php foreach (($home['stats_band'] ?? []) as $stIdx => $st): ?>
                <input type="hidden" name="home[stats_band][<?= $stIdx ?>][value]" value="<?= $h($st['value'] ?? '') ?>">
                <input type="hidden" name="home[stats_band][<?= $stIdx ?>][label]" value="<?= $h($st['label'] ?? '') ?>">
              <?php endforeach; ?>
              <?php foreach (($home['faqs'] ?? []) as $fi => $fq): ?>
                <input type="hidden" name="home[faqs][<?= $fi ?>][question]" value="<?= $h($fq['question'] ?? '') ?>">
                <input type="hidden" name="home[faqs][<?= $fi ?>][answer]" value="<?= $h($fq['answer'] ?? '') ?>">
              <?php endforeach; ?>
            </div>
          </details>
        </form>
      </section>

      <!-- TAB: CONTACT & SOCIALS -->
      <section class="tab-pane <?= $activeTab === 'brand' ? 'is-active' : '' ?>" id="tab-brand">
        <form class="card" method="POST" action="/admin/save-brand">
          <input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
          <div class="card-head">
            <h2>Contact Details &amp; Social Links</h2>
            <button type="submit" class="btn btn-primary">Save Contact Info</button>
          </div>
          <div class="grid-3">
            <div class="field"><label>Company Name</label><input type="text" name="brand[name]" value="<?= $h($brand['name'] ?? '') ?>"></div>
            <div class="field"><label>Small Tagline</label><input type="text" name="brand[tagline]" value="<?= $h($brand['tagline'] ?? '') ?>"></div>
            <div class="field"><label>Topbar Message</label><input type="text" name="brand[topbar_note]" value="<?= $h($brand['topbar_note'] ?? '') ?>"></div>
          </div>
          <div class="grid-2">
            <div class="field"><label>Factory Address</label><input type="text" name="brand[address]" value="<?= $h($brand['address'] ?? '') ?>"></div>
            <div class="field"><label>Email</label><input type="email" name="brand[email]" value="<?= $h($brand['email'] ?? '') ?>"></div>
            <div class="field"><label>Phone Number</label><input type="text" name="brand[phone]" value="<?= $h($brand['phone'] ?? '') ?>"></div>
            <div class="field"><label>WhatsApp Number (digits only, e.g. 923480074374)</label><input type="text" name="brand[whatsapp_number]" value="<?= $h($brand['whatsapp_number'] ?? '') ?>"></div>
          </div>
          <div class="field"><label>Footer About Text</label><textarea name="brand[footer_desc]"><?= $h($brand['footer_desc'] ?? '') ?></textarea></div>
          <div class="grid-2">
            <div class="field"><label>Facebook URL</label><input type="text" name="brand[facebook_url]" value="<?= $h($brand['facebook_url'] ?? '') ?>"></div>
            <div class="field"><label>Instagram URL</label><input type="text" name="brand[instagram_url]" value="<?= $h($brand['instagram_url'] ?? '') ?>"></div>
            <div class="field"><label>TikTok URL</label><input type="text" name="brand[tiktok_url]" value="<?= $h($brand['tiktok_url'] ?? '') ?>"></div>
            <div class="field"><label>LinkedIn URL</label><input type="text" name="brand[linkedin_url]" value="<?= $h($brand['linkedin_url'] ?? '') ?>"></div>
          </div>
        </form>
      </section>

      <!-- TAB: PHOTO GALLERY -->
      <section class="tab-pane <?= $activeTab === 'media' ? 'is-active' : '' ?>" id="tab-media">
        <div class="card">
          <div class="card-head"><h2>All Website Photos (<?= count($images) ?>)</h2></div>
          <p style="color:var(--muted);margin-top:0;">Tip: To change any photo on the website, go to <strong>Categories &amp; Items</strong> or <strong>Homepage &amp; Videos</strong> and click the <strong>Change Photo</strong> button next to the photo—you can pick from this gallery or upload straight from your device!</p>
          <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:12px;">
            <?php foreach ($images as $img): ?>
              <div style="border:1px solid var(--border);border-radius:8px;padding:8px;text-align:center;background:#fff;">
                <img src="/<?= $h($img) ?>" alt="" loading="lazy" style="width:100%;height:96px;object-fit:cover;border-radius:6px;">
                <code style="display:block;font-size:.68rem;margin-top:6px;word-break:break-all;"><?= $h(basename($img)) ?></code>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- TAB: CUSTOMER QUOTES -->
      <section class="tab-pane <?= $activeTab === 'rfqs' ? 'is-active' : '' ?>" id="tab-rfqs">
        <div class="card">
          <div class="card-head"><h2>Customer Quotations (Auto-Saved from Quote Form)</h2></div>
          <?php if ($rfqs === []): ?>
            <p style="color:var(--muted);">No quote requests saved yet.</p>
          <?php else: ?>
            <div style="overflow-x:auto;">
              <table>
                <thead><tr><th>Date</th><th>Name</th><th>Email / Phone</th><th>Category</th><th>Qty</th><th>Details</th></tr></thead>
                <tbody>
                  <?php foreach ($rfqs as $r): ?>
                    <tr>
                      <td><?= $h(substr((string) ($r['created_at'] ?? ''), 0, 16)) ?></td>
                      <td><strong><?= $h($r['name'] ?? '') ?></strong></td>
                      <td><?= $h($r['email'] ?? '') ?><br><small><?= $h($r['phone'] ?? '') ?></small></td>
                      <td><?= $h($r['category'] ?? '') ?></td>
                      <td><?= $h($r['quantity'] ?? '') ?></td>
                      <td><?= nl2br($h($r['details'] ?? '')) ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </section>
    </main>
  </div>

  <!-- VISUAL IMAGE PICKER & DEVICE UPLOAD MODAL -->
  <div class="modal-backdrop" id="img-modal" aria-hidden="true">
    <div class="modal-panel">
      <div class="modal-head">
        <h3>Choose or Upload a Photo</h3>
        <button type="button" class="btn btn-outline btn-sm" onclick="closeImagePicker()">Close</button>
      </div>
      <div class="modal-upload-bar">
        <div>
          <strong style="font-size:.88rem;">Upload from your computer / phone:</strong>
          <div style="font-size:.76rem;color:var(--muted);">Auto-optimized so it works everywhere (including Vercel).</div>
        </div>
        <label class="btn btn-primary btn-sm" style="cursor:pointer;">
          Upload Photo
          <input type="file" id="modal-file-input" accept="image/*" style="display:none;">
        </label>
      </div>
      <div class="modal-body">
        <?php foreach ($images as $img): ?>
          <button type="button" class="gallery-opt" onclick="selectGalleryImage('<?= $h($img) ?>')">
            <img src="/<?= $h($img) ?>" alt="" loading="lazy">
            <span><?= $h(basename($img)) ?></span>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <script>
    let targetInputId = null;
    let targetPreviewId = null;

    document.querySelectorAll('.nav-btn[data-tab]').forEach(btn => {
      btn.addEventListener('click', () => {
        const tab = btn.dataset.tab;
        document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('is-active'));
        document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('is-active'));
        btn.classList.add('is-active');
        document.getElementById('tab-' + tab)?.classList.add('is-active');
        const url = new URL(window.location);
        url.searchParams.set('tab', tab);
        history.replaceState({}, '', url);
      });
    });

    function openImagePicker(inputId, previewId) {
      targetInputId = inputId;
      targetPreviewId = previewId;
      document.getElementById('img-modal').classList.add('is-open');
    }

    function closeImagePicker() {
      document.getElementById('img-modal').classList.remove('is-open');
    }

    function selectGalleryImage(path) {
      if (targetInputId) document.getElementById(targetInputId).value = path;
      if (targetPreviewId) document.getElementById(targetPreviewId).src = '/' + path.replace(/^\/+/, '');
      closeImagePicker();
    }

    document.getElementById('modal-file-input').addEventListener('change', function () {
      const file = this.files && this.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = function (ev) {
        const img = new Image();
        img.onload = function () {
          const maxDim = 1200;
          let w = img.width, h = img.height;
          if (w > maxDim || h > maxDim) {
            if (w >= h) { h = Math.round(h * maxDim / w); w = maxDim; }
            else { w = Math.round(w * maxDim / h); h = maxDim; }
          }
          const canvas = document.createElement('canvas');
          canvas.width = w;
          canvas.height = h;
          canvas.getContext('2d').drawImage(img, 0, 0, w, h);
          let dataUrl = canvas.toDataURL('image/webp', 0.84);
          if (!dataUrl.startsWith('data:image/webp')) {
            dataUrl = canvas.toDataURL('image/jpeg', 0.84);
          }
          if (targetInputId) document.getElementById(targetInputId).value = dataUrl;
          if (targetPreviewId) document.getElementById(targetPreviewId).src = dataUrl;
          closeImagePicker();
        };
        img.src = ev.target.result;
      };
      reader.readAsDataURL(file);
      this.value = '';
    });

    function applyPreset(p, d, t, bg, alt, dark) {
      const map = { red_primary: p, red_dark: d, red_tint: t, bg_page: bg, bg_alt: alt, bg_dark: dark };
      Object.entries(map).forEach(([k, v]) => {
        const txt = document.querySelector(`input[name="theme[${k}]"]`);
        if (txt) { txt.value = v; if (txt.previousElementSibling) txt.previousElementSibling.value = v; }
      });
    }

    let subIdx = <?= count($categories[$activeCat]['subcategories'] ?? []) ?>;
    function addSubcat() {
      const i = subIdx++;
      document.getElementById('subcats-list').insertAdjacentHTML('beforeend', `
        <div class="item-row">
          <div class="item-row-photo">
            <img src="/images/cat_streetwear.png" id="prev-sub-${i}" alt="">
            <input type="hidden" name="cat[subcategories][${i}][image]" id="inp-sub-${i}" value="images/cat_streetwear.png">
            <button type="button" class="btn btn-outline btn-sm" onclick="openImagePicker('inp-sub-${i}','prev-sub-${i}')">Change Photo</button>
          </div>
          <div class="item-row-fields">
            <div style="display:flex;justify-content:space-between;align-items:center;">
              <strong style="font-size:.86rem;color:#334155;">New Item</strong>
              <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.item-row').remove()">Remove</button>
            </div>
            <div class="field" style="margin:0;"><label>Item Name</label><input type="text" name="cat[subcategories][${i}][title]" required placeholder="e.g. Oversized Fleece Hoodie"></div>
            <div class="field" style="margin:0;"><label>Description</label><input type="text" name="cat[subcategories][${i}][desc]" placeholder="Short description"></div>
            <input type="hidden" name="cat[subcategories][${i}][alt]" value="">
          </div>
        </div>`);
    }
  </script>
<?php endif; ?>
</body>
</html>
