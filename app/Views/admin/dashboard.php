<?php
declare(strict_types=1);
/** @var string $tab */
/** @var array<string, mixed> $content */
/** @var list<array<string, mixed>> $rfqs */
/** @var list<string> $images */
/** @var bool $isReadOnlyFallback */
/** @var string $csrfToken */
/** @var string $adminUser */
/** @var string $flashSuccess */
/** @var string $flashError */
/** @var int $editIndex */

$esc = static fn (mixed $v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$site = $content['site'] ?? [];
$slides = $content['hero_slides'] ?? [];
$about = $content['about'] ?? [];
$statsBand = $content['stats_band'] ?? [];
$categories = $content['categories'] ?? [];
$services = $content['services'] ?? [];
$processSteps = $content['process_steps'] ?? [];
$fabrics = $content['fabrics'] ?? [];
$why = $content['why_choose'] ?? [];
$faqs = $content['faqs'] ?? [];
$legal = $content['legal'] ?? [];

$newRfqCount = count(array_filter($rfqs, static fn (array $r): bool => ($r['status'] ?? 'new') === 'new'));

$imageSelect = static function (string $name, string $current, string $id = '') use ($images, $esc): string {
    $idAttr = $id !== '' ? ' id="' . $esc($id) . '"' : '';
    $html = '<select class="select" name="' . $esc($name) . '"' . $idAttr . '>';
    $found = false;
    foreach ($images as $img) {
        $sel = $img === $current ? ' selected' : '';
        if ($sel !== '') {
            $found = true;
        }
        $html .= '<option value="' . $esc($img) . '"' . $sel . '>' . $esc($img) . '</option>';
    }
    if (!$found && $current !== '') {
        $html .= '<option value="' . $esc($current) . '" selected>' . $esc($current) . '</option>';
    }
    $html .= '</select>';
    return $html;
};

$navItems = [
    'dashboard' => ['label' => 'Overview', 'count' => null],
    'rfqs' => ['label' => 'RFQ Inbox', 'count' => count($rfqs)],
    'settings' => ['label' => 'Site Settings', 'count' => null],
    'hero' => ['label' => 'Hero Slides', 'count' => count($slides)],
    'about' => ['label' => 'About & Stats', 'count' => null],
    'categories' => ['label' => 'Categories', 'count' => count($categories)],
    'services' => ['label' => 'Customization', 'count' => count($services)],
    'process' => ['label' => 'Process Steps', 'count' => count($processSteps)],
    'fabrics' => ['label' => 'Fabric Library', 'count' => count($fabrics)],
    'why_faqs' => ['label' => 'Why Us & FAQs', 'count' => count($faqs)],
    'media' => ['label' => 'Media Library', 'count' => count($images)],
    'legal' => ['label' => 'Legal Pages', 'count' => null],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel | <?= $esc($site['brand_name'] ?? 'Hassh Wears') ?></title>
  <link rel="icon" type="image/svg+xml" href="images/logo.svg">
  <link rel="stylesheet" href="admin.css">
</head>
<body>
  <div class="admin-shell">
    <aside class="admin-sidebar">
      <div class="sidebar-brand">
        <img src="images/logo.svg" alt="Hassh Wears">
        <div>
          <strong><?= $esc($site['brand_name'] ?? 'HASSH WEARS') ?></strong>
          <small>CMS &amp; RFQ Admin</small>
        </div>
      </div>

      <nav class="sidebar-nav" aria-label="Admin sections">
        <?php foreach ($navItems as $key => $meta): ?>
          <a href="/admin?tab=<?= $esc($key) ?>" class="sidebar-link<?= $tab === $key ? ' active' : '' ?>">
            <span><?= $esc($meta['label']) ?></span>
            <?php if ($meta['count'] !== null): ?>
              <span class="sidebar-badge"><?= (int) $meta['count'] ?></span>
            <?php endif; ?>
          </a>
        <?php endforeach; ?>
      </nav>

      <div class="sidebar-footer">
        <a href="/" target="_blank" rel="noopener noreferrer" class="btn btn-secondary" style="width: 100%;">View Live Site &rarr;</a>
        <form method="POST" action="/admin/logout">
          <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
          <button type="submit" class="btn btn-danger" style="width: 100%;">Sign Out (<?= $esc($adminUser) ?>)</button>
        </form>
      </div>
    </aside>

    <div class="admin-main">
      <header class="admin-topbar">
        <h1><?= $esc($navItems[$tab]['label'] ?? 'Admin') ?></h1>
        <div class="admin-topbar-actions">
          <a href="/admin/content-export" class="btn btn-secondary btn-sm">Export Content JSON</a>
          <a href="/admin/rfq-export" class="btn btn-secondary btn-sm">Export RFQs CSV</a>
        </div>
      </header>

      <main class="admin-content">
        <?php if ($flashSuccess !== ''): ?>
          <div class="alert alert-success"><?= $esc($flashSuccess) ?></div>
        <?php endif; ?>
        <?php if ($flashError !== ''): ?>
          <div class="alert alert-error"><?= $esc($flashError) ?></div>
        <?php endif; ?>
        <?php if ($isReadOnlyFallback): ?>
          <div class="alert alert-warn">
            Running on a read-only deployment filesystem (e.g. Vercel). Changes here save to temporary storage for this instance; to persist edits permanently across deployments, edit locally and push <code>data/site_content.json</code> (or export JSON above).
          </div>
        <?php endif; ?>

        <?php if ($tab === 'dashboard'): ?>
          <div class="kpi-grid">
            <div class="kpi-card"><span>Total RFQs</span><strong><?= count($rfqs) ?></strong></div>
            <div class="kpi-card"><span>New RFQs</span><strong><?= $newRfqCount ?></strong></div>
            <div class="kpi-card"><span>Categories</span><strong><?= count($categories) ?></strong></div>
            <div class="kpi-card"><span>Hero Slides</span><strong><?= count($slides) ?></strong></div>
          </div>

          <div class="card">
            <div class="card-header">
              <h2>Recent RFQ Submissions</h2>
              <a href="/admin?tab=rfqs" class="btn btn-secondary btn-sm">Open RFQ Inbox</a>
            </div>
            <?php if ($rfqs === []): ?>
              <p style="color: var(--muted);">No RFQ submissions yet. Inquiries sent from the homepage RFQ form will appear here.</p>
            <?php else: ?>
              <div class="table-wrap">
                <table class="table">
                  <thead>
                    <tr><th>Date</th><th>Contact</th><th>Category</th><th>Qty</th><th>Status</th></tr>
                  </thead>
                  <tbody>
                    <?php foreach (array_slice($rfqs, 0, 5) as $r): ?>
                      <tr>
                        <td><?= $esc(substr((string) ($r['created_at'] ?? ''), 0, 10)) ?></td>
                        <td><strong><?= $esc($r['name'] ?? '') ?></strong><br><small><?= $esc($r['email'] ?? '') ?></small></td>
                        <td><?= $esc($r['category'] ?? '') ?></td>
                        <td><?= $esc($r['quantity'] ?? '') ?> pcs</td>
                        <td><span class="status-pill status-<?= $esc($r['status'] ?? 'new') ?>"><?= $esc($r['status'] ?? 'new') ?></span></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php endif; ?>
          </div>

          <div class="card">
            <div class="card-header"><h2>All Site Sections Driven From Admin</h2></div>
            <div class="form-grid-3">
              <a href="/admin?tab=hero" class="btn btn-secondary">Edit Hero Slides (<?= count($slides) ?>)</a>
              <a href="/admin?tab=categories" class="btn btn-secondary">Edit Categories (<?= count($categories) ?>)</a>
              <a href="/admin?tab=services" class="btn btn-secondary">Edit Customization (<?= count($services) ?>)</a>
              <a href="/admin?tab=process" class="btn btn-secondary">Edit Process Steps (<?= count($processSteps) ?>)</a>
              <a href="/admin?tab=fabrics" class="btn btn-secondary">Edit Fabric Library (<?= count($fabrics) ?>)</a>
              <a href="/admin?tab=why_faqs" class="btn btn-secondary">Edit Why Us &amp; FAQs</a>
            </div>
          </div>

        <?php elseif ($tab === 'rfqs'): ?>
          <div class="card">
            <div class="card-header">
              <h2>RFQ Submissions (<?= count($rfqs) ?>)</h2>
              <a href="/admin/rfq-export" class="btn btn-primary btn-sm">Download CSV</a>
            </div>
            <?php if ($rfqs === []): ?>
              <p style="color: var(--muted);">No RFQs recorded yet.</p>
            <?php else: ?>
              <div class="table-wrap">
                <table class="table">
                  <thead>
                    <tr>
                      <th>Date</th>
                      <th>Buyer</th>
                      <th>Category &amp; Qty</th>
                      <th>Project Specifications</th>
                      <th>Status</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($rfqs as $r): ?>
                      <?php $rfqId = (string) ($r['id'] ?? ''); ?>
                      <tr>
                        <td><?= $esc(substr((string) ($r['created_at'] ?? ''), 0, 16)) ?></td>
                        <td>
                          <strong><?= $esc($r['name'] ?? '') ?></strong><br>
                          <a href="mailto:<?= $esc($r['email'] ?? '') ?>"><?= $esc($r['email'] ?? '') ?></a>
                          <?php if (!empty($r['phone'])): ?>
                            <br><small><?= $esc($r['phone']) ?></small>
                          <?php endif; ?>
                        </td>
                        <td><?= $esc($r['category'] ?? '') ?><br><strong><?= $esc($r['quantity'] ?? '') ?> pcs</strong></td>
                        <td style="max-width: 340px; white-space: pre-wrap;"><?= $esc($r['details'] ?? '') ?></td>
                        <td>
                          <form method="POST" action="/admin/rfq-status" class="inline-actions">
                            <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
                            <input type="hidden" name="id" value="<?= $esc($rfqId) ?>">
                            <select name="status" class="select" style="width: auto; padding: 5px 8px;">
                              <?php foreach (['new', 'reviewing', 'quoted', 'closed'] as $st): ?>
                                <option value="<?= $esc($st) ?>"<?= ($r['status'] ?? 'new') === $st ? ' selected' : '' ?>><?= $esc(ucfirst($st)) ?></option>
                              <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-secondary btn-sm">Update</button>
                          </form>
                        </td>
                        <td>
                          <form method="POST" action="/admin/rfq-delete" onsubmit="return confirm('Delete this RFQ?');">
                            <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
                            <input type="hidden" name="id" value="<?= $esc($rfqId) ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                          </form>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php endif; ?>
          </div>

        <?php elseif ($tab === 'settings'): ?>
          <form method="POST" action="/admin/save-settings" class="card">
            <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
            <div class="card-header">
              <h2>Brand, Contact &amp; Footer Settings</h2>
              <button type="submit" class="btn btn-primary">Save Settings</button>
            </div>
            <div class="form-grid">
              <div class="field"><label>Brand Name</label><input class="input" name="brand_name" value="<?= $esc($site['brand_name'] ?? '') ?>"></div>
              <div class="field"><label>Brand Tagline</label><input class="input" name="brand_tagline" value="<?= $esc($site['brand_tagline'] ?? '') ?>"></div>
              <div class="field"><label>Topbar Right Note</label><input class="input" name="topbar_note" value="<?= $esc($site['topbar_note'] ?? '') ?>"></div>
              <div class="field"><label>Header CTA Button Text</label><input class="input" name="header_cta_text" value="<?= $esc($site['header_cta_text'] ?? '') ?>"></div>
              <div class="field"><label>Factory Address</label><input class="input" name="address" value="<?= $esc($site['address'] ?? '') ?>"></div>
              <div class="field"><label>Display Phone</label><input class="input" name="phone" value="<?= $esc($site['phone'] ?? '') ?>"></div>
              <div class="field"><label>WhatsApp Number (digits only)</label><input class="input" name="whatsapp" value="<?= $esc($site['whatsapp'] ?? '') ?>"></div>
              <div class="field"><label>Contact Email</label><input class="input" type="email" name="email" value="<?= $esc($site['email'] ?? '') ?>"></div>
              <div class="field"><label>Facebook URL</label><input class="input" name="facebook_url" value="<?= $esc($site['facebook_url'] ?? '') ?>"></div>
              <div class="field"><label>Instagram URL</label><input class="input" name="instagram_url" value="<?= $esc($site['instagram_url'] ?? '') ?>"></div>
              <div class="field"><label>TikTok URL</label><input class="input" name="tiktok_url" value="<?= $esc($site['tiktok_url'] ?? '') ?>"></div>
              <div class="field"><label>LinkedIn URL</label><input class="input" name="linkedin_url" value="<?= $esc($site['linkedin_url'] ?? '') ?>"></div>
              <div class="field"><label>CTA Band Heading</label><input class="input" name="cta_band_title" value="<?= $esc($site['cta_band_title'] ?? '') ?>"></div>
              <div class="field"><label>CTA Band Subtitle</label><input class="input" name="cta_band_desc" value="<?= $esc($site['cta_band_desc'] ?? '') ?>"></div>
            </div>
            <div class="field"><label>Footer Brand Summary</label><textarea class="textarea" name="footer_desc"><?= $esc($site['footer_desc'] ?? '') ?></textarea></div>
            <div class="field"><label>Copyright Line</label><input class="input" name="copyright" value="<?= $esc($site['copyright'] ?? '') ?>"></div>
            <button type="submit" class="btn btn-primary">Save Settings</button>
          </form>

          <div class="form-grid">
            <form method="POST" action="/admin/content-import" enctype="multipart/form-data" class="card">
              <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
              <div class="card-header"><h3>Import Content JSON</h3></div>
              <div class="field">
                <label for="content_json">Select exported <code>site_content.json</code></label>
                <input class="input" type="file" name="content_json" id="content_json" accept=".json,application/json" required>
              </div>
              <button type="submit" class="btn btn-secondary">Import JSON</button>
            </form>

            <form method="POST" action="/admin/reset-defaults" class="card" onsubmit="return confirm('Reset all website sections back to factory defaults?');">
              <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
              <div class="card-header"><h3>Reset Content</h3></div>
              <p style="color: var(--muted); margin-bottom: 14px;">Restore all slides, categories, services, process steps, fabrics, and FAQs to factory defaults.</p>
              <button type="submit" class="btn btn-danger">Reset All Content to Defaults</button>
            </form>
          </div>

        <?php elseif ($tab === 'hero'): ?>
          <?php $editingSlide = ($editIndex >= 0 && isset($slides[$editIndex])) ? $slides[$editIndex] : null; ?>
          <div class="card">
            <div class="card-header">
              <h2>Existing Hero Slides (<?= count($slides) ?>)</h2>
              <?php if ($editingSlide !== null): ?>
                <a href="/admin?tab=hero" class="btn btn-secondary btn-sm">+ Add New Slide</a>
              <?php endif; ?>
            </div>
            <div class="table-wrap">
              <table class="table">
                <thead><tr><th>Preview</th><th>Eyebrow &amp; Title</th><th>Checklist</th><th>Actions</th></tr></thead>
                <tbody>
                  <?php foreach ($slides as $i => $s): ?>
                    <tr>
                      <td><img src="<?= $esc($s['main_image'] ?? '') ?>" alt="" class="thumb"></td>
                      <td><small style="color: var(--red); font-weight: 700;"><?= $esc($s['eyebrow'] ?? '') ?></small><br><strong><?= $esc($s['title'] ?? '') ?></strong></td>
                      <td><?= $esc(implode(' · ', $s['points'] ?? [])) ?></td>
                      <td class="inline-actions">
                        <a href="/admin?tab=hero&edit=<?= $i ?>" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="POST" action="/admin/delete-slide" onsubmit="return confirm('Delete this slide?');">
                          <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
                          <input type="hidden" name="index" value="<?= $i ?>">
                          <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>

          <form method="POST" action="/admin/save-slide" class="card">
            <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
            <input type="hidden" name="index" value="<?= $editingSlide !== null ? $editIndex : '' ?>">
            <div class="card-header"><h2><?= $editingSlide !== null ? 'Edit Hero Slide #' . ($editIndex + 1) : 'Add New Hero Slide' ?></h2></div>
            <div class="form-grid">
              <div class="field"><label>Eyebrow Badge</label><input class="input" name="eyebrow" value="<?= $esc($editingSlide['eyebrow'] ?? '') ?>" required></div>
              <div class="field"><label>Headline</label><input class="input" name="title" value="<?= $esc($editingSlide['title'] ?? '') ?>" required></div>
              <div class="field"><label>Primary CTA Label</label><input class="input" name="primary_cta_label" value="<?= $esc($editingSlide['primary_cta_label'] ?? 'Get A Quote') ?>"></div>
              <div class="field"><label>Primary CTA URL</label><input class="input" name="primary_cta_url" value="<?= $esc($editingSlide['primary_cta_url'] ?? '#rfq') ?>"></div>
              <div class="field"><label>Secondary CTA Label</label><input class="input" name="secondary_cta_label" value="<?= $esc($editingSlide['secondary_cta_label'] ?? '') ?>"></div>
              <div class="field"><label>Secondary CTA URL</label><input class="input" name="secondary_cta_url" value="<?= $esc($editingSlide['secondary_cta_url'] ?? '') ?>"></div>
              <div class="field"><label>Background Image</label><?= $imageSelect('bg_image', (string) ($editingSlide['bg_image'] ?? 'images/stitching2.jpg')) ?></div>
              <div class="field"><label>Primary Framed Photo</label><?= $imageSelect('main_image', (string) ($editingSlide['main_image'] ?? 'images/cat_streetwear.png')) ?></div>
              <div class="field"><label>Secondary Framed Photo</label><?= $imageSelect('side_image', (string) ($editingSlide['side_image'] ?? 'images/embroidery.png')) ?></div>
              <div class="field"><label>Primary Photo Alt Text</label><input class="input" name="main_image_alt" value="<?= $esc($editingSlide['main_image_alt'] ?? '') ?>"></div>
            </div>
            <div class="field"><label>Description</label><textarea class="textarea" name="description"><?= $esc($editingSlide['description'] ?? '') ?></textarea></div>
            <div class="field"><label>Checklist Points (one per line)</label><textarea class="textarea" name="points_lines"><?= $esc(implode("\n", $editingSlide['points'] ?? ['In-House Cut & Sew', 'Private Label | Low MOQ', 'Strict Multi-Stage QC'])) ?></textarea></div>
            <button type="submit" class="btn btn-primary"><?= $editingSlide !== null ? 'Update Slide' : 'Add Slide' ?></button>
          </form>

        <?php elseif ($tab === 'about'): ?>
          <form method="POST" action="/admin/save-about-stats" class="card">
            <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
            <div class="card-header">
              <h2>About Section &amp; Factory Stats Band</h2>
              <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
            <div class="form-grid">
              <div class="field"><label>Section Kicker</label><input class="input" name="kicker" value="<?= $esc($about['kicker'] ?? '') ?>"></div>
              <div class="field"><label>Section Heading</label><input class="input" name="title" value="<?= $esc($about['title'] ?? '') ?>"></div>
              <div class="field"><label>Factory Photo</label><?= $imageSelect('image', (string) ($about['image'] ?? 'images/order_trigger.jpg')) ?></div>
              <div class="field"><label>CTA Button Label</label><input class="input" name="cta_label" value="<?= $esc($about['cta_label'] ?? 'Request Factory Quote') ?>"></div>
              <div class="field"><label>Overlay Stat 1 Value</label><input class="input" name="stat_1_value" value="<?= $esc($about['stat_1_value'] ?? '') ?>"></div>
              <div class="field"><label>Overlay Stat 1 Label</label><input class="input" name="stat_1_label" value="<?= $esc($about['stat_1_label'] ?? '') ?>"></div>
              <div class="field"><label>Overlay Stat 2 Value</label><input class="input" name="stat_2_value" value="<?= $esc($about['stat_2_value'] ?? '') ?>"></div>
              <div class="field"><label>Overlay Stat 2 Label</label><input class="input" name="stat_2_label" value="<?= $esc($about['stat_2_label'] ?? '') ?>"></div>
            </div>
            <div class="field"><label>Paragraph 1</label><textarea class="textarea" name="paragraph_1"><?= $esc($about['paragraph_1'] ?? '') ?></textarea></div>
            <div class="field"><label>Paragraph 2</label><textarea class="textarea" name="paragraph_2"><?= $esc($about['paragraph_2'] ?? '') ?></textarea></div>
            <div class="field"><label>Checklist Items (one per line)</label><textarea class="textarea" name="checks_lines"><?= $esc(implode("\n", $about['checks'] ?? [])) ?></textarea></div>

            <div class="card-header" style="margin-top: 24px;"><h3>Dark Factory Stats Band</h3></div>
            <div class="form-grid">
              <?php foreach (array_pad($statsBand, 4, ['value' => '', 'label' => '']) as $st): ?>
                <div class="repeater-row">
                  <div class="field"><label>Metric Value</label><input class="input" name="stat_value[]" value="<?= $esc($st['value'] ?? '') ?>"></div>
                  <div class="field" style="margin-bottom:0;"><label>Metric Label</label><input class="input" name="stat_label[]" value="<?= $esc($st['label'] ?? '') ?>"></div>
                </div>
              <?php endforeach; ?>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top: 16px;">Save About &amp; Stats</button>
          </form>

        <?php elseif ($tab === 'categories'): ?>
          <?php $editingCat = ($editIndex >= 0 && isset($categories[$editIndex])) ? $categories[$editIndex] : null; ?>
          <div class="card">
            <div class="card-header">
              <h2>Product Categories (<?= count($categories) ?>)</h2>
              <?php if ($editingCat !== null): ?>
                <a href="/admin?tab=categories" class="btn btn-secondary btn-sm">+ Add New Category</a>
              <?php endif; ?>
            </div>
            <div class="table-wrap">
              <table class="table">
                <thead><tr><th>Image</th><th>Category</th><th>Slug / Route</th><th>Sub-items &amp; Specs</th><th>Actions</th></tr></thead>
                <tbody>
                  <?php foreach ($categories as $i => $cat): ?>
                    <tr>
                      <td><img src="<?= $esc($cat['image'] ?? '') ?>" alt="" class="thumb"></td>
                      <td><strong><?= $esc($cat['title'] ?? '') ?></strong><br><small><?= $esc($cat['short_description'] ?? '') ?></small></td>
                      <td><code><?= $esc($cat['slug'] ?? '') ?>.php</code></td>
                      <td><?= count($cat['subcategories'] ?? []) ?> items &middot; <?= count($cat['specs'] ?? []) ?> spec rows</td>
                      <td class="inline-actions">
                        <a href="/<?= $esc($cat['slug'] ?? '') ?>.php" target="_blank" class="btn btn-secondary btn-sm">View</a>
                        <a href="/admin?tab=categories&edit=<?= $i ?>" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="POST" action="/admin/delete-category" onsubmit="return confirm('Delete this category?');">
                          <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
                          <input type="hidden" name="index" value="<?= $i ?>">
                          <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>

          <form method="POST" action="/admin/save-category" class="card">
            <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
            <input type="hidden" name="index" value="<?= $editingCat !== null ? $editIndex : '' ?>">
            <div class="card-header"><h2><?= $editingCat !== null ? 'Edit Category: ' . $esc($editingCat['title'] ?? '') : 'Add New Category' ?></h2></div>

            <div class="form-grid">
              <div class="field"><label>Title</label><input class="input" name="title" value="<?= $esc($editingCat['title'] ?? '') ?>" required></div>
              <div class="field"><label>URL Slug (e.g. street-wear)</label><input class="input" name="slug" value="<?= $esc($editingCat['slug'] ?? '') ?>" required></div>
              <div class="field"><label>RFQ Key (for estimator)</label><input class="input" name="rfq_key" value="<?= $esc($editingCat['rfq_key'] ?? '') ?>"></div>
              <div class="field"><label>Card &amp; Banner Image</label><?= $imageSelect('image', (string) ($editingCat['image'] ?? 'images/cat_streetwear.png')) ?></div>
              <div class="field"><label>Intro Kicker</label><input class="input" name="intro_kicker" value="<?= $esc($editingCat['intro_kicker'] ?? '') ?>"></div>
              <div class="field"><label>Intro Heading</label><input class="input" name="intro_title" value="<?= $esc($editingCat['intro_title'] ?? '') ?>"></div>
              <div class="field"><label>CTA Heading</label><input class="input" name="cta_title" value="<?= $esc($editingCat['cta_title'] ?? '') ?>"></div>
              <div class="field"><label>CTA Subtitle</label><input class="input" name="cta_desc" value="<?= $esc($editingCat['cta_desc'] ?? '') ?>"></div>
            </div>
            <div class="field"><label>Homepage Card Description</label><textarea class="textarea" name="short_description"><?= $esc($editingCat['short_description'] ?? '') ?></textarea></div>
            <div class="field"><label>Subpage Intro Paragraph</label><textarea class="textarea" name="intro_desc"><?= $esc($editingCat['intro_desc'] ?? '') ?></textarea></div>
            <div class="field"><label>SEO Meta Description</label><input class="input" name="meta_description" value="<?= $esc($editingCat['meta_description'] ?? '') ?>"></div>
            <div class="field"><label>WhatsApp Prefill Message</label><input class="input" name="whatsapp_text" value="<?= $esc($editingCat['whatsapp_text'] ?? '') ?>"></div>

            <!-- Subcategories Repeater -->
            <div class="card-header" style="margin-top: 24px;">
              <h3>Subcategory Items</h3>
              <button type="button" class="btn btn-secondary btn-sm" data-add-row="subcat-rows" data-template="tpl-subcat">+ Add Subcategory</button>
            </div>
            <div id="subcat-rows">
              <?php foreach ($editingCat['subcategories'] ?? [['title' => '', 'desc' => '', 'image' => 'images/cat_streetwear.png']] as $sub): ?>
                <div class="repeater-row form-grid-3">
                  <div class="field"><label>Item Title</label><input class="input" name="sub_title[]" value="<?= $esc($sub['title'] ?? '') ?>"></div>
                  <div class="field"><label>Description</label><input class="input" name="sub_desc[]" value="<?= $esc($sub['desc'] ?? '') ?>"></div>
                  <div class="field"><label>Image</label><?= $imageSelect('sub_image[]', (string) ($sub['image'] ?? 'images/cat_streetwear.png')) ?></div>
                </div>
              <?php endforeach; ?>
            </div>

            <!-- Specs Table Repeater -->
            <div class="card-header" style="margin-top: 24px;">
              <h3>Specs &amp; MOQ Table Rows</h3>
              <button type="button" class="btn btn-secondary btn-sm" data-add-row="spec-rows" data-template="tpl-spec">+ Add Spec Row</button>
            </div>
            <div id="spec-rows">
              <?php foreach ($editingCat['specs'] ?? [['product' => '', 'moq' => '10 pcs', 'leadTime' => '3–4 Weeks', 'customization' => '']] as $sp): ?>
                <div class="repeater-row form-grid">
                  <div class="field"><label>Product</label><input class="input" name="spec_product[]" value="<?= $esc($sp['product'] ?? '') ?>"></div>
                  <div class="field"><label>Min MOQ</label><input class="input" name="spec_moq[]" value="<?= $esc($sp['moq'] ?? '') ?>"></div>
                  <div class="field"><label>Lead Time</label><input class="input" name="spec_lead[]" value="<?= $esc($sp['leadTime'] ?? '') ?>"></div>
                  <div class="field"><label>Customization</label><input class="input" name="spec_custom[]" value="<?= $esc($sp['customization'] ?? '') ?>"></div>
                </div>
              <?php endforeach; ?>
            </div>

            <!-- Capabilities Repeater -->
            <div class="card-header" style="margin-top: 24px;">
              <h3>Capability Split Sections</h3>
              <button type="button" class="btn btn-secondary btn-sm" data-add-row="cap-rows" data-template="tpl-cap">+ Add Capability Block</button>
            </div>
            <div id="cap-rows">
              <?php foreach ($editingCat['capabilities'] ?? [['title' => '', 'paragraphs' => [''], 'bullets' => [''], 'image' => 'images/sourcing.jpg']] as $cap): ?>
                <div class="repeater-row">
                  <div class="form-grid">
                    <div class="field"><label>Heading</label><input class="input" name="cap_title[]" value="<?= $esc($cap['title'] ?? '') ?>"></div>
                    <div class="field"><label>Image</label><?= $imageSelect('cap_image[]', (string) ($cap['image'] ?? 'images/sourcing.jpg')) ?></div>
                  </div>
                  <div class="form-grid">
                    <div class="field"><label>Paragraphs (one per line)</label><textarea class="textarea" name="cap_desc[]"><?= $esc(implode("\n", $cap['paragraphs'] ?? [])) ?></textarea></div>
                    <div class="field"><label>Checkmark Bullets (one per line)</label><textarea class="textarea" name="cap_bullets[]"><?= $esc(implode("\n", $cap['bullets'] ?? [])) ?></textarea></div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

            <!-- Category Slider Items -->
            <div class="card-header" style="margin-top: 24px;">
              <h3>Featured Product Scroller Items (Optional)</h3>
              <button type="button" class="btn btn-secondary btn-sm" data-add-row="catslide-rows" data-template="tpl-catslide">+ Add Product Slide</button>
            </div>
            <div id="catslide-rows">
              <?php foreach ($editingCat['slider_items'] ?? [] as $cs): ?>
                <div class="repeater-row form-grid">
                  <div class="field"><label>Product Label</label><input class="input" name="cat_slide_title[]" value="<?= $esc($cs['title'] ?? '') ?>"></div>
                  <div class="field"><label>Image</label><?= $imageSelect('cat_slide_image[]', (string) ($cs['image'] ?? 'images/cat_streetwear.png')) ?></div>
                </div>
              <?php endforeach; ?>
            </div>

            <!-- Category FAQs -->
            <div class="card-header" style="margin-top: 24px;">
              <h3>Category FAQs</h3>
              <button type="button" class="btn btn-secondary btn-sm" data-add-row="catfaq-rows" data-template="tpl-catfaq">+ Add Category FAQ</button>
            </div>
            <div id="catfaq-rows">
              <?php foreach ($editingCat['faqs'] ?? [['question' => '', 'answer' => '']] as $cf): ?>
                <div class="repeater-row form-grid">
                  <div class="field"><label>Question</label><input class="input" name="cat_faq_q[]" value="<?= $esc($cf['question'] ?? '') ?>"></div>
                  <div class="field"><label>Answer</label><input class="input" name="cat_faq_a[]" value="<?= $esc($cf['answer'] ?? '') ?>"></div>
                </div>
              <?php endforeach; ?>
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top: 16px;"><?= $editingCat !== null ? 'Update Category' : 'Create Category' ?></button>
          </form>

          <template id="tpl-subcat">
            <div class="repeater-row form-grid-3">
              <div class="field"><label>Item Title</label><input class="input" name="sub_title[]"></div>
              <div class="field"><label>Description</label><input class="input" name="sub_desc[]"></div>
              <div class="field"><label>Image</label><?= $imageSelect('sub_image[]', 'images/cat_streetwear.png') ?></div>
            </div>
          </template>
          <template id="tpl-spec">
            <div class="repeater-row form-grid">
              <div class="field"><label>Product</label><input class="input" name="spec_product[]"></div>
              <div class="field"><label>Min MOQ</label><input class="input" name="spec_moq[]" value="10 pcs"></div>
              <div class="field"><label>Lead Time</label><input class="input" name="spec_lead[]" value="3–4 Weeks"></div>
              <div class="field"><label>Customization</label><input class="input" name="spec_custom[]"></div>
            </div>
          </template>
          <template id="tpl-cap">
            <div class="repeater-row">
              <div class="form-grid">
                <div class="field"><label>Heading</label><input class="input" name="cap_title[]"></div>
                <div class="field"><label>Image</label><?= $imageSelect('cap_image[]', 'images/sourcing.jpg') ?></div>
              </div>
              <div class="form-grid">
                <div class="field"><label>Paragraphs (one per line)</label><textarea class="textarea" name="cap_desc[]"></textarea></div>
                <div class="field"><label>Checkmark Bullets (one per line)</label><textarea class="textarea" name="cap_bullets[]"></textarea></div>
              </div>
            </div>
          </template>
          <template id="tpl-catslide">
            <div class="repeater-row form-grid">
              <div class="field"><label>Product Label</label><input class="input" name="cat_slide_title[]"></div>
              <div class="field"><label>Image</label><?= $imageSelect('cat_slide_image[]', 'images/cat_streetwear.png') ?></div>
            </div>
          </template>
          <template id="tpl-catfaq">
            <div class="repeater-row form-grid">
              <div class="field"><label>Question</label><input class="input" name="cat_faq_q[]"></div>
              <div class="field"><label>Answer</label><input class="input" name="cat_faq_a[]"></div>
            </div>
          </template>

        <?php elseif ($tab === 'services'): ?>
          <?php $editingSvc = ($editIndex >= 0 && isset($services[$editIndex])) ? $services[$editIndex] : null; ?>
          <div class="card">
            <div class="card-header">
              <h2>Customization Services (<?= count($services) ?>)</h2>
              <?php if ($editingSvc !== null): ?><a href="/admin?tab=services" class="btn btn-secondary btn-sm">+ Add New Service</a><?php endif; ?>
            </div>
            <div class="table-wrap">
              <table class="table">
                <thead><tr><th>Image</th><th>Title</th><th>Description</th><th>Actions</th></tr></thead>
                <tbody>
                  <?php foreach ($services as $i => $svc): ?>
                    <tr>
                      <td><img src="<?= $esc($svc['image'] ?? '') ?>" alt="" class="thumb"></td>
                      <td><strong><?= $esc($svc['title'] ?? '') ?></strong></td>
                      <td><?= $esc($svc['description'] ?? '') ?></td>
                      <td class="inline-actions">
                        <a href="/admin?tab=services&edit=<?= $i ?>" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="POST" action="/admin/delete-service" onsubmit="return confirm('Delete this service?');">
                          <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
                          <input type="hidden" name="index" value="<?= $i ?>">
                          <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>

          <form method="POST" action="/admin/save-service" class="card">
            <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
            <input type="hidden" name="index" value="<?= $editingSvc !== null ? $editIndex : '' ?>">
            <div class="card-header"><h2><?= $editingSvc !== null ? 'Edit Service' : 'Add New Customization Service' ?></h2></div>
            <div class="form-grid">
              <div class="field"><label>Title</label><input class="input" name="title" value="<?= $esc($editingSvc['title'] ?? '') ?>" required></div>
              <div class="field"><label>Image</label><?= $imageSelect('image', (string) ($editingSvc['image'] ?? 'images/embroidery.png')) ?></div>
              <div class="field"><label>Link Label</label><input class="input" name="link_label" value="<?= $esc($editingSvc['link_label'] ?? 'Inquire now') ?>"></div>
              <div class="field"><label>Link URL</label><input class="input" name="link_url" value="<?= $esc($editingSvc['link_url'] ?? '#rfq') ?>"></div>
            </div>
            <div class="field"><label>Description</label><textarea class="textarea" name="description"><?= $esc($editingSvc['description'] ?? '') ?></textarea></div>
            <button type="submit" class="btn btn-primary"><?= $editingSvc !== null ? 'Update Service' : 'Add Service' ?></button>
          </form>

        <?php elseif ($tab === 'process'): ?>
          <?php $editingStep = ($editIndex >= 0 && isset($processSteps[$editIndex])) ? $processSteps[$editIndex] : null; ?>
          <div class="card">
            <div class="card-header">
              <h2>Production Process Steps (<?= count($processSteps) ?>)</h2>
              <?php if ($editingStep !== null): ?><a href="/admin?tab=process" class="btn btn-secondary btn-sm">+ Add New Step</a><?php endif; ?>
            </div>
            <div class="table-wrap">
              <table class="table">
                <thead><tr><th>Step</th><th>Image</th><th>Title</th><th>Description</th><th>Actions</th></tr></thead>
                <tbody>
                  <?php foreach ($processSteps as $i => $st): ?>
                    <tr>
                      <td><strong><?= $esc($st['step_number'] ?? '') ?></strong></td>
                      <td><img src="<?= $esc($st['image'] ?? '') ?>" alt="" class="thumb"></td>
                      <td><strong><?= $esc($st['title'] ?? '') ?></strong></td>
                      <td><?= $esc($st['description'] ?? '') ?></td>
                      <td class="inline-actions">
                        <a href="/admin?tab=process&edit=<?= $i ?>" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="POST" action="/admin/delete-process" onsubmit="return confirm('Delete this step?');">
                          <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
                          <input type="hidden" name="index" value="<?= $i ?>">
                          <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>

          <form method="POST" action="/admin/save-process" class="card">
            <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
            <input type="hidden" name="index" value="<?= $editingStep !== null ? $editIndex : '' ?>">
            <div class="card-header"><h2><?= $editingStep !== null ? 'Edit Process Step' : 'Add New Process Step' ?></h2></div>
            <div class="form-grid-3">
              <div class="field"><label>Step Number</label><input class="input" name="step_number" value="<?= $esc($editingStep['step_number'] ?? sprintf('%02d', count($processSteps) + 1)) ?>" required></div>
              <div class="field"><label>Title</label><input class="input" name="title" value="<?= $esc($editingStep['title'] ?? '') ?>" required></div>
              <div class="field"><label>Image</label><?= $imageSelect('image', (string) ($editingStep['image'] ?? 'images/order_trigger.jpg')) ?></div>
            </div>
            <div class="field"><label>Description</label><textarea class="textarea" name="description"><?= $esc($editingStep['description'] ?? '') ?></textarea></div>
            <button type="submit" class="btn btn-primary"><?= $editingStep !== null ? 'Update Step' : 'Add Step' ?></button>
          </form>

        <?php elseif ($tab === 'fabrics'): ?>
          <?php $editingFab = ($editIndex >= 0 && isset($fabrics[$editIndex])) ? $fabrics[$editIndex] : null; ?>
          <div class="card">
            <div class="card-header">
              <h2>Fabric Library (<?= count($fabrics) ?>)</h2>
              <?php if ($editingFab !== null): ?><a href="/admin?tab=fabrics" class="btn btn-secondary btn-sm">+ Add New Fabric</a><?php endif; ?>
            </div>
            <div class="table-wrap">
              <table class="table">
                <thead><tr><th>Weight</th><th>Fabric Name</th><th>Composition</th><th>Primary Use</th><th>Actions</th></tr></thead>
                <tbody>
                  <?php foreach ($fabrics as $i => $fb): ?>
                    <tr>
                      <td><strong><?= $esc($fb['weight'] ?? '') ?></strong></td>
                      <td><strong><?= $esc($fb['title'] ?? '') ?></strong><br><small><?= $esc($fb['description'] ?? '') ?></small></td>
                      <td><?= $esc($fb['composition'] ?? '') ?></td>
                      <td><?= $esc($fb['primary_use'] ?? '') ?></td>
                      <td class="inline-actions">
                        <a href="/admin?tab=fabrics&edit=<?= $i ?>" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="POST" action="/admin/delete-fabric" onsubmit="return confirm('Delete this fabric?');">
                          <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
                          <input type="hidden" name="index" value="<?= $i ?>">
                          <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>

          <form method="POST" action="/admin/save-fabric" class="card">
            <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
            <input type="hidden" name="index" value="<?= $editingFab !== null ? $editIndex : '' ?>">
            <div class="card-header"><h2><?= $editingFab !== null ? 'Edit Fabric Spec' : 'Add New Fabric Spec' ?></h2></div>
            <div class="form-grid">
              <div class="field"><label>Fabric Name</label><input class="input" name="title" value="<?= $esc($editingFab['title'] ?? '') ?>" required></div>
              <div class="field"><label>GSM Weight Badge</label><input class="input" name="weight" value="<?= $esc($editingFab['weight'] ?? '') ?>" placeholder="380 – 500 GSM"></div>
              <div class="field"><label>Composition</label><input class="input" name="composition" value="<?= $esc($editingFab['composition'] ?? '') ?>"></div>
              <div class="field"><label>Primary Use</label><input class="input" name="primary_use" value="<?= $esc($editingFab['primary_use'] ?? '') ?>"></div>
              <div class="field"><label>Extra Spec Label</label><input class="input" name="spec_label" value="<?= $esc($editingFab['spec_label'] ?? 'Finishes') ?>"></div>
              <div class="field"><label>Extra Spec Value</label><input class="input" name="spec_value" value="<?= $esc($editingFab['spec_value'] ?? '') ?>"></div>
            </div>
            <div class="field"><label>Description</label><textarea class="textarea" name="description"><?= $esc($editingFab['description'] ?? '') ?></textarea></div>
            <button type="submit" class="btn btn-primary"><?= $editingFab !== null ? 'Update Fabric' : 'Add Fabric' ?></button>
          </form>

        <?php elseif ($tab === 'why_faqs'): ?>
          <form method="POST" action="/admin/save-why-faqs" class="card">
            <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
            <div class="card-header">
              <h2>Why Choose Us &amp; Homepage FAQs</h2>
              <button type="submit" class="btn btn-primary">Save All</button>
            </div>
            <div class="form-grid">
              <div class="field"><label>Why Choose Kicker</label><input class="input" name="why_kicker" value="<?= $esc($why['kicker'] ?? '') ?>"></div>
              <div class="field"><label>Why Choose Heading</label><input class="input" name="why_title" value="<?= $esc($why['title'] ?? '') ?>"></div>
              <div class="field"><label>Side Image</label><?= $imageSelect('why_image', (string) ($why['image'] ?? 'images/finishing.jpg')) ?></div>
              <div class="field"><label>Side Image Alt</label><input class="input" name="why_image_alt" value="<?= $esc($why['image_alt'] ?? '') ?>"></div>
            </div>
            <div class="field"><label>Why Choose Intro</label><textarea class="textarea" name="why_description"><?= $esc($why['description'] ?? '') ?></textarea></div>

            <div class="card-header" style="margin-top: 20px;">
              <h3>Strength Pillars</h3>
              <button type="button" class="btn btn-secondary btn-sm" data-add-row="pillar-rows" data-template="tpl-pillar">+ Add Pillar</button>
            </div>
            <div id="pillar-rows">
              <?php foreach ($why['pillars'] ?? [] as $pl): ?>
                <div class="repeater-row form-grid">
                  <div class="field"><label>Pillar Title</label><input class="input" name="pillar_title[]" value="<?= $esc($pl['title'] ?? '') ?>"></div>
                  <div class="field"><label>Pillar Description</label><input class="input" name="pillar_desc[]" value="<?= $esc($pl['description'] ?? '') ?>"></div>
                </div>
              <?php endforeach; ?>
            </div>

            <div class="card-header" style="margin-top: 20px;">
              <h3>Homepage FAQs</h3>
              <button type="button" class="btn btn-secondary btn-sm" data-add-row="homefaq-rows" data-template="tpl-homefaq">+ Add FAQ</button>
            </div>
            <div id="homefaq-rows">
              <?php foreach ($faqs as $fq): ?>
                <div class="repeater-row">
                  <div class="field"><label>Question</label><input class="input" name="faq_question[]" value="<?= $esc($fq['question'] ?? '') ?>"></div>
                  <div class="field" style="margin-bottom:0;"><label>Answer</label><textarea class="textarea" name="faq_answer[]"><?= $esc($fq['answer'] ?? '') ?></textarea></div>
                </div>
              <?php endforeach; ?>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top: 16px;">Save Pillars &amp; FAQs</button>
          </form>

          <template id="tpl-pillar">
            <div class="repeater-row form-grid">
              <div class="field"><label>Pillar Title</label><input class="input" name="pillar_title[]"></div>
              <div class="field"><label>Pillar Description</label><input class="input" name="pillar_desc[]"></div>
            </div>
          </template>
          <template id="tpl-homefaq">
            <div class="repeater-row">
              <div class="field"><label>Question</label><input class="input" name="faq_question[]"></div>
              <div class="field" style="margin-bottom:0;"><label>Answer</label><textarea class="textarea" name="faq_answer[]"></textarea></div>
            </div>
          </template>

        <?php elseif ($tab === 'media'): ?>
          <form method="POST" action="/admin/upload-image" enctype="multipart/form-data" class="card">
            <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
            <div class="card-header"><h2>Upload New Image</h2></div>
            <div class="inline-actions">
              <input class="input" type="file" name="image_file" accept="image/png,image/jpeg,image/webp" required style="max-width: 360px;">
              <button type="submit" class="btn btn-primary">Upload to images/uploads/</button>
            </div>
            <small style="display: block; margin-top: 8px; color: var(--muted);">Supported formats: PNG, JPG, WEBP (max 5 MB).</small>
          </form>

          <div class="card">
            <div class="card-header"><h2>Available Project Images (<?= count($images) ?>)</h2></div>
            <div class="media-grid">
              <?php foreach ($images as $img): ?>
                <div class="media-card">
                  <img src="<?= $esc($img) ?>" alt="<?= $esc($img) ?>" loading="lazy">
                  <div class="media-card-meta"><code><?= $esc($img) ?></code></div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

        <?php elseif ($tab === 'legal'): ?>
          <form method="POST" action="/admin/save-legal" class="card">
            <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
            <div class="card-header">
              <h2>Privacy Policy &amp; Terms of Service</h2>
              <button type="submit" class="btn btn-primary">Save Legal Pages</button>
            </div>
            <?php foreach (['privacy-policy' => 'Privacy Policy', 'terms-of-service' => 'Terms of Service'] as $slug => $label): ?>
              <?php $doc = $legal[$slug] ?? ['title' => $label, 'intro' => '', 'sections' => []]; ?>
              <div class="repeater-row">
                <h3 style="margin-bottom: 12px;"><?= $esc($label) ?></h3>
                <div class="field"><label>Page Title</label><input class="input" name="<?= $esc($slug) ?>_title" value="<?= $esc($doc['title'] ?? $label) ?>"></div>
                <div class="field"><label>Intro Paragraph</label><textarea class="textarea" name="<?= $esc($slug) ?>_intro"><?= $esc($doc['intro'] ?? '') ?></textarea></div>
                <?php foreach ($doc['sections'] ?? [] as $sec): ?>
                  <div class="form-grid">
                    <div class="field"><label>Section Heading</label><input class="input" name="<?= $esc($slug) ?>_heading[]" value="<?= $esc($sec['heading'] ?? '') ?>"></div>
                    <div class="field"><label>Section Body</label><input class="input" name="<?= $esc($slug) ?>_body[]" value="<?= $esc($sec['body'] ?? '') ?>"></div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endforeach; ?>
            <button type="submit" class="btn btn-primary">Save Legal Pages</button>
          </form>
        <?php endif; ?>
      </main>
    </div>
  </div>

  <script>
    document.querySelectorAll('[data-add-row]').forEach(btn => {
      btn.addEventListener('click', () => {
        const container = document.getElementById(btn.getAttribute('data-add-row'));
        const tpl = document.getElementById(btn.getAttribute('data-template'));
        if (container && tpl) {
          container.appendChild(tpl.content.cloneNode(true));
        }
      });
    });
  </script>
</body>
</html>
