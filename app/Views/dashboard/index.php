<div class="page-head">
  <h1>Dashboard</h1>
  <form method="get" class="inline-form">
    <label for="month" class="muted">Month</label>
    <input id="month" type="month" name="month" value="<?= e($month) ?>" onchange="this.form.submit()">
  </form>
</div>

<section class="stats">
  <div class="stat income"><span class="label">Income</span><strong><?= money($totals['income']) ?></strong></div>
  <div class="stat expense"><span class="label">Expenses</span><strong><?= money($totals['expense']) ?></strong></div>
  <div class="stat balance <?= $balance < 0 ? 'negative' : '' ?>"><span class="label">Balance</span><strong><?= money($balance) ?></strong></div>
</section>

<div class="grid-2">
  <section class="card">
    <h2>Spending by category</h2>
    <?php if (!$byCategory): ?>
      <p class="muted">No expenses this month yet.</p>
    <?php endif; ?>
    <?php foreach ($byCategory as $c):
        $limit = $c['monthly_limit'] !== null ? (float)$c['monthly_limit'] : null;
        $spent = (float)$c['spent'];
        $pct = $limit ? min(100, round($spent / $limit * 100)) : ($totals['expense'] > 0 ? round($spent / $totals['expense'] * 100) : 0);
        $over = $limit !== null && $spent > $limit;
    ?>
      <div class="bar-row">
        <div class="bar-head">
          <span><?= e($c['name']) ?></span>
          <span><?= money($spent) ?><?= $limit ? ' / ' . money($limit) : '' ?></span>
        </div>
        <div class="bar" role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?= e($c['name']) ?>">
          <div class="bar-fill <?= $over ? 'over' : '' ?>" style="width: <?= $pct ?>%"></div>
        </div>
        <?php if ($over): ?><small class="over-text">Over budget by <?= money($spent - $limit) ?></small><?php endif; ?>
      </div>
    <?php endforeach; ?>
  </section>

  <section class="card">
    <h2>Recent transactions</h2>
    <?php if (!$recent): ?>
      <p class="muted">Nothing yet. <a href="<?= url('/transactions/create') ?>">Add your first transaction</a>.</p>
    <?php else: ?>
      <ul class="recent">
        <?php foreach ($recent as $t): ?>
          <li>
            <span><?= e($t['category_name'] ?? 'Uncategorized') ?><br><small class="muted"><?= e($t['tx_date']) ?></small></span>
            <strong class="<?= $t['type'] === 'income' ? 'pos' : 'neg' ?>"><?= $t['type'] === 'income' ? '+' : '-' ?><?= money($t['amount']) ?></strong>
          </li>
        <?php endforeach; ?>
      </ul>
      <a href="<?= url('/transactions?month=' . e($month)) ?>">View all</a>
    <?php endif; ?>
  </section>
</div>
