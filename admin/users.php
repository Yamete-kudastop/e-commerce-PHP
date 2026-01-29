<?php
require_once __DIR__ . '/../bootstrap.php';
require_admin('login.php');

$stmt = db()->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

require_once __DIR__ . '/../templates/header.php';
?>
<h1>Manage users</h1>

<div class="mb-3">
  <a class="btn btn-outline-secondary" href="dashboard.php">Back</a>
</div>

<table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Role</th>
      <th>Created</th>
      <th></th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($users as $u): ?>
      <tr>
        <td><?php echo (int)$u['id']; ?></td>
        <td><?php echo e($u['name']); ?></td>
        <td><?php echo e($u['email']); ?></td>
        <td><?php echo e($u['role']); ?></td>
        <td><?php echo e($u['created_at']); ?></td>
        <td>
          <?php if ($u['role'] !== 'admin'): ?>
            <a class="btn btn-sm btn-danger" href="user_delete.php?id=<?php echo (int)$u['id']; ?>">Delete</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
