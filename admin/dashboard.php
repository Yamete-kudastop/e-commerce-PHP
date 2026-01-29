<?php
require_once __DIR__ . '/../bootstrap.php';
require_admin('login.php');

require_once __DIR__ . '/../templates/header.php';
?>
<h1>Admin dashboard</h1>

<div class="d-flex gap-2">
  <a class="btn btn-primary" href="items.php">Manage items</a>
  <a class="btn btn-primary" href="users.php">Manage users</a>
  <a class="btn btn-outline-secondary" href="../public/index.php">Front office</a>
  <a class="btn btn-outline-danger" href="logout.php">Logout</a>
</div>
<?php require_once __DIR__ . '/../templates/footer.php'; ?>
