<?php
require_once __DIR__ . '/../bootstrap.php';
require_admin('login.php');

$stmt = db()->query("SELECT id, name, price, stock, published_at FROM items ORDER BY published_at DESC");
$items = $stmt->fetchAll();

require_once __DIR__ . '/../templates/header.php';
?>
<h1>Manage items</h1>

<div class="mb-3">
  <a class="btn btn-success" href="item_form.php">Add item</a>
  <a class="btn btn-outline-secondary" href="dashboard.php">Back</a>
</div>

<table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Price</th>
      <th>Stock</th>
      <th>Published</th>
      <th></th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($items as $it): ?>
      <tr>
        <td><?php echo (int)$it['id']; ?></td>
        <td><?php echo e($it['name']); ?></td>
        <td><?php echo e(number_format((float)$it['price'], 2)); ?> €</td>
        <td><?php echo (int)$it['stock']; ?></td>
        <td><?php echo e($it['published_at']); ?></td>
        <td class="d-flex gap-2">
          <a class="btn btn-sm btn-primary" href="item_form.php?id=<?php echo (int)$it['id']; ?>">Edit</a>
          <a class="btn btn-sm btn-danger" href="item_delete.php?id=<?php echo (int)$it['id']; ?>">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
