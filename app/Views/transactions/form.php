<?php
$editing = $tx !== null;
$v = fn(string $k, string $d = '') => isset($_SESSION['old']) ? old($k, $d) : e((string)($tx[$k] ?? $d));
$curType = isset($_SESSION['old']) ? ($_SESSION['old']['type'] ?? 'expense') : ($tx['type'] ?? 'expense');
$curCat  = isset($_SESSION['old']) ? ($_SESSION['old']['category_id'] ?? '') : ($tx['category_id'] ?? '');
?>
<section class="card narrow">
  <h1><?= $editing ? 'Edit transaction' : 'Add transaction' ?></h1>
  <form method="post" action="<?= url($editing ? '/transactions/' . (int)$tx['id'] . '/update' : '/transactions') ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <fieldset class="field">
      <legend>Type</legend>
      <label class="radio"><input type="radio" name="type" value="expense" <?= $curType === 'expense' ? 'checked' : '' ?>> Expense</label>
      <label class="radio"><input type="radio" name="type" value="income" <?= $curType === 'income' ? 'checked' : '' ?>> Income</label>
    </fieldset>
    <div class="field">
      <label for="amount">Amount (<?= e(config('currency')) ?>)</label>
      <input id="amount" name="amount" type="number" step="0.01" min="0.01" required inputmode="decimal" value="<?= $v('amount') ?>">
    </div>
    <div class="field">
      <label for="tx_date">Date</label>
      <input id="tx_date" name="tx_date" type="date" required value="<?= $v('tx_date', date('Y-m-d')) ?>">
    </div>
    <div class="field">
      <label for="category_id">Category</label>
      <select id="category_id" name="category_id">
        <option value="">Uncategorized</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= (string)$curCat === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label for="note">Note (optional)</label>
      <input id="note" name="note" type="text" maxlength="255" value="<?= $v('note') ?>">
    </div>
    <div class="row">
      <button class="btn" type="submit"><?= $editing ? 'Save changes' : 'Add transaction' ?></button>
      <a class="btn btn-secondary" href="<?= url('/transactions') ?>">Cancel</a>
    </div>
  </form>
</section>
