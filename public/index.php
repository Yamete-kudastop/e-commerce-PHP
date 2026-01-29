<?php
require_once __DIR__ . '/../bootstrap.php';

$stmt = db()->query("SELECT id, name, price, image_path FROM items ORDER BY published_at DESC LIMIT 4");
$items = $stmt->fetchAll();

require_once __DIR__ . '/../templates/header.php';
?>
<div class="p-4 bg-light rounded">
  <h1>Welcome</h1>
  <p>This is a simple ecommerce website.</p>
</div>

<h2 class="mt-4">Featured items</h2>
<div class="row g-3">
  <?php foreach ($items as $item): ?>
    <div class="col-md-3">
      <div class="card h-100">
        <?php if ($item['image_path']): ?>
          <img src="<?php echo e($item['image_path']); ?>" class="card-img-top" style="height:180px;object-fit:cover;">
        <?php endif; ?>
        <div class="card-body">
          <h5 class="card-title"><?php echo e($item['name']); ?></h5>
          <p class="card-text"><?php echo e(number_format((float)$item['price'], 2)); ?> €</p>
          <a class="btn btn-primary btn-sm" href="item.php?id=<?php echo (int)$item['id']; ?>">View</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/../templates/footer.php'; ?>
