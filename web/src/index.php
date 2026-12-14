<?php
require __DIR__ . '/db.php';

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $stmt = db()->prepare('SELECT id, name, email, position, salary FROM employees
                           WHERE name LIKE ? OR position LIKE ? ORDER BY id');
    $like = '%' . $q . '%';
    $stmt->bind_param('ss', $like, $like);
} else {
    $stmt = db()->prepare('SELECT id, name, email, position, salary FROM employees ORDER BY id');
}
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$token = csrf_token();

header_html('Employee Records');
?>
<form method="get" id="search-form" class="search">
  <input type="text" name="q" id="search" placeholder="Search by name or position" value="<?= e($q) ?>">
  <button type="submit" id="search-btn">Search</button>
  <?php if ($q !== ''): ?><a id="clear-search" href="index.php">Clear</a><?php endif; ?>
</form>

<p id="count"><?= count($rows) ?> employee(s) found</p>

<?php if ($rows): ?>
<table id="employee-table">
  <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Position</th><th>Salary (Rs.)</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr data-id="<?= (int)$r['id'] ?>">
      <td><?= (int)$r['id'] ?></td>
      <td class="name"><?= e($r['name']) ?></td>
      <td class="email"><?= e($r['email']) ?></td>
      <td class="position"><?= e($r['position']) ?></td>
      <td class="salary"><?= number_format((float)$r['salary'], 2) ?></td>
      <td class="actions">
        <a class="edit-link" href="edit.php?id=<?= (int)$r['id'] ?>">Edit</a>
        <form method="post" action="delete.php" class="inline" onsubmit="return confirm('Delete this employee?');">
          <input type="hidden" name="csrf" value="<?= e($token) ?>">
          <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
          <button type="submit" class="delete-btn">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php else: ?>
<p id="no-records">No records found.</p>
<?php endif; ?>
<?php footer_html(); ?>
