<?php
declare(strict_types=1);

namespace App\Models;

use RuntimeException;

final class SiteContentRepository
{
    /** @var array<string, mixed>|null */
    private ?array $cache = null;

    public function __construct(
        private string $dataPath,
        private string $fallbackStoragePath,
        private string $defaultConfigPath,
        private string $imagesDir,
    ) {
    }

    /** @return array<string, mixed> */
    public function getAll(): array
    {
        if ($this->cache !== null) {
            return $this->cache;
        }

        $defaults = $this->defaults();
        $activeFile = $this->resolveReadablePath();

        if ($activeFile !== null) {
            $raw = file_get_contents($activeFile);
            if ($raw !== false && trim($raw) !== '') {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    $this->cache = $this->mergeDefaults($defaults, $decoded);
                    return $this->cache;
                }
            }
        }

        $this->cache = $defaults;
        return $this->cache;
    }

    /** @param array<string, mixed> $content */
    public function saveAll(array $content): void
    {
        $target = $this->resolveWritablePath();
        $dir = dirname($target);
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw new RuntimeException('Content directory could not be created.');
        }

        $encoded = json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $temp = $target . '.tmp';
        if (file_put_contents($temp, $encoded, LOCK_EX) === false || !rename($temp, $target)) {
            throw new RuntimeException('Failed to write site content.');
        }
        $this->cache = $content;
    }

    public function resetToDefaults(): void
    {
        $defaults = $this->defaults();
        $this->saveAll($defaults);
    }

    /** @return array<string, mixed>|null */
    public function findCategory(string $slug): ?array
    {
        $content = $this->getAll();
        foreach ($content['categories'] ?? [] as $category) {
            if (($category['slug'] ?? '') === $slug) {
                return $category;
            }
        }
        return null;
    }

    /** @return list<string> */
    public function listImages(): array
    {
        if (!is_dir($this->imagesDir)) {
            return [];
        }
        $allowed = ['png', 'jpg', 'jpeg', 'webp', 'svg'];
        $results = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->imagesDir, \FilesystemIterator::SKIP_DOTS)
        );
        foreach ($iterator as $fileInfo) {
            if (!$fileInfo->isFile()) {
                continue;
            }
            $ext = strtolower($fileInfo->getExtension());
            if (!in_array($ext, $allowed, true)) {
                continue;
            }
            $rel = ltrim(str_replace('\\', '/', substr($fileInfo->getPathname(), strlen($this->imagesDir))), '/');
            $results[] = 'images/' . $rel;
        }
        sort($results);
        return $results;
    }

    public function isReadOnlyFallback(): bool
    {
        $dir = dirname($this->dataPath);
        if (getenv('VERCEL')) {
            return true;
        }
        if (is_file($this->dataPath)) {
            return !is_writable($this->dataPath);
        }
        if (is_dir($dir)) {
            return !is_writable($dir);
        }
        return !is_writable(dirname($dir));
    }

    /** @return array<string, mixed> */
    private function defaults(): array
    {
        $defaults = require $this->defaultConfigPath;
        return is_array($defaults) ? $defaults : [];
    }

    private function resolveReadablePath(): ?string
    {
        $fallbackFile = $this->fallbackStoragePath . '/site_content.json';
        if ($this->isReadOnlyFallback() && is_file($fallbackFile)) {
            return $fallbackFile;
        }
        if (is_file($this->dataPath)) {
            return $this->dataPath;
        }
        if (is_file($fallbackFile)) {
            return $fallbackFile;
        }
        return null;
    }

    private function resolveWritablePath(): string
    {
        if ($this->isReadOnlyFallback()) {
            return $this->fallbackStoragePath . '/site_content.json';
        }
        return $this->dataPath;
    }

    /**
     * Fill missing top-level or associative keys from defaults while preserving admin-edited lists.
     *
     * @param array<string, mixed> $defaults
     * @param array<string, mixed> $saved
     * @return array<string, mixed>
     */
    private function mergeDefaults(array $defaults, array $saved): array
    {
        foreach ($defaults as $key => $value) {
            if (!array_key_exists($key, $saved)) {
                $saved[$key] = $value;
            } elseif (is_array($value) && is_array($saved[$key]) && !array_is_list($value)) {
                $saved[$key] = $this->mergeDefaults($value, $saved[$key]);
            }
        }
        return $saved;
    }
}
