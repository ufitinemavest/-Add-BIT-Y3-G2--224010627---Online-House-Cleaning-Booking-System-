<h1>Dashboard</h1>
<p class="muted">Signed in as <strong><?= e(Auth::user()['username']) ?></strong> (<?= e(Auth::user()['role']) ?>)</p>
<div class="grid">
  <div class="stat"><span class="num"><?= (int)($stats['pending'] ?? 0) ?></span>Pending</div>
  <div class="stat"><span class="num"><?= (int)($stats['confirmed'] ?? 0) ?></span>Confirmed</div>
  <div class="stat"><span class="num"><?= (int)($stats['completed'] ?? 0) ?></span>Completed</div>
  <div class="stat"><span class="num"><?= (int)($stats['cancelled'] ?? 0) ?></span>Cancelled</div>
  <div class="stat"><span class="num"><?= (int)$cleaners ?></span>Cleaners</div>
  <div class="stat"><span class="num"><?= (int)$services ?></span>Services</div>
</div>
<p><a class="btn" href="<?= e(url('booking/create')) ?>">+ Book a cleaning</a></p>