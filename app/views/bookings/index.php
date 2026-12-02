<div class="page-head">
  <h1>Bookings</h1>
  <a class="btn" href="<?= e(url('booking/create')) ?>">+ New booking</a>
</div>
<input type="search" id="liveSearch" class="search" placeholder="Live search: client, phone, cleaner, service, status..."
       data-endpoint="<?= e(url('api/bookings')) ?>" data-edit="<?= e(url('booking/edit')) ?>" data-delete="<?= e(url('booking/delete')) ?>">
<p class="muted" id="resultCount"><?= count($bookings) ?> booking(s)</p>
<div class="table-wrap">
<table>
  <thead><tr><th>#</th><th>Client</th><th>Phone</th><th>Cleaner</th><th>Service</th><th>Date &amp; time</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody id="bookingRows">
  <?php foreach ($bookings as $b): ?>
    <tr>
      <td><?= (int)$b['booking_id'] ?></td>
      <td><?= e($b['client_name']) ?></td>
      <td><?= e($b['client_phone']) ?></td>
      <td><?= e($b['cleaner_name']) ?></td>
      <td><?= e($b['service_name']) ?></td>
      <td><?= e(date('d M Y, H:i', strtotime($b['booking_date']))) ?></td>
      <td><span class="badge badge-<?= e($b['status']) ?>"><?= e($b['status']) ?></span></td>
      <?php if (Auth::isAdmin() || (int)$b['user_id'] === Auth::user()['id']): ?>
      <td class="actions">
        <a class="btn btn-sm" href="<?= e(url('booking/edit', ['id' => $b['booking_id']])) ?>">Edit</a>
        <form method="post" action="<?= e(url('booking/delete')) ?>" class="inline" data-confirm="Delete this booking?">
          <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$b['booking_id'] ?>">
          <button class="btn btn-sm btn-danger" type="submit">Delete</button>
        </form>
      </td>
      <?php endif; ?>
    </tr>
  <?php endforeach; ?>
  <?php if (!$bookings): ?><tr><td colspan="8" class="muted">No bookings found.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>