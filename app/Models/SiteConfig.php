<?php
declare(strict_types=1);

namespace App\Models;

use RuntimeException;

final class SiteConfig
{
    private string $seedFile;
    private string $liveFile;

    public function __construct(string $storagePath, ?string $seedFile = null)
    {
        $this->seedFile = $seedFile ?? dirname(__DIR__, 2) . '/data/site.json';
        $this->liveFile = rtrim($storagePath, '/') . '/site.json';
    }

    /** @return array<string, mixed> */
    public function load(): array
    {
        $seed = $this->readJson($this->seedFile) ?? [];
        $live = $this->readJson($this->liveFile);
        if ($live === null) {
            return $seed;
        }
        return array_replace($seed, $live);
    }

    /** @param array<string, mixed> $data */
    public function save(array $data): void
    {
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            throw new RuntimeException('Failed to encode site configuration.');
        }

        $liveDir = dirname($this->liveFile);
        if (!is_dir($liveDir) && !mkdir($liveDir, 0755, true) && !is_dir($liveDir)) {
            throw new RuntimeException('Storage directory could not be created.');
        }
        if (file_put_contents($this->liveFile, $json, LOCK_EX) === false) {
            throw new RuntimeException('Could not write live configuration.');
        }

        // Also update tracked data/site.json when running on a writable filesystem (local/VPS).
        if (is_writable($this->seedFile) || (!file_exists($this->seedFile) && is_writable(dirname($this->seedFile)))) {
            @file_put_contents($this->seedFile, $json, LOCK_EX);
        }
    }

    public function resetToSeed(): void
    {
        if (is_file($this->liveFile)) {
            @unlink($this->liveFile);
        }
    }

    public function isReadOnlyHost(): bool
    {
        return (bool) getenv('VERCEL') || !is_writable($this->seedFile);
    }

    /** @return ?array<string, mixed> */
    public function getCategory(string $slug): ?array
    {
        $config = $this->load();
        $cat = $config['categories'][$slug] ?? null;
        return is_array($cat) ? $cat : null;
    }

    /** @return ?array<string, mixed> */
    private function readJson(string $path): ?array
    {
        if (!is_file($path)) {
            return null;
        }
        $raw = file_get_contents($path);
        if ($raw === false || trim($raw) === '') {
            return null;
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : null;
    }
}
