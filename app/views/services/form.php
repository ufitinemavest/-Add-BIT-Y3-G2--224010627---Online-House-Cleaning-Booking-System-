<?php $editing = !empty($service); ?>
<section class="card narrow">
  <h1><?= $editing ? 'Edit service' : 'Add service' ?></h1>
  <form method="post" action="<?= e($editing ? url('service/edit', ['id' => $service['service_id']]) : url('service/create')) ?>" data-validate novalidate>
    <?= Csrf::field() ?>
    <label>Service name
      <input type="text" name="name" value="<?= e(old('name', $service['name'] ?? '')) ?>" minlength="3" maxlength="100" required>
      <?= field_error($errors, 'name') ?>
    </label>
    <label>Price (RWF)
      <input type="number" name="price" step="0.01" min="0" value="<?= e(old('price', $service['price'] ?? '')) ?>" required>
      <?= field_error($errors, 'price') ?>
    </label>
    <label>Duration (hours)
      <input type="number" name="duration_hours" step="0.5" min="0.5" max="24" value="<?= e(old('duration_hours', $service['duration_hours'] ?? '')) ?>" required>
      <?= field_error($errors, 'duration_hours') ?>
    </label>
    <button class="btn" type="submit">Save</button>
    <a class="btn btn-light" href="<?= e(url('service/index')) ?>">Cancel</a>
  </form>
</section>