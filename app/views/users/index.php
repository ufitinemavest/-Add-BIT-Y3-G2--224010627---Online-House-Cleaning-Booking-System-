<h1>Users</h1>
<div class="table-wrap">
<table>
  <thead><tr><th>#</th><th>Username</th><th>Email</th><th>Role</th><th>Registered</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($users as $u): $self = (int)$u['user_id'] === Auth::user()['id']; ?>
    <tr>
      <td><?= (int)$u['user_id'] ?></td>
      <td><?= e($u['username']) ?></td>
      <td><?= e($u['email']) ?></td>
      <td>
        <?php if ($self): ?><span class="badge badge-confirmed"><?= e($u['role']) ?></span> (you)
        <?php else: ?>
        <form method="post" action="<?= e(url('user/role')) ?>" class="inline">
          <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$u['user_id'] ?>">
          <select name="role" onchange="this.form.submit()">
            <option value="client" <?= $u['role'] === 'client' ? 'selected' : '' ?>>client</option>
            <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
          </select>
        </form>
        <?php endif; ?>
      </td>
      <td><?= e($u['created_at']) ?></td>
      <td class="actions">
        <?php if (!$self): ?>
        <form method="post" action="<?= e(url('user/delete')) ?>" class="inline" data-confirm="Delete this user?">
          <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$u['user_id'] ?>">
          <button class="btn btn-sm btn-danger" type="submit">Delete</button>
        </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>