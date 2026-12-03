<?php
declare(strict_types=1);
$content = $content ?? [];
$site = $content['site'] ?? [];
$doc = $content['legal']['terms-of-service'] ?? ['title' => 'Terms of Service', 'intro' => '', 'sections' => []];
$esc = static fn (mixed $v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $esc($doc['title'] ?? 'Terms of Service') ?> | <?= $esc($site['brand_name'] ?? 'Hassh Wears') ?></title>
  <link rel="icon" type="image/svg+xml" href="images/logo.svg">
  <link rel="stylesheet" href="index.css">
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to content</a>
  <?php
  $isHome = false;
  $activePage = 'terms-of-service';
  include __DIR__ . '/../partials/header.php';
  ?>

  <main id="main-content" class="section">
    <div class="container legal-doc">
      <h1><?= $esc($doc['title'] ?? 'Terms of Service') ?></h1>
      <p><?= $esc($doc['intro'] ?? '') ?></p>
      <?php foreach ($doc['sections'] ?? [] as $section): ?>
        <h2><?= $esc($section['heading'] ?? '') ?></h2>
        <p><?= $esc($section['body'] ?? '') ?></p>
      <?php endforeach; ?>
    </div>
  </main>

  <?php include __DIR__ . '/../partials/footer.php'; ?>
  <script src="app.js"></script>
</body>
</html>
