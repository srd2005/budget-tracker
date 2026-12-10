<section class="card narrow">
  <h1>Create account</h1>
  <form method="post" action="<?= url('/register') ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <div class="field">
      <label for="name">Full name</label>
      <input id="name" name="name" type="text" required maxlength="80" autocomplete="name" value="<?= old('name') ?>">
    </div>
    <div class="field">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" required maxlength="120" autocomplete="email" value="<?= old('email') ?>">
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" data-rule="password">
      <small class="muted">At least 8 characters, with a letter and a number.</small>
    </div>
    <div class="field">
      <label for="confirm">Confirm password</label>
      <input id="confirm" name="confirm" type="password" required autocomplete="new-password" data-match="password">
    </div>
    <button class="btn" type="submit">Create account</button>
  </form>
  <p class="muted">Already registered? <a href="<?= url('/login') ?>">Log in</a></p>
</section>
