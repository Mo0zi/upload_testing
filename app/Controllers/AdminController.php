<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\RfqRepository;
use App\Models\SiteConfig;

final class AdminController
{
    public function __construct(
        private SiteConfig $siteConfig,
        private RfqRepository $rfqRepository,
        private string $adminPassword,
    ) {
    }

    public function handle(string $path): void
    {
        header('X-Robots-Tag: noindex, nofollow');
        header('Cache-Control: no-store, no-cache, must-revalidate');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost($path);
            return;
        }

        if ($path === '/admin/export') {
            $this->requireAuth();
            $json = json_encode($this->siteConfig->load(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            header('Content-Type: application/json; charset=UTF-8');
            header('Content-Disposition: attachment; filename="site.json"');
            echo $json ?: '{}';
            exit;
        }

        $isAuthenticated = $this->isAuthenticated();
        $csrfToken = $this->csrfToken();
        $flashSuccess = $_SESSION['admin_flash_success'] ?? '';
        $flashError = $_SESSION['admin_flash_error'] ?? '';
        unset($_SESSION['admin_flash_success'], $_SESSION['admin_flash_error']);

        $site = $this->siteConfig->load();
        $images = $this->listImages();
        $rfqs = $isAuthenticated ? $this->loadRfqs() : [];
        $activeTab = (string) ($_GET['tab'] ?? 'theme');
        $activeCat = (string) ($_GET['cat'] ?? array_key_first($site['categories'] ?? []) ?? '');
        $isReadOnlyHost = $this->siteConfig->isReadOnlyHost();

        require __DIR__ . '/../Views/pages/admin.php';
    }

    private function handlePost(string $path): void
    {
        if (!hash_equals($this->csrfToken(), (string) ($_POST['csrf_token'] ?? ''))) {
            $this->redirectBack('theme', '', 'Session expired. Please refresh and try again.');
        }

        if ($path === '/admin/login') {
            $pass = (string) ($_POST['password'] ?? '');
            if ($this->adminPassword !== '' && hash_equals($this->adminPassword, $pass)) {
                session_regenerate_id(true);
                $_SESSION['hw_admin_auth'] = true;
                $this->redirectBack('theme', 'Welcome to Hassh Wears Admin Panel.');
            }
            $this->redirectBack('theme', '', 'Incorrect admin password.');
        }

        if ($path === '/admin/logout') {
            unset($_SESSION['hw_admin_auth']);
            header('Location: /admin');
            exit;
        }

        $this->requireAuth();
        $site = $this->siteConfig->load();
        $tab = (string) ($_POST['tab'] ?? 'theme');
        $catSlug = (string) ($_POST['cat_slug'] ?? '');

        switch ($path) {
            case '/admin/save-theme':
                foreach (['red_primary', 'red_dark', 'red_tint', 'bg_page', 'bg_alt', 'bg_dark', 'text_primary', 'text_secondary', 'text_muted'] as $key) {
                    $val = trim((string) ($_POST['theme'][$key] ?? ''));
                    if (preg_match('/^#[0-9a-fA-F]{6}$/', $val)) {
                        $site['theme'][$key] = strtolower($val);
                    }
                }
                $this->siteConfig->save($site);
                $this->redirectBack('theme', 'Theme colors updated across the entire website.');

            case '/admin/save-brand':
                foreach (['name', 'tagline', 'topbar_note', 'address', 'phone', 'whatsapp_number', 'email', 'footer_desc', 'facebook_url', 'instagram_url', 'tiktok_url', 'linkedin_url'] as $key) {
                    if (isset($_POST['brand'][$key])) {
                        $site['brand'][$key] = trim((string) $_POST['brand'][$key]);
                    }
                }
                $this->siteConfig->save($site);
                $this->redirectBack('brand', 'Brand, contact & social settings saved.');

            case '/admin/save-home':
                $h = $_POST['home'] ?? [];
                foreach (['meta_title', 'meta_description', 'about_kicker', 'about_title', 'about_p1', 'about_p2', 'about_image', 'brands_supplied', 'export_markets'] as $key) {
                    if (isset($h[$key])) {
                        $site['home'][$key] = trim((string) $h[$key]);
                    }
                }
                if (isset($h['hero_slides']) && is_array($h['hero_slides'])) {
                    $slides = [];
                    foreach ($h['hero_slides'] as $s) {
                        if (trim((string) ($s['title'] ?? '')) === '') {
                            continue;
                        }
                        $slides[] = [
                            'eyebrow' => trim((string) ($s['eyebrow'] ?? '')),
                            'title' => trim((string) ($s['title'] ?? '')),
                            'description' => trim((string) ($s['description'] ?? '')),
                            'bg_image' => trim((string) ($s['bg_image'] ?? 'images/stitching2.jpg')),
                            'cta_text' => trim((string) ($s['cta_text'] ?? 'Get A Quote')),
                            'cta_href' => trim((string) ($s['cta_href'] ?? '#rfq')),
                        ];
                    }
                    if ($slides !== []) {
                        $site['home']['hero_slides'] = $slides;
                    }
                }
                if (isset($h['stats_band']) && is_array($h['stats_band'])) {
                    $statsBand = [];
                    foreach ($h['stats_band'] as $st) {
                        if (trim((string) ($st['value'] ?? '')) === '') {
                            continue;
                        }
                        $statsBand[] = [
                            'value' => trim((string) ($st['value'] ?? '')),
                            'label' => trim((string) ($st['label'] ?? '')),
                        ];
                    }
                    $site['home']['stats_band'] = $statsBand;
                }
                if (isset($h['reviews']) && is_array($h['reviews'])) {
                    $reviews = [];
                    foreach ($h['reviews'] as $rv) {
                        $yt = $this->extractYoutubeId((string) ($rv['youtube_id'] ?? ''));
                        if ($yt === '') {
                            continue;
                        }
                        $reviews[] = [
                            'badge' => trim((string) ($rv['badge'] ?? 'Review')),
                            'tag' => trim((string) ($rv['tag'] ?? 'Verified Client')),
                            'youtube_id' => $yt,
                            'title' => trim((string) ($rv['title'] ?? '')),
                            'subtitle' => trim((string) ($rv['subtitle'] ?? '')),
                        ];
                    }
                    $site['home']['reviews'] = $reviews;
                }
                if (isset($h['faqs']) && is_array($h['faqs'])) {
                    $faqs = [];
                    foreach ($h['faqs'] as $fq) {
                        $q = trim((string) ($fq['question'] ?? ''));
                        $a = trim((string) ($fq['answer'] ?? ''));
                        if ($q !== '' && $a !== '') {
                            $faqs[] = ['question' => $q, 'answer' => $a];
                        }
                    }
                    $site['home']['faqs'] = $faqs;
                }
                $this->siteConfig->save($site);
                $this->redirectBack('home', 'Homepage sections, videos & FAQs saved.');

            case '/admin/save-category':
                $slug = preg_replace('/[^a-z0-9\-]/', '', strtolower(trim((string) ($_POST['cat_slug'] ?? ''))));
                if ($slug === '' || !isset($site['categories'][$slug])) {
                    $this->redirectBack('categories', '', 'Invalid category selected.');
                }
                $c = $_POST['cat'] ?? [];
                $existing = $site['categories'][$slug];
                $existing['enabled'] = !empty($c['enabled']);
                foreach (['nav_label', 'card_title', 'card_desc', 'card_image', 'card_alt', 'card_cta', 'title', 'h1', 'metaTitle', 'metaDescription', 'heroImage', 'introKicker', 'introTitle', 'introDesc', 'ctaTitle', 'ctaDesc', 'whatsappText'] as $f) {
                    if (isset($c[$f])) {
                        $existing[$f] = trim((string) $c[$f]);
                    }
                }
                // Subcategories / Items
                $subcats = [];
                foreach (($c['subcategories'] ?? []) as $item) {
                    $title = trim((string) ($item['title'] ?? ''));
                    if ($title === '') {
                        continue;
                    }
                    $subcats[] = [
                        'image' => trim((string) ($item['image'] ?? 'images/cat_streetwear.png')),
                        'alt' => trim((string) ($item['alt'] ?? $title)),
                        'title' => $title,
                        'desc' => trim((string) ($item['desc'] ?? '')),
                    ];
                }
                $existing['subcategories'] = $subcats;

                // Optional slider items
                if (isset($c['sliderItems']) && is_array($c['sliderItems'])) {
                    $sliders = [];
                    foreach ($c['sliderItems'] as $sl) {
                        $st = trim((string) ($sl['title'] ?? ''));
                        $si = trim((string) ($sl['image'] ?? ''));
                        if ($st !== '' && $si !== '') {
                            $sliders[] = ['image' => $si, 'title' => $st];
                        }
                    }
                    if ($sliders !== []) {
                        $existing['sliderItems'] = $sliders;
                    } else {
                        unset($existing['sliderItems']);
                    }
                }

                // Specs table rows
                $specs = [];
                foreach (($c['specs'] ?? []) as $sp) {
                    $prod = trim((string) ($sp['product'] ?? ''));
                    if ($prod === '') {
                        continue;
                    }
                    $specs[] = [
                        'product' => $prod,
                        'moq' => trim((string) ($sp['moq'] ?? '10 pcs')),
                        'leadTime' => trim((string) ($sp['leadTime'] ?? '2–3 Weeks')),
                        'customization' => trim((string) ($sp['customization'] ?? '')),
                    ];
                }
                $existing['specs'] = $specs;

                // Category FAQs
                $cFaqs = [];
                foreach (($c['faqs'] ?? []) as $fq) {
                    $q = trim((string) ($fq['question'] ?? ''));
                    $a = trim((string) ($fq['answer'] ?? ''));
                    if ($q !== '' && $a !== '') {
                        $cFaqs[] = ['question' => $q, 'answer' => $a];
                    }
                }
                $existing['faqs'] = $cFaqs;

                $site['categories'][$slug] = $existing;
                $this->siteConfig->save($site);
                $this->redirectBack('categories', "Category '{$existing['title']}' and all items saved.", '', $slug);

            case '/admin/add-category':
                $rawTitle = trim((string) ($_POST['new_title'] ?? ''));
                $slug = preg_replace('/[^a-z0-9\-]/', '-', strtolower(trim((string) ($_POST['new_slug'] ?? $rawTitle))));
                $slug = trim((string) preg_replace('/-+/', '-', $slug), '-');
                if ($rawTitle === '' || $slug === '' || isset($site['categories'][$slug])) {
                    $this->redirectBack('categories', '', 'Provide a unique category name and URL slug.');
                }
                $site['categories'][$slug] = [
                    'enabled' => true,
                    'slug' => $slug,
                    'nav_label' => $rawTitle,
                    'card_title' => $rawTitle,
                    'card_desc' => "Custom {$rawTitle} manufacturing from 10–30 pcs MOQ.",
                    'card_image' => 'images/cat_streetwear.png',
                    'card_alt' => "{$rawTitle} manufacturer Pakistan",
                    'card_cta' => "View {$rawTitle}",
                    'title' => $rawTitle,
                    'h1' => "Custom {$rawTitle} Manufacturer in Sialkot",
                    'metaTitle' => "{$rawTitle} Manufacturer Pakistan | Hassh Wears",
                    'metaDescription' => "Private label and OEM {$rawTitle} manufacturer in Sialkot, Pakistan with low MOQs.",
                    'heroImage' => 'images/cat_streetwear.png',
                    'introKicker' => "OEM Factory Sialkot • {$rawTitle}",
                    'introTitle' => "Custom {$rawTitle} Manufacturing",
                    'introDesc' => "Cut-and-sew {$rawTitle} produced in Sialkot with custom fabrics, embroidery, printing, and private label packaging.",
                    'subcategories' => [
                        ['image' => 'images/cat_streetwear.png', 'alt' => $rawTitle, 'title' => "Custom {$rawTitle}", 'desc' => 'Tailored cut-and-sew production'],
                    ],
                    'capabilities' => [
                        [
                            'title' => 'Cut & Sew & Custom Branding',
                            'paragraphs' => ["Every {$rawTitle} piece is cut, stitched, and finished in-house with your woven labels and custom packaging."],
                            'bullets' => ['Low MOQ 10–30 pcs', '7–10 Day Sample Dispatch', 'Custom Labels & Packaging'],
                            'image' => 'images/stitching2.jpg',
                            'alt' => "{$rawTitle} stitching",
                        ],
                    ],
                    'specs' => [
                        ['product' => $rawTitle, 'moq' => '10–30 pcs', 'leadTime' => '2–3 Weeks', 'customization' => 'Embroidery, Printing, Woven Labels'],
                    ],
                    'faqs' => [
                        ['question' => "What is your MOQ for {$rawTitle}?", 'answer' => 'Trial runs start from 10–30 pieces per style and color.'],
                    ],
                    'ctaTitle' => "Ready to Produce Your {$rawTitle} Line?",
                    'ctaDesc' => 'Send your tech pack or sketches for a factory quote within 12 hours.',
                    'whatsappText' => "Hi, I'm interested in {$rawTitle} manufacturing with Hassh Wears.",
                ];
                $this->siteConfig->save($site);
                $this->redirectBack('categories', "Created category '{$rawTitle}'. Accessible at /category/{$slug}.", '', $slug);

            case '/admin/delete-category':
                $slug = (string) ($_POST['cat_slug'] ?? '');
                if (isset($site['categories'][$slug])) {
                    unset($site['categories'][$slug]);
                    $this->siteConfig->save($site);
                    $this->redirectBack('categories', "Deleted category '{$slug}'.");
                }
                $this->redirectBack('categories', '', 'Category not found.');

            case '/admin/upload-image':
                if (empty($_FILES['image_file']['tmp_name'])) {
                    $this->redirectBack('media', '', 'Please select an image file to upload.');
                }
                $imagesDir = dirname(__DIR__, 2) . '/images';
                if (!is_writable($imagesDir)) {
                    $this->redirectBack('media', '', 'This server is read-only (e.g. Vercel). Upload images via Git or paste an external image URL.');
                }
                $orig = basename((string) ($_FILES['image_file']['name'] ?? 'upload.png'));
                $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
                if (!in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'svg'], true)) {
                    $this->redirectBack('media', '', 'Allowed formats: PNG, JPG, WEBP, SVG.');
                }
                $safeName = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $orig);
                $dest = $imagesDir . '/' . $safeName;
                if (move_uploaded_file((string) $_FILES['image_file']['tmp_name'], $dest)) {
                    $this->redirectBack('media', "Uploaded images/{$safeName}.");
                }
                $this->redirectBack('media', '', 'Image upload failed.');

            case '/admin/import':
                if (empty($_FILES['json_file']['tmp_name'])) {
                    $this->redirectBack('theme', '', 'Select a valid site.json file.');
                }
                $raw = file_get_contents((string) $_FILES['json_file']['tmp_name']);
                $decoded = is_string($raw) ? json_decode($raw, true) : null;
                if (!is_array($decoded) || !isset($decoded['theme'], $decoded['categories'])) {
                    $this->redirectBack('theme', '', 'Invalid site.json format.');
                }
                $this->siteConfig->save($decoded);
                $this->redirectBack('theme', 'Imported site.json configuration successfully.');

            case '/admin/reset':
                $this->siteConfig->resetToSeed();
                $this->redirectBack('theme', 'Reset live configuration back to default data/site.json.');
        }

        $this->redirectBack($tab, '', 'Unknown admin action.', $catSlug);
    }

    private function extractYoutubeId(string $input): string
    {
        $input = trim($input);
        if (preg_match('~(?:youtube\.com/(?:shorts/|watch\?v=|embed/)|youtu\.be/)([A-Za-z0-9_-]{6,})~', $input, $m)) {
            return $m[1];
        }
        return preg_replace('/[^A-Za-z0-9_-]/', '', $input);
    }

    /** @return list<string> */
    private function listImages(): array
    {
        $dir = dirname(__DIR__, 2) . '/images';
        if (!is_dir($dir)) {
            return [];
        }
        $files = scandir($dir) ?: [];
        $out = [];
        foreach ($files as $f) {
            if ($f !== '.' && $f !== '..' && preg_match('/\.(png|jpe?g|webp|svg)$/i', $f)) {
                $out[] = 'images/' . $f;
            }
        }
        sort($out);
        return $out;
    }

    /** @return list<array<string, mixed>> */
    private function loadRfqs(): array
    {
        return method_exists($this->rfqRepository, 'all') ? $this->rfqRepository->all() : [];
    }

    private function isAuthenticated(): bool
    {
        return !empty($_SESSION['hw_admin_auth']);
    }

    private function requireAuth(): void
    {
        if (!$this->isAuthenticated()) {
            header('Location: /admin');
            exit;
        }
    }

    private function csrfToken(): string
    {
        return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
    }

    private function redirectBack(string $tab, string $success = '', string $error = '', string $cat = ''): never
    {
        if ($success !== '') {
            $_SESSION['admin_flash_success'] = $success;
        }
        if ($error !== '') {
            $_SESSION['admin_flash_error'] = $error;
        }
        $qs = 'tab=' . urlencode($tab) . ($cat !== '' ? '&cat=' . urlencode($cat) : '');
        header('Location: /admin?' . $qs);
        exit;
    }
}
