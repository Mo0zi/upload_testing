<?php
declare(strict_types=1);
/** @var array<string, mixed> $site */
$t = $site['theme'] ?? [];
$hex = static fn (string $k, string $def): string => preg_match('/^#[0-9a-fA-F]{6}$/', (string) ($t[$k] ?? '')) ? (string) $t[$k] : $def;
?>
<style id="hw-theme-vars">
:root {
  --red-primary: <?= $hex('red_primary', '#d91a22') ?>;
  --red-dark: <?= $hex('red_dark', '#b11219') ?>;
  --red-tint: <?= $hex('red_tint', '#fdf1f2') ?>;
  --bg-page: <?= $hex('bg_page', '#ffffff') ?>;
  --bg-alt: <?= $hex('bg_alt', '#f7f8fa') ?>;
  --bg-dark: <?= $hex('bg_dark', '#11151d') ?>;
  --text-primary: <?= $hex('text_primary', '#131722') ?>;
  --text-secondary: <?= $hex('text_secondary', '#4b5365') ?>;
  --text-muted: <?= $hex('text_muted', '#727b8e') ?>;
}
</style>
