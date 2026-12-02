<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= e(Csrf::token()) ?>">
  <title><?= e($title ?? 'Home') ?> | <?= e(APP_NAME) ?></title>
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<header class="site-header">
  <a class="brand" href="<?= e(url('home/index')) ?>">&#10024; <?= e(APP_NAME) ?></a>
  <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">&#9776;</button>
  <nav id="mainNav">
    <?php if (Auth::check()): ?>
      <a href="<?= e(url('home/index')) ?>">Home</a>
      <a href="<?= e(url('home/dashboard')) ?>">Dashboard</a>
      <a href="<?= e(url('booking/index')) ?>">Bookings</a>
      <a href="<?= e(url('cleaner/index')) ?>">Cleaners</a>
      <a href="<?= e(url('service/index')) ?>">Services</a>
      <?php if (Auth::isAdmin()): ?><a href="<?= e(url('user/index')) ?>">Users</a><?php endif; ?>
      <form method="post" action="<?= e(url('auth/logout')) ?>" class="inline">
        <?= Csrf::field() ?>
        <button class="link-btn" type="submit">Logout (<?= e(Auth::user()['username']) ?>)</button>
      </form>
    <?php else: ?>
      <a href="<?= e(url('home/index')) ?>">Home</a>
      <a href="<?= e(url('auth/login')) ?>">Login</a>
      <a href="<?= e(url('auth/register')) ?>">Register</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
<?php foreach (get_flash() as $f): ?>
  <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
<?php endforeach; ?>