<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\RfqRepository;
use App\Models\SiteContentRepository;

final class AdminController
{
    /** @param array<string, mixed> $config */
    public function __construct(
        private RfqRepository $rfqRepository,
        private SiteContentRepository $contentRepository,
        private array $config,
    ) {
    }

    public function handle(string $path): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        if ($path === '/admin/login') {
            if ($method === 'POST') {
                $this->login();
                return;
            }
            $this->showLogin();
            return;
        }

        if ($path === '/admin/logout' && $method === 'POST') {
            $this->verifyCsrf();
            unset($_SESSION['admin_authenticated'], $_SESSION['admin_username']);
            session_regenerate_id(true);
            $this->redirect('/admin/login', 'You have been signed out.');
        }

        $this->requireAuth();

        if ($method === 'GET') {
            if ($path === '/admin/rfq-export') {
                $this->exportRfqsCsv();
                return;
            }
            if ($path === '/admin/content-export') {
                $this->exportContentJson();
                return;
            }
            $this->dashboard();
            return;
        }

        if ($method === 'POST') {
            $this->verifyCsrf();
            match ($path) {
                '/admin/save-settings' => $this->saveSettings(),
                '/admin/save-about-stats' => $this->saveAboutAndStats(),
                '/admin/save-slide' => $this->saveSlide(),
                '/admin/delete-slide' => $this->deleteListItem('hero_slides', 'hero'),
                '/admin/save-category' => $this->saveCategory(),
                '/admin/delete-category' => $this->deleteListItem('categories', 'categories'),
                '/admin/save-service' => $this->saveService(),
                '/admin/delete-service' => $this->deleteListItem('services', 'services'),
                '/admin/save-process' => $this->saveProcessStep(),
                '/admin/delete-process' => $this->deleteListItem('process_steps', 'process'),
                '/admin/save-fabric' => $this->saveFabric(),
                '/admin/delete-fabric' => $this->deleteListItem('fabrics', 'fabrics'),
                '/admin/save-why-faqs' => $this->saveWhyAndFaqs(),
                '/admin/save-legal' => $this->saveLegal(),
                '/admin/rfq-status' => $this->updateRfqStatus(),
                '/admin/rfq-delete' => $this->deleteRfq(),
                '/admin/upload-image' => $this->uploadImage(),
                '/admin/content-import' => $this->importContentJson(),
                '/admin/reset-defaults' => $this->resetDefaults(),
                default => $this->redirect('/admin', null, 'Unknown admin action.'),
            };
            return;
        }

        http_response_code(405);
        echo 'Method not allowed.';
    }

    private function showLogin(): void
    {
        if ($this->isAuthenticated()) {
            $this->redirect('/admin');
        }
        $csrfToken = $this->csrfToken();
        $isConfigured = $this->isAdminConfigured();
        $flashSuccess = $_SESSION['admin_flash_success'] ?? '';
        $flashError = $_SESSION['admin_flash_error'] ?? '';
        unset($_SESSION['admin_flash_success'], $_SESSION['admin_flash_error']);
        require __DIR__ . '/../Views/admin/login.php';
    }

    private function login(): void
    {
        if (!hash_equals($this->csrfToken(), (string) ($_POST['csrf_token'] ?? ''))) {
            $this->redirect('/admin/login', null, 'Your session expired. Please try again.');
        }

        if (!$this->isAdminConfigured()) {
            $this->redirect('/admin/login', null, 'Admin credentials are not configured in .env or environment variables.');
        }

        if (!$this->withinLoginRateLimit()) {
            $this->redirect('/admin/login', null, 'Too many failed login attempts. Please wait 15 minutes.');
        }

        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $expectedUser = (string) ($this->config['admin']['username'] ?? 'admin');
        $passwordHash = (string) ($this->config['admin']['password_hash'] ?? '');
        $plainPassword = (string) ($this->config['admin']['password'] ?? '');

        $userMatch = hash_equals($expectedUser, $username);
        $passMatch = false;
        if ($passwordHash !== '') {
            $passMatch = password_verify($password, $passwordHash);
        } elseif ($plainPassword !== '') {
            $passMatch = hash_equals($plainPassword, $password);
        }

        if (!$userMatch || !$passMatch) {
            $this->recordLoginFailure();
            $this->redirect('/admin/login', null, 'Invalid username or password.');
        }

        unset($_SESSION['admin_login_failures']);
        session_regenerate_id(true);
        $_SESSION['admin_authenticated'] = true;
        $_SESSION['admin_username'] = $expectedUser;
        $this->redirect('/admin');
    }

    private function dashboard(): void
    {
        $tab = (string) ($_GET['tab'] ?? 'dashboard');
        $validTabs = ['dashboard', 'rfqs', 'settings', 'hero', 'about', 'categories', 'services', 'process', 'fabrics', 'why_faqs', 'media', 'legal'];
        if (!in_array($tab, $validTabs, true)) {
            $tab = 'dashboard';
        }

        $content = $this->contentRepository->getAll();
        $rfqs = $this->rfqRepository->all();
        $images = $this->contentRepository->listImages();
        $isReadOnlyFallback = $this->contentRepository->isReadOnlyFallback();
        $csrfToken = $this->csrfToken();
        $adminUser = (string) ($_SESSION['admin_username'] ?? 'admin');
        $flashSuccess = $_SESSION['admin_flash_success'] ?? '';
        $flashError = $_SESSION['admin_flash_error'] ?? '';
        unset($_SESSION['admin_flash_success'], $_SESSION['admin_flash_error']);

        $editIndex = isset($_GET['edit']) ? (int) $_GET['edit'] : -1;

        require __DIR__ . '/../Views/admin/dashboard.php';
    }

    private function saveSettings(): void
    {
        $content = $this->contentRepository->getAll();
        $site = $content['site'] ?? [];
        $fields = [
            'brand_name', 'brand_tagline', 'topbar_note', 'address', 'phone',
            'whatsapp', 'email', 'header_cta_text', 'footer_desc', 'copyright',
            'facebook_url', 'instagram_url', 'tiktok_url', 'linkedin_url',
            'cta_band_title', 'cta_band_desc',
        ];
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                $site[$field] = trim((string) $_POST[$field]);
            }
        }
        $site['whatsapp'] = preg_replace('/\D+/', '', (string) ($site['whatsapp'] ?? '')) ?: '923480074374';
        $content['site'] = $site;
        $this->contentRepository->saveAll($content);
        $this->redirect('/admin?tab=settings', 'Site settings saved.');
    }

    private function saveAboutAndStats(): void
    {
        $content = $this->contentRepository->getAll();
        $about = $content['about'] ?? [];
        foreach (['kicker', 'title', 'paragraph_1', 'paragraph_2', 'image', 'image_alt', 'stat_1_value', 'stat_1_label', 'stat_2_value', 'stat_2_label', 'cta_label'] as $field) {
            $about[$field] = trim((string) ($_POST[$field] ?? ($about[$field] ?? '')));
        }
        $about['checks'] = $this->splitLines((string) ($_POST['checks_lines'] ?? ''));
        $content['about'] = $about;

        $statValues = $_POST['stat_value'] ?? [];
        $statLabels = $_POST['stat_label'] ?? [];
        $stats = [];
        if (is_array($statValues) && is_array($statLabels)) {
            foreach ($statValues as $i => $val) {
                $v = trim((string) $val);
                $l = trim((string) ($statLabels[$i] ?? ''));
                if ($v !== '' || $l !== '') {
                    $stats[] = ['value' => $v, 'label' => $l];
                }
            }
        }
        if ($stats !== []) {
            $content['stats_band'] = $stats;
        }

        $this->contentRepository->saveAll($content);
        $this->redirect('/admin?tab=about', 'About section and factory stats updated.');
    }

    private function saveSlide(): void
    {
        $content = $this->contentRepository->getAll();
        $slides = $content['hero_slides'] ?? [];
        $index = isset($_POST['index']) && $_POST['index'] !== '' ? (int) $_POST['index'] : -1;

        $slide = [
            'eyebrow' => trim((string) ($_POST['eyebrow'] ?? '')),
            'title' => trim((string) ($_POST['title'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'primary_cta_label' => trim((string) ($_POST['primary_cta_label'] ?? 'Get A Quote')),
            'primary_cta_url' => trim((string) ($_POST['primary_cta_url'] ?? '#rfq')),
            'secondary_cta_label' => trim((string) ($_POST['secondary_cta_label'] ?? '')),
            'secondary_cta_url' => trim((string) ($_POST['secondary_cta_url'] ?? '')),
            'bg_image' => trim((string) ($_POST['bg_image'] ?? 'images/stitching2.jpg')),
            'main_image' => trim((string) ($_POST['main_image'] ?? 'images/cat_streetwear.png')),
            'main_image_alt' => trim((string) ($_POST['main_image_alt'] ?? '')),
            'side_image' => trim((string) ($_POST['side_image'] ?? 'images/embroidery.png')),
            'side_image_alt' => trim((string) ($_POST['side_image_alt'] ?? '')),
            'points' => $this->splitLines((string) ($_POST['points_lines'] ?? '')),
        ];

        if ($slide['title'] === '') {
            $this->redirect('/admin?tab=hero', null, 'Slide title is required.');
        }

        if ($index >= 0 && isset($slides[$index])) {
            $slides[$index] = $slide;
        } else {
            $slides[] = $slide;
        }

        $content['hero_slides'] = array_values($slides);
        $this->contentRepository->saveAll($content);
        $this->redirect('/admin?tab=hero', 'Hero slide saved.');
    }

    private function saveCategory(): void
    {
        $content = $this->contentRepository->getAll();
        $categories = $content['categories'] ?? [];
        $index = isset($_POST['index']) && $_POST['index'] !== '' ? (int) $_POST['index'] : -1;

        $title = trim((string) ($_POST['title'] ?? ''));
        $rawSlug = trim((string) ($_POST['slug'] ?? ''));
        $slug = preg_replace('/[^a-z0-9\-]/', '', strtolower(str_replace(' ', '-', $rawSlug !== '' ? $rawSlug : $title))) ?? '';
        if ($title === '' || $slug === '') {
            $this->redirect('/admin?tab=categories', null, 'Category title and slug are required.');
        }

        $existing = ($index >= 0 && isset($categories[$index])) ? $categories[$index] : [];

        $subcategories = [];
        $subTitles = $_POST['sub_title'] ?? [];
        $subDescs = $_POST['sub_desc'] ?? [];
        $subImages = $_POST['sub_image'] ?? [];
        if (is_array($subTitles)) {
            foreach ($subTitles as $i => $subTitle) {
                $t = trim((string) $subTitle);
                if ($t === '') {
                    continue;
                }
                $subcategories[] = [
                    'title' => $t,
                    'desc' => trim((string) ($subDescs[$i] ?? '')),
                    'image' => trim((string) ($subImages[$i] ?? 'images/cat_streetwear.png')),
                    'alt' => $t,
                ];
            }
        }

        $specs = [];
        $specProducts = $_POST['spec_product'] ?? [];
        $specMoqs = $_POST['spec_moq'] ?? [];
        $specLeads = $_POST['spec_lead'] ?? [];
        $specCustoms = $_POST['spec_custom'] ?? [];
        if (is_array($specProducts)) {
            foreach ($specProducts as $i => $prod) {
                $p = trim((string) $prod);
                if ($p === '') {
                    continue;
                }
                $specs[] = [
                    'product' => $p,
                    'moq' => trim((string) ($specMoqs[$i] ?? '10 pcs')),
                    'leadTime' => trim((string) ($specLeads[$i] ?? '3–4 Weeks')),
                    'customization' => trim((string) ($specCustoms[$i] ?? '')),
                ];
            }
        }

        $capabilities = [];
        $capTitles = $_POST['cap_title'] ?? [];
        $capDescs = $_POST['cap_desc'] ?? [];
        $capBullets = $_POST['cap_bullets'] ?? [];
        $capImages = $_POST['cap_image'] ?? [];
        if (is_array($capTitles)) {
            foreach ($capTitles as $i => $capTitle) {
                $ct = trim((string) $capTitle);
                if ($ct === '') {
                    continue;
                }
                $paragraphs = $this->splitLines((string) ($capDescs[$i] ?? ''));
                $capabilities[] = [
                    'title' => $ct,
                    'paragraphs' => $paragraphs,
                    'bullets' => $this->splitLines((string) ($capBullets[$i] ?? '')),
                    'image' => trim((string) ($capImages[$i] ?? 'images/sourcing.jpg')),
                    'alt' => $ct,
                ];
            }
        }

        $faqs = [];
        $faqQuestions = $_POST['cat_faq_q'] ?? [];
        $faqAnswers = $_POST['cat_faq_a'] ?? [];
        if (is_array($faqQuestions)) {
            foreach ($faqQuestions as $i => $q) {
                $qt = trim((string) $q);
                $at = trim((string) ($faqAnswers[$i] ?? ''));
                if ($qt !== '' && $at !== '') {
                    $faqs[] = ['question' => $qt, 'answer' => $at];
                }
            }
        }

        $sliderItems = [];
        $slideTitles = $_POST['cat_slide_title'] ?? [];
        $slideImages = $_POST['cat_slide_image'] ?? [];
        if (is_array($slideTitles)) {
            foreach ($slideTitles as $i => $st) {
                $stt = trim((string) $st);
                if ($stt !== '') {
                    $sliderItems[] = [
                        'title' => $stt,
                        'image' => trim((string) ($slideImages[$i] ?? 'images/cat_streetwear.png')),
                    ];
                }
            }
        }

        $rfqKey = trim((string) ($_POST['rfq_key'] ?? ''));
        if ($rfqKey === '') {
            $rfqKey = str_replace('-', '', $slug);
        }

        $category = [
            'slug' => $slug,
            'rfq_key' => $rfqKey,
            'title' => $title,
            'short_description' => trim((string) ($_POST['short_description'] ?? '')),
            'image' => trim((string) ($_POST['image'] ?? 'images/cat_streetwear.png')),
            'meta_description' => trim((string) ($_POST['meta_description'] ?? '')),
            'intro_kicker' => trim((string) ($_POST['intro_kicker'] ?? '')),
            'intro_title' => trim((string) ($_POST['intro_title'] ?? $title)),
            'intro_desc' => trim((string) ($_POST['intro_desc'] ?? '')),
            'cta_title' => trim((string) ($_POST['cta_title'] ?? '')),
            'cta_desc' => trim((string) ($_POST['cta_desc'] ?? '')),
            'whatsapp_text' => trim((string) ($_POST['whatsapp_text'] ?? "Hi, I'm interested in {$title} manufacturing with Hassh Wears.")),
            'subcategories' => $subcategories ?: ($existing['subcategories'] ?? []),
            'slider_items' => $sliderItems,
            'capabilities' => $capabilities,
            'specs' => $specs,
            'faqs' => $faqs,
        ];

        if ($index >= 0 && isset($categories[$index])) {
            $categories[$index] = $category;
        } else {
            $categories[] = $category;
        }

        $content['categories'] = array_values($categories);
        $this->contentRepository->saveAll($content);
        $this->redirect('/admin?tab=categories', "Category \"{$title}\" saved.");
    }

    private function saveService(): void
    {
        $content = $this->contentRepository->getAll();
        $services = $content['services'] ?? [];
        $index = isset($_POST['index']) && $_POST['index'] !== '' ? (int) $_POST['index'] : -1;

        $service = [
            'title' => trim((string) ($_POST['title'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'image' => trim((string) ($_POST['image'] ?? 'images/embroidery.png')),
            'alt' => trim((string) ($_POST['alt'] ?? $_POST['title'] ?? '')),
            'link_label' => trim((string) ($_POST['link_label'] ?? 'Learn more')),
            'link_url' => trim((string) ($_POST['link_url'] ?? '#rfq')),
        ];
        if ($service['title'] === '') {
            $this->redirect('/admin?tab=services', null, 'Service title is required.');
        }

        if ($index >= 0 && isset($services[$index])) {
            $services[$index] = $service;
        } else {
            $services[] = $service;
        }

        $content['services'] = array_values($services);
        $this->contentRepository->saveAll($content);
        $this->redirect('/admin?tab=services', 'Customization service saved.');
    }

    private function saveProcessStep(): void
    {
        $content = $this->contentRepository->getAll();
        $steps = $content['process_steps'] ?? [];
        $index = isset($_POST['index']) && $_POST['index'] !== '' ? (int) $_POST['index'] : -1;

        $step = [
            'step_number' => trim((string) ($_POST['step_number'] ?? sprintf('%02d', count($steps) + 1))),
            'title' => trim((string) ($_POST['title'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'image' => trim((string) ($_POST['image'] ?? 'images/order_trigger.jpg')),
            'alt' => trim((string) ($_POST['alt'] ?? $_POST['title'] ?? '')),
        ];
        if ($step['title'] === '') {
            $this->redirect('/admin?tab=process', null, 'Step title is required.');
        }

        if ($index >= 0 && isset($steps[$index])) {
            $steps[$index] = $step;
        } else {
            $steps[] = $step;
        }

        $content['process_steps'] = array_values($steps);
        $this->contentRepository->saveAll($content);
        $this->redirect('/admin?tab=process', 'Production step saved.');
    }

    private function saveFabric(): void
    {
        $content = $this->contentRepository->getAll();
        $fabrics = $content['fabrics'] ?? [];
        $index = isset($_POST['index']) && $_POST['index'] !== '' ? (int) $_POST['index'] : -1;

        $fabric = [
            'weight' => trim((string) ($_POST['weight'] ?? '')),
            'title' => trim((string) ($_POST['title'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'composition' => trim((string) ($_POST['composition'] ?? '')),
            'spec_label' => trim((string) ($_POST['spec_label'] ?? 'Finishes')),
            'spec_value' => trim((string) ($_POST['spec_value'] ?? '')),
            'primary_use' => trim((string) ($_POST['primary_use'] ?? '')),
        ];
        if ($fabric['title'] === '') {
            $this->redirect('/admin?tab=fabrics', null, 'Fabric title is required.');
        }

        if ($index >= 0 && isset($fabrics[$index])) {
            $fabrics[$index] = $fabric;
        } else {
            $fabrics[] = $fabric;
        }

        $content['fabrics'] = array_values($fabrics);
        $this->contentRepository->saveAll($content);
        $this->redirect('/admin?tab=fabrics', 'Fabric specification saved.');
    }

    private function saveWhyAndFaqs(): void
    {
        $content = $this->contentRepository->getAll();
        $why = $content['why_choose'] ?? [];
        $why['kicker'] = trim((string) ($_POST['why_kicker'] ?? ''));
        $why['title'] = trim((string) ($_POST['why_title'] ?? ''));
        $why['description'] = trim((string) ($_POST['why_description'] ?? ''));
        $why['image'] = trim((string) ($_POST['why_image'] ?? 'images/finishing.jpg'));
        $why['image_alt'] = trim((string) ($_POST['why_image_alt'] ?? ''));

        $pillars = [];
        $pTitles = $_POST['pillar_title'] ?? [];
        $pDescs = $_POST['pillar_desc'] ?? [];
        if (is_array($pTitles)) {
            foreach ($pTitles as $i => $pt) {
                $t = trim((string) $pt);
                if ($t !== '') {
                    $pillars[] = ['title' => $t, 'description' => trim((string) ($pDescs[$i] ?? ''))];
                }
            }
        }
        $why['pillars'] = $pillars;
        $content['why_choose'] = $why;

        $faqs = [];
        $faqQs = $_POST['faq_question'] ?? [];
        $faqAs = $_POST['faq_answer'] ?? [];
        if (is_array($faqQs)) {
            foreach ($faqQs as $i => $q) {
                $qt = trim((string) $q);
                $at = trim((string) ($faqAs[$i] ?? ''));
                if ($qt !== '' && $at !== '') {
                    $faqs[] = ['question' => $qt, 'answer' => $at];
                }
            }
        }
        $content['faqs'] = $faqs;

        $this->contentRepository->saveAll($content);
        $this->redirect('/admin?tab=why_faqs', 'Why Choose Us pillars and FAQs updated.');
    }

    private function saveLegal(): void
    {
        $content = $this->contentRepository->getAll();
        $legal = $content['legal'] ?? [];
        foreach (['privacy-policy', 'terms-of-service'] as $slug) {
            $headings = $_POST[$slug . '_heading'] ?? [];
            $bodies = $_POST[$slug . '_body'] ?? [];
            $sections = [];
            if (is_array($headings)) {
                foreach ($headings as $i => $h) {
                    $ht = trim((string) $h);
                    $bt = trim((string) ($bodies[$i] ?? ''));
                    if ($ht !== '' || $bt !== '') {
                        $sections[] = ['heading' => $ht, 'body' => $bt];
                    }
                }
            }
            $legal[$slug] = [
                'title' => trim((string) ($_POST[$slug . '_title'] ?? $slug)),
                'intro' => trim((string) ($_POST[$slug . '_intro'] ?? '')),
                'sections' => $sections,
            ];
        }
        $content['legal'] = $legal;
        $this->contentRepository->saveAll($content);
        $this->redirect('/admin?tab=legal', 'Legal pages updated.');
    }

    private function deleteListItem(string $key, string $tab): void
    {
        $index = isset($_POST['index']) ? (int) $_POST['index'] : -1;
        $content = $this->contentRepository->getAll();
        if (isset($content[$key]) && is_array($content[$key]) && isset($content[$key][$index])) {
            array_splice($content[$key], $index, 1);
            $content[$key] = array_values($content[$key]);
            $this->contentRepository->saveAll($content);
            $this->redirect('/admin?tab=' . $tab, 'Item removed.');
        }
        $this->redirect('/admin?tab=' . $tab, null, 'Item not found.');
    }

    private function updateRfqStatus(): void
    {
        $id = trim((string) ($_POST['id'] ?? ''));
        $status = trim((string) ($_POST['status'] ?? 'new'));
        if ($id === '') {
            $this->redirect('/admin?tab=rfqs', null, 'Missing RFQ ID.');
        }
        $this->rfqRepository->updateStatus($id, $status);
        $this->redirect('/admin?tab=rfqs', 'RFQ status updated.');
    }

    private function deleteRfq(): void
    {
        $id = trim((string) ($_POST['id'] ?? ''));
        if ($id !== '') {
            $this->rfqRepository->delete($id);
        }
        $this->redirect('/admin?tab=rfqs', 'RFQ entry deleted.');
    }

    private function exportRfqsCsv(): void
    {
        $rfqs = $this->rfqRepository->all();
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="hassh-wears-rfqs-' . gmdate('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        if ($out !== false) {
            fputcsv($out, ['ID', 'Date (UTC)', 'Status', 'Name', 'Email', 'Phone', 'Category', 'Quantity', 'Details']);
            foreach ($rfqs as $row) {
                fputcsv($out, [
                    $row['id'] ?? '',
                    $row['created_at'] ?? '',
                    $row['status'] ?? 'new',
                    $row['name'] ?? '',
                    $row['email'] ?? '',
                    $row['phone'] ?? '',
                    $row['category'] ?? '',
                    $row['quantity'] ?? '',
                    $row['details'] ?? '',
                ]);
            }
            fclose($out);
        }
        exit;
    }

    private function exportContentJson(): void
    {
        $content = $this->contentRepository->getAll();
        header('Content-Type: application/json; charset=UTF-8');
        header('Content-Disposition: attachment; filename="site_content-' . gmdate('Y-m-d') . '.json"');
        echo json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function importContentJson(): void
    {
        $file = $_FILES['content_json'] ?? null;
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $this->redirect('/admin?tab=settings', null, 'Please choose a valid JSON file.');
        }
        $raw = file_get_contents((string) $file['tmp_name']);
        $decoded = is_string($raw) ? json_decode($raw, true) : null;
        if (!is_array($decoded) || !isset($decoded['site'], $decoded['categories'])) {
            $this->redirect('/admin?tab=settings', null, 'Invalid site_content JSON structure.');
        }
        $this->contentRepository->saveAll($decoded);
        $this->redirect('/admin?tab=settings', 'Site content imported.');
    }

    private function resetDefaults(): void
    {
        $this->contentRepository->resetToDefaults();
        $this->redirect('/admin?tab=settings', 'Site content reset to factory defaults.');
    }

    private function uploadImage(): void
    {
        if ($this->contentRepository->isReadOnlyFallback()) {
            $this->redirect('/admin?tab=media', null, 'Direct image uploads are disabled on Vercel read-only deployments. Upload images locally and push to Git.');
        }

        $file = $_FILES['image_file'] ?? null;
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $this->redirect('/admin?tab=media', null, 'Please select an image file to upload.');
        }

        if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
            $this->redirect('/admin?tab=media', null, 'Image must be 5 MB or smaller.');
        }

        $tmpPath = (string) $file['tmp_name'];
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmpPath);
        $allowedMimes = [
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
            'image/webp' => 'webp',
        ];
        if (!isset($allowedMimes[$mime])) {
            $this->redirect('/admin?tab=media', null, 'Only PNG, JPG, and WEBP images are supported.');
        }

        $baseName = pathinfo((string) ($file['name'] ?? 'upload'), PATHINFO_FILENAME);
        $safeBase = trim(preg_replace('/[^a-z0-9\-_]+/i', '-', $baseName) ?? '', '-_');
        if ($safeBase === '') {
            $safeBase = 'asset';
        }
        $targetDir = rtrim((string) $this->config['images_dir'], '/') . '/uploads';
        if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            $this->redirect('/admin?tab=media', null, 'Upload folder could not be created.');
        }

        $filename = strtolower($safeBase) . '-' . substr(bin2hex(random_bytes(3)), 0, 6) . '.' . $allowedMimes[$mime];
        $destination = $targetDir . '/' . $filename;
        if (!move_uploaded_file($tmpPath, $destination)) {
            $this->redirect('/admin?tab=media', null, 'Failed to store uploaded image.');
        }

        $this->redirect('/admin?tab=media', 'Uploaded images/uploads/' . $filename);
    }

    /** @return list<string> */
    private function splitLines(string $raw): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        return array_values(array_filter(array_map('trim', $lines), static fn (string $line): bool => $line !== ''));
    }

    private function isAuthenticated(): bool
    {
        return !empty($_SESSION['admin_authenticated']) && $_SESSION['admin_authenticated'] === true;
    }

    private function isAdminConfigured(): bool
    {
        return ((string) ($this->config['admin']['password_hash'] ?? '')) !== ''
            || ((string) ($this->config['admin']['password'] ?? '')) !== '';
    }

    private function requireAuth(): void
    {
        if (!$this->isAuthenticated()) {
            $this->redirect('/admin/login');
        }
    }

    private function csrfToken(): string
    {
        return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
    }

    private function verifyCsrf(): void
    {
        if (!hash_equals($this->csrfToken(), (string) ($_POST['csrf_token'] ?? ''))) {
            $this->redirect('/admin', null, 'Your admin session token expired. Please try again.');
        }
    }

    private function withinLoginRateLimit(): bool
    {
        $now = time();
        $failures = array_filter($_SESSION['admin_login_failures'] ?? [], static fn (int $t): bool => $t > $now - 900);
        $_SESSION['admin_login_failures'] = $failures;
        return count($failures) < 5;
    }

    private function recordLoginFailure(): void
    {
        $failures = $_SESSION['admin_login_failures'] ?? [];
        $failures[] = time();
        $_SESSION['admin_login_failures'] = $failures;
    }

    private function redirect(string $location, ?string $success = null, ?string $error = null): never
    {
        if ($success !== null) {
            $_SESSION['admin_flash_success'] = $success;
        }
        if ($error !== null) {
            $_SESSION['admin_flash_error'] = $error;
        }
        header('Location: ' . $location);
        exit;
    }
}
