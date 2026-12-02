<?php
$editing = !empty($booking);
$dateVal = old('booking_date', $editing ? date('Y-m-d\TH:i', strtotime($booking['booking_date'])) : '');
?>
<section class="card narrow">
  <h1><?= $editing ? 'Edit booking' : 'Book a cleaning' ?></h1>
  <form method="post" action="<?= e($editing ? url('booking/edit', ['id' => $booking['booking_id']]) : url('booking/create')) ?>" data-validate novalidate>
    <?= Csrf::field() ?>
    <label>Client name
      <input type="text" name="client_name" value="<?= e(old('client_name', $booking['client_name'] ?? '')) ?>" minlength="2" maxlength="100" required>
      <?= field_error($errors, 'client_name') ?>
    </label>
    <label>Client phone
      <input type="text" name="client_phone" value="<?= e(old('client_phone', $booking['client_phone'] ?? '')) ?>" data-phone placeholder="+250788000000" required>
      <?= field_error($errors, 'client_phone') ?>
    </label>
    <label>Service
      <select name="service_id" required>
        <option value="">-- choose service --</option>
        <?php $sel = (int)old('service_id', $booking['service_id'] ?? 0); foreach ($services as $s): ?>
          <option value="<?= (int)$s['service_id'] ?>" <?= $sel === (int)$s['service_id'] ? 'selected' : '' ?>>
            <?= e($s['name']) ?> - <?= e(money($s['price'])) ?> (<?= e($s['duration_hours']) ?> h)
          </option>
        <?php endforeach; ?>
      </select>
      <?= field_error($errors, 'service_id') ?>
    </label>
    <label>Cleaner
      <select name="cleaner_id" required>
        <option value="">-- choose cleaner --</option>
        <?php $sel = (int)old('cleaner_id', $booking['cleaner_id'] ?? 0); foreach ($cleaners as $c): ?>
          <option value="<?= (int)$c['cleaner_id'] ?>" <?= $sel === (int)$c['cleaner_id'] ? 'selected' : '' ?>>
            <?= e($c['full_name']) ?> (&#9733; <?= e($c['rating']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
      <?= field_error($errors, 'cleaner_id') ?>
    </label>
    <label>Date &amp; time
      <input type="datetime-local" name="booking_date" value="<?= e($dateVal) ?>" required>
      <?= field_error($errors, 'booking_date') ?>
    </label>
    <?php if ($isAdmin): ?>
    <label>Status
      <select name="status">
        <?php $sel = old('status', $booking['status'] ?? 'pending'); foreach (Booking::STATUSES as $st): ?>
          <option value="<?= e($st) ?>" <?= $sel === $st ? 'selected' : '' ?>><?= e(ucfirst($st)) ?></option>
        <?php endforeach; ?>
      </select>
      <?= field_error($errors, 'status') ?>
    </label>
    <?php endif; ?>
    <button class="btn" type="submit">Save</button>
    <a class="btn btn-light" href="<?= e(url('booking/index')) ?>">Cancel</a>
  </form>
</section>