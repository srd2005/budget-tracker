<section class="card narrow">
  <h1>Log in</h1>
  <form method="post" action="<?= url('/login') ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <div class="field">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" required autocomplete="email" value="<?= old('email') ?>">
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input id="password" name="password" type="password" required autocomplete="current-password">
    </div>
    <button class="btn" type="submit">Log in</button>
  </form>
  <p class="muted">No account yet? <a href="<?= url('/register') ?>">Create one</a></p>
</section>
