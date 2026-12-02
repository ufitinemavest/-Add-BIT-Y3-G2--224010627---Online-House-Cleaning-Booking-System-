<div class="page-head">
  <h1>Services</h1>
  <a class="btn" href="<?= e(url('service/create')) ?>">+ Add service</a>
</div>
<div class="table-wrap">
<table>
  <thead><tr><th>#</th><th>Service</th><th>Price</th><th>Duration</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($services as $s): ?>
    <tr>
      <td><?= (int)$s['service_id'] ?></td>
      <td><?= e($s['name']) ?></td>
      <td><?= e(money($s['price'])) ?></td>
      <td><?= e($s['duration_hours']) ?> h</td>
      <td class="actions">
        <a class="btn btn-sm" href="<?= e(url('service/edit', ['id' => $s['service_id']])) ?>">Edit</a>
        <form method="post" action="<?= e(url('service/delete')) ?>" class="inline" data-confirm="Delete this service?">
          <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$s['service_id'] ?>">
          <button class="btn btn-sm btn-danger" type="submit">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$services): ?><tr><td colspan="5" class="muted">No services yet.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>