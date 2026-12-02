<?php $editing = !empty($cleaner); ?>
<section class="card narrow">
  <h1><?= $editing ? 'Edit cleaner' : 'Add cleaner' ?></h1>
  <form method="post" action="<?= e($editing ? url('cleaner/edit', ['id' => $cleaner['cleaner_id']]) : url('cleaner/create')) ?>" data-validate novalidate>
    <?= Csrf::field() ?>
    <label>Full name
      <input type="text" name="full_name" value="<?= e(old('full_name', $cleaner['full_name'] ?? '')) ?>" minlength="3" maxlength="100" required>
      <?= field_error($errors, 'full_name') ?>
    </label>
    <label>Phone
      <input type="text" name="phone" value="<?= e(old('phone', $cleaner['phone'] ?? '')) ?>" data-phone required>
      <?= field_error($errors, 'phone') ?>
    </label>
    <label>Rating (0 - 5)
      <input type="number" name="rating" step="0.1" min="0" max="5" value="<?= e(old('rating', $cleaner['rating'] ?? '0.0')) ?>" required>
      <?= field_error($errors, 'rating') ?>
    </label>
    <button class="btn" type="submit">Save</button>
    <a class="btn btn-light" href="<?= e(url('cleaner/index')) ?>">Cancel</a>
  </form>
</section>