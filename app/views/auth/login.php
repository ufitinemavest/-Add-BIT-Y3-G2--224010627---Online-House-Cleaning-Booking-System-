<section class="card narrow">
  <h1>Login</h1>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="<?= e(url('auth/login')) ?>" data-validate novalidate>
    <?= Csrf::field() ?>
    <label>Email
      <input type="email" name="email" value="<?= e(old('email')) ?>" required>
    </label>
    <label>Password
      <input type="password" name="password" required>
    </label>
    <button class="btn" type="submit">Login</button>
  </form>
  <p class="muted">No account? <a href="<?= e(url('auth/register')) ?>">Register here</a></p>
</section>