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
$theme = $site['theme'] ?? [];
$brand = $site['brand'] ?? [];
$home = $site['home'] ?? [];
$categories = $site['categories'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>Admin Panel | Hassh Wears CMS</title>
  <link rel="icon" type="image/svg+xml" href="/images/logo.svg">
  <style>
    :root {
      --red: <?= $h($theme['red_primary'] ?? '#d91a22') ?>;
      --red-dark: <?= $h($theme['red_dark'] ?? '#b11219') ?>;
      --bg: #f3f5f8;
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
    .login-card { width: 100%; max-width: 400px; background: #fff; border-radius: 14px; padding: 32px; box-shadow: 0 24px 60px rgba(0,0,0,.35); }
    .login-card h1 { margin: 12px 0 6px; font-size: 1.4rem; }
    .login-card p { margin: 0 0 20px; color: var(--muted); font-size: .9rem; }
    .admin-shell { display: grid; grid-template-columns: 250px 1fr; min-height: 100vh; }
    .sidebar { background: var(--dark); color: #e2e8f0; padding: 22px 16px; display: flex; flex-direction: column; gap: 6px; }
    .sidebar-brand { display: flex; align-items: center; gap: 10px; padding: 6px 10px 18px; border-bottom: 1px solid rgba(255,255,255,.1); margin-bottom: 10px; }
    .sidebar-brand img { width: 30px; height: 30px; }
    .sidebar-brand strong { font-size: .95rem; letter-spacing: .04em; display: block; }
    .sidebar-brand small { color: #94a3b8; font-size: .72rem; }
    .nav-btn { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; font-size: .9rem; font-weight: 600; color: #cbd5e1; transition: .15s; border: 0; background: transparent; cursor: pointer; text-align: left; width: 100%; }
    .nav-btn:hover { background: rgba(255,255,255,.08); color: #fff; }
    .nav-btn.is-active { background: var(--red); color: #fff; }
    .sidebar-footer { margin-top: auto; padding-top: 16px; border-top: 1px solid rgba(255,255,255,.1); display: flex; flex-direction: column; gap: 8px; }
    .main { padding: 24px 30px 60px; max-width: 1240px; }
    .topbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 20px; }
    .topbar h1 { margin: 0; font-size: 1.5rem; }
    .topbar-actions { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
    .card { background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 22px; margin-bottom: 20px; }
    .card h2 { margin: 0 0 14px; font-size: 1.1rem; display: flex; align-items: center; justify-content: space-between; }
    .grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
    .field { display: flex; flex-direction: column; gap: 5px; margin-bottom: 12px; }
    .field label { font-size: .78rem; font-weight: 700; color: #334155; text-transform: uppercase; letter-spacing: .04em; }
    .field input[type="text"], .field input[type="password"], .field input[type="email"], .field select, .field textarea {
      width: 100%; padding: 9px 11px; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit; font-size: .9rem; background: #fff;
    }
    .field textarea { min-height: 76px; resize: vertical; }
    .color-row { display: flex; align-items: center; gap: 8px; }
    .color-row input[type="color"] { width: 44px; height: 38px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 2px; cursor: pointer; background: #fff; }
    .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 9px 16px; border-radius: 8px; font-weight: 700; font-size: .86rem; cursor: pointer; border: 1px solid transparent; transition: .15s; }
    .btn-primary { background: var(--red); color: #fff; }
    .btn-primary:hover { background: var(--red-dark); }
    .btn-outline { background: #fff; border-color: #cbd5e1; color: var(--text); }
    .btn-outline:hover { border-color: var(--text); }
    .btn-danger { background: #fee2e2; color: #b91c1c; border-color: #fecaca; }
    .btn-sm { padding: 6px 10px; font-size: .78rem; }
    .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: .9rem; font-weight: 600; }
    .alert-ok { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
    .alert-err { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    .alert-warn { background: #fef9c3; color: #854d0e; border: 1px solid #fde047; }
    .repeater-item { border: 1px solid var(--border); border-radius: 10px; padding: 14px; margin-bottom: 12px; background: #f8fafc; position: relative; }
    .repeater-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; font-weight: 700; font-size: .85rem; }
    .cat-pills { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px; }
    .cat-pill { padding: 8px 14px; border-radius: 999px; background: #fff; border: 1px solid #cbd5e1; font-size: .84rem; font-weight: 700; }
    .cat-pill.is-active { background: var(--red); color: #fff; border-color: var(--red); }
    .img-preview { width: 72px; height: 54px; object-fit: cover; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; }
    .media-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px; }
    .media-tile { border: 1px solid var(--border); border-radius: 8px; padding: 8px; background: #fff; text-align: center; }
    .media-tile img { width: 100%; height: 100px; object-fit: cover; border-radius: 6px; }
    .media-tile code { display: block; font-size: .7rem; margin-top: 6px; word-break: break-all; color: #334155; }
    table { width: 100%; border-collapse: collapse; font-size: .86rem; }
    th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid var(--border); vertical-align: top; }
    th { background: #f8fafc; font-size: .75rem; text-transform: uppercase; color: var(--muted); }
    .tab-pane { display: none; }
    .tab-pane.is-active { display: block; }
    @media (max-width: 900px) {
      .admin-shell { grid-template-columns: 1fr; }
      .grid-2, .grid-3 { grid-template-columns: 1fr; }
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
      <p>Sign in to manage theme colors, categories, subcategories, items, videos, and quotes.</p>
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
          <small>Site Control Panel</small>
        </div>
      </div>
      <button type="button" class="nav-btn <?= $activeTab === 'theme' ? 'is-active' : '' ?>" data-tab="theme">Colors &amp; Theme</button>
      <button type="button" class="nav-btn <?= $activeTab === 'brand' ? 'is-active' : '' ?>" data-tab="brand">Brand &amp; Contacts</button>
      <button type="button" class="nav-btn <?= $activeTab === 'home' ? 'is-active' : '' ?>" data-tab="home">Homepage &amp; Videos</button>
      <button type="button" class="nav-btn <?= $activeTab === 'categories' ? 'is-active' : '' ?>" data-tab="categories">Categories &amp; Items</button>
      <button type="button" class="nav-btn <?= $activeTab === 'media' ? 'is-active' : '' ?>" data-tab="media">Media &amp; Images</button>
      <button type="button" class="nav-btn <?= $activeTab === 'rfqs' ? 'is-active' : '' ?>" data-tab="rfqs">RFQ Leads (<?= count($rfqs) ?>)</button>

      <div class="sidebar-footer">
        <a href="/" target="_blank" class="btn btn-outline btn-sm" style="width:100%;">View Live Site &nearr;</a>
        <a href="/admin/export" class="btn btn-outline btn-sm" style="width:100%;">Export site.json</a>
        <form method="POST" action="/admin/logout" style="margin:0;">
          <input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
          <button type="submit" class="btn btn-danger btn-sm" style="width:100%;">Sign Out</button>
        </form>
      </div>
    </aside>

    <main class="main">
      <div class="topbar">
        <h1>Website Control Panel</h1>
        <div class="topbar-actions">
          <form method="POST" action="/admin/import" enctype="multipart/form-data" style="display:flex;gap:6px;align-items:center;">
            <input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
            <input type="file" name="json_file" accept=".json" style="font-size:.78rem;max-width:170px;">
            <button type="submit" class="btn btn-outline btn-sm">Import JSON</button>
          </form>
          <form method="POST" action="/admin/reset" onsubmit="return confirm('Reset all live settings back to data/site.json defaults?');">
            <input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
            <button type="submit" class="btn btn-danger btn-sm">Reset Defaults</button>
          </form>
        </div>
      </div>

      <?php if ($flashSuccess !== ''): ?>
        <div class="alert alert-ok"><?= $h($flashSuccess) ?></div>
      <?php endif; ?>
      <?php if ($flashError !== ''): ?>
        <div class="alert alert-err"><?= $h($flashError) ?></div>
      <?php endif; ?>
      <?php if ($isReadOnlyHost): ?>
        <div class="alert alert-warn">
          Serverless Notice: You are on a read-only host (e.g., Vercel). Live saves apply in this container's temp storage—click <strong>Export site.json</strong> to download and commit to <code>data/site.json</code> for permanent global deployment.
        </div>
      <?php endif; ?>

      <!-- TAB 1: THEME & COLORS -->
      <section class="tab-pane <?= $activeTab === 'theme' ? 'is-active' : '' ?>" id="tab-theme">
        <form class="card" method="POST" action="/admin/save-theme">
          <input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
          <h2>
            <span>Website Colors &amp; Theme Variables</span>
            <button type="submit" class="btn btn-primary">Save Colors</button>
          </h2>
          <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px;">
            <button type="button" class="btn btn-outline btn-sm" onclick="applyPreset('#d91a22','#b11219','#fdf1f2','#ffffff','#f7f8fa','#11151d')">Preset: Hassh Crimson (Default)</button>
            <button type="button" class="btn btn-outline btn-sm" onclick="applyPreset('#1d4ed8','#1e40af','#eff6ff','#ffffff','#f8fafc','#0f172a')">Preset: Cobalt Athletic</button>
            <button type="button" class="btn btn-outline btn-sm" onclick="applyPreset('#0f766e','#115e59','#f0fdfa','#ffffff','#f8fafc','#0f172a')">Preset: Emerald Studio</button>
            <button type="button" class="btn btn-outline btn-sm" onclick="applyPreset('#ea580c','#c2410c','#fff7ed','#ffffff','#f8fafc','#18181b')">Preset: Safety Amber</button>
          </div>
          <div class="grid-3">
            <?php
            $colorLabels = [
              'red_primary' => 'Primary Accent Color',
              'red_dark' => 'Accent Hover / Dark',
              'red_tint' => 'Accent Soft Tint',
              'bg_page' => 'Page Background',
              'bg_alt' => 'Alternate Section BG',
              'bg_dark' => 'Dark Footer / Stats BG',
              'text_primary' => 'Primary Text Color',
              'text_secondary' => 'Body Text Color',
              'text_muted' => 'Muted Text Color',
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

      <!-- TAB 2: BRAND & CONTACTS -->
      <section class="tab-pane <?= $activeTab === 'brand' ? 'is-active' : '' ?>" id="tab-brand">
        <form class="card" method="POST" action="/admin/save-brand">
          <input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
          <h2>
            <span>Brand, Factory Contacts &amp; Social URLs</span>
            <button type="submit" class="btn btn-primary">Save Brand Info</button>
          </h2>
          <div class="grid-3">
            <div class="field"><label>Brand Name</label><input type="text" name="brand[name]" value="<?= $h($brand['name'] ?? '') ?>"></div>
            <div class="field"><label>Logo Tagline</label><input type="text" name="brand[tagline]" value="<?= $h($brand['tagline'] ?? '') ?>"></div>
            <div class="field"><label>Topbar Note</label><input type="text" name="brand[topbar_note]" value="<?= $h($brand['topbar_note'] ?? '') ?>"></div>
          </div>
          <div class="grid-2">
            <div class="field"><label>Factory Address</label><input type="text" name="brand[address]" value="<?= $h($brand['address'] ?? '') ?>"></div>
            <div class="field"><label>Email</label><input type="email" name="brand[email]" value="<?= $h($brand['email'] ?? '') ?>"></div>
            <div class="field"><label>Display Phone</label><input type="text" name="brand[phone]" value="<?= $h($brand['phone'] ?? '') ?>"></div>
            <div class="field"><label>WhatsApp Digits (no +)</label><input type="text" name="brand[whatsapp_number]" value="<?= $h($brand['whatsapp_number'] ?? '') ?>"></div>
          </div>
          <div class="field"><label>Footer Description</label><textarea name="brand[footer_desc]"><?= $h($brand['footer_desc'] ?? '') ?></textarea></div>
          <div class="grid-2">
            <div class="field"><label>Facebook URL</label><input type="text" name="brand[facebook_url]" value="<?= $h($brand['facebook_url'] ?? '') ?>"></div>
            <div class="field"><label>Instagram URL</label><input type="text" name="brand[instagram_url]" value="<?= $h($brand['instagram_url'] ?? '') ?>"></div>
            <div class="field"><label>TikTok URL</label><input type="text" name="brand[tiktok_url]" value="<?= $h($brand['tiktok_url'] ?? '') ?>"></div>
            <div class="field"><label>LinkedIn URL</label><input type="text" name="brand[linkedin_url]" value="<?= $h($brand['linkedin_url'] ?? '') ?>"></div>
          </div>
        </form>
      </section>

      <!-- TAB 3: HOMEPAGE & VIDEOS -->
      <section class="tab-pane <?= $activeTab === 'home' ? 'is-active' : '' ?>" id="tab-home">
        <form class="card" method="POST" action="/admin/save-home">
          <input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
          <h2>
            <span>Homepage SEO, Hero Slides, Videos &amp; FAQs</span>
            <button type="submit" class="btn btn-primary">Save Homepage</button>
          </h2>

          <div class="grid-2">
            <div class="field"><label>Homepage Meta Title</label><input type="text" name="home[meta_title]" value="<?= $h($home['meta_title'] ?? '') ?>"></div>
            <div class="field"><label>Homepage Meta Description</label><input type="text" name="home[meta_description]" value="<?= $h($home['meta_description'] ?? '') ?>"></div>
          </div>

          <h3 style="margin:18px 0 10px;">Hero Slides</h3>
          <?php foreach (($home['hero_slides'] ?? []) as $si => $slide): ?>
            <div class="repeater-item">
              <div class="repeater-head"><span>Slide <?= $si + 1 ?></span></div>
              <div class="grid-2">
                <div class="field"><label>Eyebrow</label><input type="text" name="home[hero_slides][<?= $si ?>][eyebrow]" value="<?= $h($slide['eyebrow'] ?? '') ?>"></div>
                <div class="field"><label>Title</label><input type="text" name="home[hero_slides][<?= $si ?>][title]" value="<?= $h($slide['title'] ?? '') ?>"></div>
                <div class="field"><label>Background Image</label><input type="text" name="home[hero_slides][<?= $si ?>][bg_image]" value="<?= $h($slide['bg_image'] ?? '') ?>"></div>
                <div class="grid-2">
                  <div class="field"><label>CTA Text</label><input type="text" name="home[hero_slides][<?= $si ?>][cta_text]" value="<?= $h($slide['cta_text'] ?? '') ?>"></div>
                  <div class="field"><label>CTA Link</label><input type="text" name="home[hero_slides][<?= $si ?>][cta_href]" value="<?= $h($slide['cta_href'] ?? '') ?>"></div>
                </div>
              </div>
              <div class="field"><label>Description</label><textarea name="home[hero_slides][<?= $si ?>][description]"><?= $h($slide['description'] ?? '') ?></textarea></div>
            </div>
          <?php endforeach; ?>

          <h3 style="margin:18px 0 10px;">About Section &amp; Stats</h3>
          <div class="grid-2">
            <div class="field"><label>About Kicker</label><input type="text" name="home[about_kicker]" value="<?= $h($home['about_kicker'] ?? '') ?>"></div>
            <div class="field"><label>About Heading</label><input type="text" name="home[about_title]" value="<?= $h($home['about_title'] ?? '') ?>"></div>
            <div class="field"><label>About Image</label><input type="text" name="home[about_image]" value="<?= $h($home['about_image'] ?? '') ?>"></div>
            <div class="grid-2">
              <div class="field"><label>Stat 1 (Brands)</label><input type="text" name="home[brands_supplied]" value="<?= $h($home['brands_supplied'] ?? '1000+') ?>"></div>
              <div class="field"><label>Stat 2 (Markets)</label><input type="text" name="home[export_markets]" value="<?= $h($home['export_markets'] ?? '50+') ?>"></div>
            </div>
          </div>
          <div class="field"><label>About Paragraph 1</label><textarea name="home[about_p1]"><?= $h($home['about_p1'] ?? '') ?></textarea></div>
          <div class="field"><label>About Paragraph 2</label><textarea name="home[about_p2]"><?= $h($home['about_p2'] ?? '') ?></textarea></div>

          <h3 style="margin:18px 0 10px;">Client Video Reviews (Paste Any YouTube / Shorts URL or Video ID)</h3>
          <div class="grid-3">
            <?php foreach (($home['reviews'] ?? []) as $ri => $rev): ?>
              <div class="repeater-item">
                <div class="repeater-head"><span>Video <?= $ri + 1 ?></span></div>
                <div class="field"><label>YouTube URL or ID</label><input type="text" name="home[reviews][<?= $ri ?>][youtube_id]" value="<?= $h($rev['youtube_id'] ?? '') ?>"></div>
                <div class="field"><label>Badge</label><input type="text" name="home[reviews][<?= $ri ?>][badge]" value="<?= $h($rev['badge'] ?? '') ?>"></div>
                <div class="field"><label>Tag</label><input type="text" name="home[reviews][<?= $ri ?>][tag]" value="<?= $h($rev['tag'] ?? '') ?>"></div>
                <div class="field"><label>Title</label><input type="text" name="home[reviews][<?= $ri ?>][title]" value="<?= $h($rev['title'] ?? '') ?>"></div>
                <div class="field"><label>Subtitle</label><input type="text" name="home[reviews][<?= $ri ?>][subtitle]" value="<?= $h($rev['subtitle'] ?? '') ?>"></div>
              </div>
            <?php endforeach; ?>
          </div>

          <h3 style="margin:18px 0 10px;">Homepage FAQs</h3>
          <div id="home-faqs-list">
            <?php foreach (($home['faqs'] ?? []) as $fi => $fq): ?>
              <div class="repeater-item">
                <div class="repeater-head">
                  <span>FAQ <?= $fi + 1 ?></span>
                  <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.repeater-item').remove()">Remove</button>
                </div>
                <div class="field"><label>Question</label><input type="text" name="home[faqs][<?= $fi ?>][question]" value="<?= $h($fq['question'] ?? '') ?>"></div>
                <div class="field"><label>Answer</label><textarea name="home[faqs][<?= $fi ?>][answer]"><?= $h($fq['answer'] ?? '') ?></textarea></div>
              </div>
            <?php endforeach; ?>
          </div>
          <button type="button" class="btn btn-outline btn-sm" onclick="addHomeFaq()">+ Add Homepage FAQ</button>
        </form>
      </section>

      <!-- TAB 4: CATEGORIES & EVERY SINGLE ITEM -->
      <section class="tab-pane <?= $activeTab === 'categories' ? 'is-active' : '' ?>" id="tab-categories">
        <div class="card">
          <h2>Add New Category</h2>
          <form method="POST" action="/admin/add-category" style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;">
            <input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
            <div class="field" style="margin:0;flex:1;min-width:200px;"><label>Category Name</label><input type="text" name="new_title" required placeholder="e.g. Hoodies &amp; Fleece"></div>
            <div class="field" style="margin:0;flex:1;min-width:200px;"><label>URL Slug</label><input type="text" name="new_slug" placeholder="e.g. hoodies-fleece"></div>
            <button type="submit" class="btn btn-primary">+ Create Category</button>
          </form>
        </div>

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
            <h2>
              <span>Editing Category: <?= $h($cat['title'] ?? $activeCat) ?></span>
              <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-primary">Save Category &amp; Items</button>
              </div>
            </h2>

            <div class="field" style="flex-direction:row;align-items:center;gap:8px;">
              <input type="checkbox" id="cat-enabled" name="cat[enabled]" value="1" <?= !empty($cat['enabled']) ? 'checked' : '' ?> style="width:auto;">
              <label for="cat-enabled" style="margin:0;">Show Category on Website &amp; Navigation</label>
            </div>

            <div class="grid-3">
              <div class="field"><label>Nav Label</label><input type="text" name="cat[nav_label]" value="<?= $h($cat['nav_label'] ?? '') ?>"></div>
              <div class="field"><label>Homepage Card Title</label><input type="text" name="cat[card_title]" value="<?= $h($cat['card_title'] ?? '') ?>"></div>
              <div class="field"><label>Homepage Card Button</label><input type="text" name="cat[card_cta]" value="<?= $h($cat['card_cta'] ?? '') ?>"></div>
              <div class="field"><label>Category Title</label><input type="text" name="cat[title]" value="<?= $h($cat['title'] ?? '') ?>"></div>
              <div class="field"><label>Category Page H1</label><input type="text" name="cat[h1]" value="<?= $h($cat['h1'] ?? '') ?>"></div>
              <div class="field"><label>Meta Title (SEO)</label><input type="text" name="cat[metaTitle]" value="<?= $h($cat['metaTitle'] ?? '') ?>"></div>
            </div>

            <div class="grid-2">
              <div class="field"><label>Homepage Card Description</label><textarea name="cat[card_desc]"><?= $h($cat['card_desc'] ?? '') ?></textarea></div>
              <div class="field"><label>Meta Description (SEO)</label><textarea name="cat[metaDescription]"><?= $h($cat['metaDescription'] ?? '') ?></textarea></div>
            </div>

            <div class="grid-2">
              <div class="field">
                <label>Homepage Card Image</label>
                <div style="display:flex;gap:8px;align-items:center;">
                  <img src="/<?= $h($cat['card_image'] ?? 'images/cat_streetwear.png') ?>" class="img-preview" alt="">
                  <input type="text" name="cat[card_image]" value="<?= $h($cat['card_image'] ?? '') ?>" list="hw-image-list">
                </div>
              </div>
              <div class="field">
                <label>Category Hero Image</label>
                <div style="display:flex;gap:8px;align-items:center;">
                  <img src="/<?= $h($cat['heroImage'] ?? 'images/cat_streetwear.png') ?>" class="img-preview" alt="">
                  <input type="text" name="cat[heroImage]" value="<?= $h($cat['heroImage'] ?? '') ?>" list="hw-image-list">
                </div>
              </div>
            </div>

            <div class="grid-3">
              <div class="field"><label>Intro Kicker</label><input type="text" name="cat[introKicker]" value="<?= $h($cat['introKicker'] ?? '') ?>"></div>
              <div class="field"><label>Intro Title</label><input type="text" name="cat[introTitle]" value="<?= $h($cat['introTitle'] ?? '') ?>"></div>
              <div class="field"><label>WhatsApp Prefill</label><input type="text" name="cat[whatsappText]" value="<?= $h($cat['whatsappText'] ?? '') ?>"></div>
            </div>
            <div class="field"><label>Intro Description</label><textarea name="cat[introDesc]"><?= $h($cat['introDesc'] ?? '') ?></textarea></div>

            <div class="grid-2">
              <div class="field"><label>Bottom CTA Title</label><input type="text" name="cat[ctaTitle]" value="<?= $h($cat['ctaTitle'] ?? '') ?>"></div>
              <div class="field"><label>Bottom CTA Description</label><input type="text" name="cat[ctaDesc]" value="<?= $h($cat['ctaDesc'] ?? '') ?>"></div>
            </div>

            <h3 style="margin:22px 0 10px;">Subcategories &amp; Product Items</h3>
            <div id="subcats-list">
              <?php foreach (($cat['subcategories'] ?? []) as $idx => $sub): ?>
                <div class="repeater-item">
                  <div class="repeater-head">
                    <span>Item <?= $idx + 1 ?></span>
                    <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.repeater-item').remove()">Remove Item</button>
                  </div>
                  <div class="grid-3">
                    <div class="field"><label>Item Title</label><input type="text" name="cat[subcategories][<?= $idx ?>][title]" value="<?= $h($sub['title'] ?? '') ?>"></div>
                    <div class="field"><label>Image Path</label><input type="text" name="cat[subcategories][<?= $idx ?>][image]" value="<?= $h($sub['image'] ?? '') ?>" list="hw-image-list"></div>
                    <div class="field"><label>Alt Text</label><input type="text" name="cat[subcategories][<?= $idx ?>][alt]" value="<?= $h($sub['alt'] ?? '') ?>"></div>
                  </div>
                  <div class="field"><label>Item Description</label><input type="text" name="cat[subcategories][<?= $idx ?>][desc]" value="<?= $h($sub['desc'] ?? '') ?>"></div>
                </div>
              <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-outline btn-sm" onclick="addSubcat()">+ Add Subcategory / Item</button>

            <h3 style="margin:22px 0 10px;">Showcase Slider Items (Optional)</h3>
            <div id="sliders-list">
              <?php foreach (($cat['sliderItems'] ?? []) as $sIdx => $sl): ?>
                <div class="repeater-item">
                  <div class="repeater-head">
                    <span>Slide <?= $sIdx + 1 ?></span>
                    <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.repeater-item').remove()">Remove</button>
                  </div>
                  <div class="grid-2">
                    <div class="field"><label>Slide Title</label><input type="text" name="cat[sliderItems][<?= $sIdx ?>][title]" value="<?= $h($sl['title'] ?? '') ?>"></div>
                    <div class="field"><label>Slide Image</label><input type="text" name="cat[sliderItems][<?= $sIdx ?>][image]" value="<?= $h($sl['image'] ?? '') ?>" list="hw-image-list"></div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-outline btn-sm" onclick="addSliderItem()">+ Add Slider Item</button>

            <h3 style="margin:22px 0 10px;">MOQ &amp; Production Specs Table</h3>
            <div id="specs-list">
              <?php foreach (($cat['specs'] ?? []) as $spIdx => $sp): ?>
                <div class="repeater-item">
                  <div class="repeater-head">
                    <span>Row <?= $spIdx + 1 ?></span>
                    <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.repeater-item').remove()">Remove</button>
                  </div>
                  <div class="grid-2">
                    <div class="field"><label>Product</label><input type="text" name="cat[specs][<?= $spIdx ?>][product]" value="<?= $h($sp['product'] ?? '') ?>"></div>
                    <div class="field"><label>MOQ</label><input type="text" name="cat[specs][<?= $spIdx ?>][moq]" value="<?= $h($sp['moq'] ?? '') ?>"></div>
                    <div class="field"><label>Lead Time</label><input type="text" name="cat[specs][<?= $spIdx ?>][leadTime]" value="<?= $h($sp['leadTime'] ?? '') ?>"></div>
                    <div class="field"><label>Customization</label><input type="text" name="cat[specs][<?= $spIdx ?>][customization]" value="<?= $h($sp['customization'] ?? '') ?>"></div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-outline btn-sm" onclick="addSpecRow()">+ Add Spec Row</button>

            <h3 style="margin:22px 0 10px;">Category FAQs</h3>
            <div id="cat-faqs-list">
              <?php foreach (($cat['faqs'] ?? []) as $fqIdx => $fq): ?>
                <div class="repeater-item">
                  <div class="repeater-head">
                    <span>FAQ <?= $fqIdx + 1 ?></span>
                    <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.repeater-item').remove()">Remove</button>
                  </div>
                  <div class="field"><label>Question</label><input type="text" name="cat[faqs][<?= $fqIdx ?>][question]" value="<?= $h($fq['question'] ?? '') ?>"></div>
                  <div class="field"><label>Answer</label><textarea name="cat[faqs][<?= $fqIdx ?>][answer]"><?= $h($fq['answer'] ?? '') ?></textarea></div>
                </div>
              <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-outline btn-sm" onclick="addCatFaq()">+ Add Category FAQ</button>

            <div style="margin-top:20px;display:flex;justify-content:space-between;align-items:center;">
              <button type="submit" class="btn btn-primary">Save Category &amp; All Items</button>
            </div>
          </form>

          <?php if (!in_array($activeCat, ['street-wear', 'sports-wear', 'activewear-gymwear', 'fightwear-mma', 'fashion-wear', 'work-wear'], true)): ?>
            <form method="POST" action="/admin/delete-category" onsubmit="return confirm('Delete this custom category?');">
              <input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
              <input type="hidden" name="cat_slug" value="<?= $h($activeCat) ?>">
              <button type="submit" class="btn btn-danger btn-sm">Delete Custom Category</button>
            </form>
          <?php endif; ?>
        <?php endif; ?>
      </section>

      <!-- TAB 5: MEDIA LIBRARY -->
      <section class="tab-pane <?= $activeTab === 'media' ? 'is-active' : '' ?>" id="tab-media">
        <div class="card">
          <h2>Upload New Image</h2>
          <form method="POST" action="/admin/upload-image" enctype="multipart/form-data" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
            <input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
            <input type="file" name="image_file" accept=".png,.jpg,.jpeg,.webp,.svg" required>
            <button type="submit" class="btn btn-primary">Upload to images/</button>
          </form>
        </div>
        <div class="card">
          <h2>Available Images (<?= count($images) ?>)</h2>
          <div class="media-grid">
            <?php foreach ($images as $img): ?>
              <div class="media-tile">
                <img src="/<?= $h($img) ?>" alt="" loading="lazy">
                <code><?= $h($img) ?></code>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- TAB 6: RFQ LEADS -->
      <section class="tab-pane <?= $activeTab === 'rfqs' ? 'is-active' : '' ?>" id="tab-rfqs">
        <div class="card">
          <h2>Submitted Quote Requests (RFQ)</h2>
          <?php if ($rfqs === []): ?>
            <p style="color:var(--muted);">No RFQ inquiries stored in this environment yet.</p>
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

  <datalist id="hw-image-list">
    <?php foreach ($images as $img): ?>
      <option value="<?= $h($img) ?>">
    <?php endforeach; ?>
  </datalist>

  <script>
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
        <div class="repeater-item">
          <div class="repeater-head"><span>New Item</span><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.repeater-item').remove()">Remove Item</button></div>
          <div class="grid-3">
            <div class="field"><label>Item Title</label><input type="text" name="cat[subcategories][${i}][title]" required></div>
            <div class="field"><label>Image Path</label><input type="text" name="cat[subcategories][${i}][image]" value="images/cat_streetwear.png" list="hw-image-list"></div>
            <div class="field"><label>Alt Text</label><input type="text" name="cat[subcategories][${i}][alt]"></div>
          </div>
          <div class="field"><label>Item Description</label><input type="text" name="cat[subcategories][${i}][desc]"></div>
        </div>`);
    }

    let slIdx = <?= count($categories[$activeCat]['sliderItems'] ?? []) ?>;
    function addSliderItem() {
      const i = slIdx++;
      document.getElementById('sliders-list').insertAdjacentHTML('beforeend', `
        <div class="repeater-item">
          <div class="repeater-head"><span>New Slide</span><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.repeater-item').remove()">Remove</button></div>
          <div class="grid-2">
            <div class="field"><label>Slide Title</label><input type="text" name="cat[sliderItems][${i}][title]" required></div>
            <div class="field"><label>Slide Image</label><input type="text" name="cat[sliderItems][${i}][image]" value="images/cat_streetwear.png" list="hw-image-list"></div>
          </div>
        </div>`);
    }

    let spIdx = <?= count($categories[$activeCat]['specs'] ?? []) ?>;
    function addSpecRow() {
      const i = spIdx++;
      document.getElementById('specs-list').insertAdjacentHTML('beforeend', `
        <div class="repeater-item">
          <div class="repeater-head"><span>New Row</span><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.repeater-item').remove()">Remove</button></div>
          <div class="grid-2">
            <div class="field"><label>Product</label><input type="text" name="cat[specs][${i}][product]" required></div>
            <div class="field"><label>MOQ</label><input type="text" name="cat[specs][${i}][moq]" value="10 pcs"></div>
            <div class="field"><label>Lead Time</label><input type="text" name="cat[specs][${i}][leadTime]" value="2-3 Weeks"></div>
            <div class="field"><label>Customization</label><input type="text" name="cat[specs][${i}][customization]"></div>
          </div>
        </div>`);
    }

    let cFaqIdx = <?= count($categories[$activeCat]['faqs'] ?? []) ?>;
    function addCatFaq() {
      const i = cFaqIdx++;
      document.getElementById('cat-faqs-list').insertAdjacentHTML('beforeend', `
        <div class="repeater-item">
          <div class="repeater-head"><span>New FAQ</span><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.repeater-item').remove()">Remove</button></div>
          <div class="field"><label>Question</label><input type="text" name="cat[faqs][${i}][question]" required></div>
          <div class="field"><label>Answer</label><textarea name="cat[faqs][${i}][answer]" required></textarea></div>
        </div>`);
    }

    let hFaqIdx = <?= count($home['faqs'] ?? []) ?>;
    function addHomeFaq() {
      const i = hFaqIdx++;
      document.getElementById('home-faqs-list').insertAdjacentHTML('beforeend', `
        <div class="repeater-item">
          <div class="repeater-head"><span>New FAQ</span><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.repeater-item').remove()">Remove</button></div>
          <div class="field"><label>Question</label><input type="text" name="home[faqs][${i}][question]" required></div>
          <div class="field"><label>Answer</label><textarea name="home[faqs][${i}][answer]" required></textarea></div>
        </div>`);
    }
  </script>
<?php endif; ?>
</body>
</html>
