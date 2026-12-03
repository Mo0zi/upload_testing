<?php
declare(strict_types=1);
/** @var string $csrfToken */
/** @var bool $isConfigured */
/** @var string $flashSuccess */
/** @var string $flashError */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | Hassh Wears</title>
  <link rel="icon" type="image/svg+xml" href="../images/logo.svg">
  <link rel="stylesheet" href="../admin.css">
</head>
<body>
  <main class="login-shell">
    <div class="login-card">
      <div class="login-brand">
        <img src="../images/logo.svg" alt="Hassh Wears">
        <div>
          <h1>Hassh Wears Admin</h1>
          <p>Manage site items, categories, and RFQs</p>
        </div>
      </div>

      <?php if ($flashSuccess !== ''): ?>
        <div class="alert alert-success" style="margin-bottom: 16px;"><?= htmlspecialchars($flashSuccess, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>

      <?php if ($flashError !== ''): ?>
        <div class="alert alert-error" style="margin-bottom: 16px;"><?= htmlspecialchars($flashError, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>

      <?php if (!$isConfigured): ?>
        <div class="alert alert-warn" style="margin-bottom: 16px;">
          Admin credentials are not configured yet. Set <code>ADMIN_USERNAME</code> and <code>ADMIN_PASSWORD</code> (or <code>ADMIN_PASSWORD_HASH</code>) in <code>.env</code> or Vercel Environment Variables.
        </div>
      <?php endif; ?>

      <form method="POST" action="/admin/login">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <div class="field">
          <label for="username">Username</label>
          <input class="input" type="text" name="username" id="username" value="admin" required autocomplete="username">
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input class="input" type="password" name="password" id="password" required autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 6px;">Sign In</button>
      </form>

      <div style="margin-top: 16px; text-align: center;">
        <a href="/" style="color: var(--muted); font-size: 0.84rem;">&larr; Back to Website</a>
      </div>
    </div>
  </main>
</body>
</html>
