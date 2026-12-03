<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\RfqRepository;
use App\Models\SiteContentRepository;
use App\Services\RfqMailer;

final class PageController
{
    public function __construct(
        private RfqRepository $repository,
        private RfqMailer $mailer,
        private SiteContentRepository $contentRepository,
    ) {
    }

    public function show(string $page): void
    {
        $csrfToken = $this->csrfToken();
        $successMessage = $_SESSION['flash_success'] ?? '';
        $errorMessage = $_SESSION['flash_error'] ?? '';
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $content = $this->contentRepository->getAll();
        $site = $content['site'] ?? [];

        if ($page === 'category') {
            $slug = $this->cleanSlug((string) ($_GET['slug'] ?? ''));
            $category = $this->contentRepository->findCategory($slug);
            if ($category === null) {
                http_response_code(404);
                echo 'Category not found.';
                return;
            }
            $categoryData = $category;
            require __DIR__ . '/../Views/partials/category-page.php';
            return;
        }

        if (in_array($page, ['street-wear', 'fashion-wear', 'sports-wear', 'work-wear'], true)) {
            $category = $this->contentRepository->findCategory($page);
            if ($category !== null) {
                $categoryData = $category;
                require __DIR__ . '/../Views/partials/category-page.php';
                return;
            }
        }

        require __DIR__ . '/../Views/pages/' . $page . '.php';
    }

    public function submitRfq(): void
    {
        if (!hash_equals($this->csrfToken(), (string) ($_POST['csrf_token'] ?? ''))) {
            $this->redirectWithError('Your form session expired. Please try again.');
        }

        if (trim((string) ($_POST['website'] ?? '')) !== '') {
            $this->redirectWithError('Your submission could not be accepted.');
        }
        if (!$this->withinRateLimit()) {
            $this->redirectWithError('Too many requests. Please wait an hour before trying again.');
        }

        $content = $this->contentRepository->getAll();
        $allowedCategories = ['casualwear'];
        foreach ($content['categories'] ?? [] as $cat) {
            if (!empty($cat['rfq_key'])) {
                $allowedCategories[] = (string) $cat['rfq_key'];
            }
            if (!empty($cat['slug'])) {
                $allowedCategories[] = (string) $cat['slug'];
            }
        }

        $category = (string) ($_POST['category'] ?? '');
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 10, 'max_range' => 100000]]);
        $rfq = [
            'name' => $this->cleanField($_POST['name'] ?? '', 100),
            'email' => $this->cleanField($_POST['email'] ?? '', 254),
            'phone' => $this->cleanField($_POST['phone'] ?? '', 40),
            'category' => in_array($category, $allowedCategories, true) ? $category : '',
            'quantity' => $quantity ?: null,
            'details' => $this->cleanField($_POST['details'] ?? '', 3000),
        ];

        if ($rfq['name'] === '' || !filter_var($rfq['email'], FILTER_VALIDATE_EMAIL) || $rfq['details'] === '' || $rfq['category'] === '' || $rfq['quantity'] === null) {
            $this->redirectWithError('Please complete all required RFQ fields with a valid quantity of at least 10 pieces.');
        }

        try {
            $this->repository->create($rfq);
            try {
                $this->mailer->send($rfq);
            } catch (\Throwable $exception) {
                error_log('RFQ email failed after storage: ' . $exception->getMessage());
            }
            $_SESSION['flash_success'] = "Thank you, {$rfq['name']}! Your RFQ has been received. Our sales team will contact you within 12 hours.";
        } catch (\Throwable $exception) {
            error_log('RFQ submission failed: ' . $exception->getMessage());
            $_SESSION['flash_error'] = 'We could not submit your RFQ right now. Please try again or contact us on WhatsApp.';
        }

        header('Location: ./#rfq');
        exit;
    }

    private function csrfToken(): string
    {
        return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
    }

    private function redirectWithError(string $message): never
    {
        $_SESSION['flash_error'] = $message;
        header('Location: ./#rfq');
        exit;
    }

    private function cleanField(mixed $value, int $maximumLength): string
    {
        $value = trim((string) $value);
        return function_exists('mb_substr') ? mb_substr($value, 0, $maximumLength) : substr($value, 0, $maximumLength);
    }

    private function cleanSlug(string $slug): string
    {
        return preg_replace('/[^a-z0-9\-]/', '', strtolower(trim($slug))) ?? '';
    }

    private function withinRateLimit(): bool
    {
        $now = time();
        $attempts = array_filter($_SESSION['rfq_attempts'] ?? [], static fn (int $time): bool => $time > $now - 3600);
        if (count($attempts) >= 5) {
            $_SESSION['rfq_attempts'] = $attempts;
            return false;
        }
        $attempts[] = $now;
        $_SESSION['rfq_attempts'] = $attempts;
        return true;
    }
}
