<section class="hero">
  <div class="hero-content">
    <h1>Spotless homes, booked in minutes</h1>
    <p>Choose a cleaning service, pick a trusted cleaner and a time that suits you. It's that simple.</p>
    <div class="hero-actions">
      <?php if (Auth::check()): ?>
        <a class="btn btn-lg" href="<?= e(url('booking/create')) ?>">Book a cleaning</a>
        <a class="btn btn-light btn-lg" href="<?= e(url('home/dashboard')) ?>">My dashboard</a>
      <?php else: ?>
        <a class="btn btn-lg" href="<?= e(url('auth/register')) ?>">Get started</a>
        <a class="btn btn-light btn-lg" href="<?= e(url('auth/login')) ?>">Login</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="hero-media">
    <img class="hero-photo" src="<?= e(asset('images/home-cleaning.jpg')) ?>" alt="Professional cleaner at work">
  </div>
</section>

<section class="home-section">
  <h2 class="section-title">How it works</h2>
  <div class="steps">
    <div class="step"><span class="step-no">1</span><h3>Create an account</h3><p>Register for free and log in securely.</p></div>
    <div class="step"><span class="step-no">2</span><h3>Choose service &amp; cleaner</h3><p>Compare prices, durations and cleaner ratings.</p></div>
    <div class="step"><span class="step-no">3</span><h3>Pick a date</h3><p>Book your slot. We prevent double bookings.</p></div>
  </div>
</section>

<section class="home-section">
  <h2 class="section-title">Our services</h2>
  <div class="cards">
    <?php foreach ($services as $s): ?>
      <div class="card-item">
        <h3><?= e($s['name']) ?></h3>
        <p class="price"><?= e(money($s['price'])) ?></p>
        <p class="muted">About <?= e($s['duration_hours']) ?> hour(s)</p>
      </div>
    <?php endforeach; ?>
    <?php if (!$services): ?><p class="muted">Services coming soon.</p><?php endif; ?>
  </div>
</section>

<section class="home-section">
  <h2 class="section-title">Top-rated cleaners</h2>
  <div class="cards">
    <?php foreach ($cleaners as $c): ?>
      <div class="card-item">
        <h3><?= e($c['full_name']) ?></h3>
        <p class="price">&#9733; <?= e($c['rating']) ?> / 5</p>
      </div>
    <?php endforeach; ?>
    <?php if (!$cleaners): ?><p class="muted">Cleaners coming soon.</p><?php endif; ?>
  </div>
</section>

<section class="cta">
  <h2>Ready for a cleaner home?</h2>
  <a class="btn btn-lg btn-light" href="<?= e(Auth::check() ? url('booking/create') : url('auth/register')) ?>">
    <?= Auth::check() ? 'Book now' : 'Create your free account' ?>
  </a>
</section>