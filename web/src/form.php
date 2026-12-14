<?php
// Shared add/edit form. Expects $data, $errors, $action, $submitLabel.
?>
<?php if ($errors): ?>
<ul class="errors" id="errors">
  <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
</ul>
<?php endif; ?>
<form method="post" action="<?= e($action) ?>" id="employee-form" novalidate>
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <label for="name">Name</label>
  <input type="text" id="name" name="name" maxlength="50" value="<?= e($data['name']) ?>">
  <label for="email">Email</label>
  <input type="email" id="email" name="email" maxlength="100" value="<?= e($data['email']) ?>">
  <label for="position">Position</label>
  <input type="text" id="position" name="position" maxlength="50" value="<?= e($data['position']) ?>">
  <label for="salary">Salary (Rs.)</label>
  <input type="text" id="salary" name="salary" value="<?= e($data['salary']) ?>">
  <div class="buttons">
    <button type="submit" id="submit-btn"><?= e($submitLabel) ?></button>
    <a href="index.php" id="cancel-link">Cancel</a>
  </div>
</form>
