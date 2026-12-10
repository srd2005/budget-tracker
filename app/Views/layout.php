<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Budget Tracker') ?> | Budget Tracker</title>
  <link rel="stylesheet" href="<?= url('/assets/css/style.css') ?>">
  <script src="<?= url('/assets/js/app.js') ?>"></script>
</head>
<body>
  <header class="topbar">
    <a class="brand" href="<?= url('/') ?>">Budget Tracker</a>
    <?php if ($user): ?>
      <button class="nav-toggle" type="button" id="navToggle">Menu</button>
      <nav id="mainNav">
        <a href="<?= url('/') ?>">Dashboard</a>
        <a href="<?= url('/transactions') ?>">Transactions</a>
        <a href="<?= url('/categories') ?>">Categories</a>
        <form method="post" action="<?= url('/logout') ?>" class="inline">
          <?= csrf_field() ?>
          <button type="submit" class="link-btn">Log out (<?= e($user['name']) ?>)</button>
        </form>
      </nav>
    <?php endif; ?>
  </header>
  <main class="container">
    <?php foreach ($flash as $f): ?>
      <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
    <?php endforeach; ?>
    <?= $content ?>
  </main>
  <footer class="footer">Budget Tracker &middot; Web Application Development group project</footer>
</body>
</html>
