<div class="page-head">
  <h1>Transactions</h1>
  <a class="btn" href="<?= url('/transactions/create') ?>">+ Add transaction</a>
</div>

<form method="get" class="filters card">
  <div class="field">
    <label for="month">Month</label>
    <input id="month" type="month" name="month" value="<?= e($month) ?>">
  </div>
  <div class="field">
    <label for="type">Type</label>
    <select id="type" name="type">
      <option value="">All</option>
      <option value="income"  <?= $type === 'income' ? 'selected' : '' ?>>Income</option>
      <option value="expense" <?= $type === 'expense' ? 'selected' : '' ?>>Expense</option>
    </select>
  </div>
  <div class="field">
    <label for="category_id">Category</label>
    <select id="category_id" name="category_id">
      <option value="">All</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= (string)$cat === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <button class="btn btn-secondary" type="submit">Filter</button>
</form>

<?php if (!$transactions): ?>
  <p class="card muted">No transactions match these filters.</p>
<?php else: ?>
<div class="table-wrap">
<table>
  <thead><tr><th>Date</th><th>Category</th><th>Note</th><th class="num">Amount</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($transactions as $t): ?>
    <tr>
      <td><?= e($t['tx_date']) ?></td>
      <td><?= e($t['category_name'] ?? 'Uncategorized') ?></td>
      <td><?= e($t['note']) ?></td>
      <td class="num <?= $t['type'] === 'income' ? 'pos' : 'neg' ?>"><?= $t['type'] === 'income' ? '+' : '-' ?><?= money($t['amount']) ?></td>
      <td class="actions">
        <a href="<?= url('/transactions/' . (int)$t['id'] . '/edit') ?>">Edit</a>
        <form method="post" action="<?= url('/transactions/' . (int)$t['id'] . '/delete') ?>" class="inline" data-confirm="Delete this transaction?">
          <?= csrf_field() ?>
          <button type="submit" class="link-btn danger">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
