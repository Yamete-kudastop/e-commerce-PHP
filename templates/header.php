<?php
$flash = flash_get();
$user = auth_user();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ecommerce App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="../public/index.php">Ecommerce</a>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-light btn-sm" href="../public/items.php">Items</a>
      <a class="btn btn-outline-light btn-sm" href="../public/cart.php">Cart</a>
      <a class="btn btn-outline-light btn-sm" href="../public/about.php">About</a>
      <?php if ($user): ?>
        <?php if ($user['role'] === 'admin'): ?>
          <a class="btn btn-warning btn-sm" href="../admin/dashboard.php">Admin</a>
        <?php endif; ?>
        <a class="btn btn-outline-light btn-sm" href="../public/logout.php">Logout</a>
      <?php else: ?>
        <a class="btn btn-outline-light btn-sm" href="../public/login.php">Login</a>
        <a class="btn btn-outline-light btn-sm" href="../public/register.php">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <?php if ($flash): ?>
    <div class="alert alert-<?php echo e($flash['type']); ?>">
      <?php echo e($flash['message']); ?>
    </div>
  <?php endif; ?>
