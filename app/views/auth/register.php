<section class="card narrow">
  <h1>Create account</h1>
  <form method="post" action="<?= e(url('auth/register')) ?>" data-validate novalidate>
    <?= Csrf::field() ?>
    <label>Username
      <input type="text" name="username" value="<?= e(old('username')) ?>" minlength="3" maxlength="50" required>
      <?= field_error($errors, 'username') ?>
    </label>
    <label>Email
      <input type="email" name="email" value="<?= e(old('email')) ?>" required>
      <?= field_error($errors, 'email') ?>
    </label>
    <label>Password <small>(min 8 chars, letters + numbers)</small>
      <input type="password" name="password" data-password required>
      <?= field_error($errors, 'password') ?>
    </label>
    <label>Confirm password
      <input type="password" name="confirm" required>
      <?= field_error($errors, 'confirm') ?>
    </label>
    <button class="btn" type="submit">Register</button>
  </form>
  <p class="muted">Already registered? <a href="<?= e(url('auth/login')) ?>">Login</a></p>
</section>