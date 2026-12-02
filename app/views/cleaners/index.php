<div class="page-head">
  <h1>Cleaners</h1>
  <a class="btn" href="<?= e(url('cleaner/create')) ?>">+ Add cleaner</a>
</div>
<div class="table-wrap">
<table>
  <thead><tr><th>#</th><th>Name</th><th>Phone</th><th>Rating</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($cleaners as $c): ?>
    <tr>
      <td><?= (int)$c['cleaner_id'] ?></td>
      <td><?= e($c['full_name']) ?></td>
      <td><?= e($c['phone']) ?></td>
      <td>&#9733; <?= e($c['rating']) ?></td>
      <td class="actions">
        <a class="btn btn-sm" href="<?= e(url('cleaner/edit', ['id' => $c['cleaner_id']])) ?>">Edit</a>
        <form method="post" action="<?= e(url('cleaner/delete')) ?>" class="inline" data-confirm="Delete this cleaner?">
          <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$c['cleaner_id'] ?>">
          <button class="btn btn-sm btn-danger" type="submit">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$cleaners): ?><tr><td colspan="5" class="muted">No cleaners yet.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>