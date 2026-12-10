<h1>Categories &amp; monthly limits</h1>
<section class="card">
  <h2>Add a category</h2>
  <form method="post" action="<?= url('/categories') ?>" class="row-form" data-validate novalidate>
    <?= csrf_field() ?>
    <div class="field">
      <label for="name">Name</label>
      <input id="name" name="name" type="text" required maxlength="50">
    </div>
    <div class="field">
      <label for="monthly_limit">Monthly limit (optional)</label>
      <input id="monthly_limit" name="monthly_limit" type="number" step="0.01" min="0.01" inputmode="decimal">
    </div>
    <button class="btn" type="submit">Add</button>
  </form>
</section>

<div class="table-wrap">
<table>
  <thead><tr><th>Category</th><th>Monthly limit</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($categories as $c): ?>
    <tr>
      <td><?= e($c['name']) ?></td>
      <td>
        <form method="post" action="<?= url('/categories/' . (int)$c['id'] . '/update') ?>" class="inline-form">
          <?= csrf_field() ?>
          <input type="number" step="0.01" min="0.01" name="monthly_limit" value="<?= e((string)($c['monthly_limit'] ?? '')) ?>" placeholder="No limit" aria-label="Monthly limit for <?= e($c['name']) ?>">
          <button class="btn btn-secondary btn-sm" type="submit">Save</button>
        </form>
      </td>
      <td>
        <form method="post" action="<?= url('/categories/' . (int)$c['id'] . '/delete') ?>" class="inline" data-confirm="Delete this category? Its transactions will become Uncategorized.">
          <?= csrf_field() ?>
          <button type="submit" class="link-btn danger">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
