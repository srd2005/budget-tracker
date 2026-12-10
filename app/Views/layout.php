<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Budget Tracker') ?> | Budget Tracker</title>
  <meta name="description" content="Budget Tracker: record income and expenses, set monthly category limits and see where your money goes.">
  <meta name="theme-color" content="#0f766e">
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='7' fill='%230f766e'/%3E%3Cpath d='M8 22V10h8a4 4 0 010 8H8m8 0a4 4 0 010 4H8' fill='none' stroke='%23fff' stroke-width='3'/%3E%3C/svg%3E">
  <link rel="stylesheet" href="<?= url('/assets/css/style.css') ?>">
  <script src="<?= url('/assets/js/app.js') ?>" defer></script>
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
