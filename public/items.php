<?php
require_once __DIR__ . '/../bootstrap.php';

$stmt = db()->query("SELECT id, name, description, price, stock, image_path FROM items ORDER BY published_at DESC");
$items = $stmt->fetchAll();

require_once __DIR__ . '/../templates/header.php';
?>
<h1>Items</h1>

<div class="row g-3">
  <?php foreach ($items as $item): ?>
    <div class="col-md-4">
      <div class="card h-100">
        <?php if ($item['image_path']): ?>
          <img src="<?php echo e($item['image_path']); ?>" class="card-img-top" style="height:220px;object-fit:cover;">
        <?php endif; ?>
        <div class="card-body">
          <h5 class="card-title"><?php echo e($item['name']); ?></h5>
          <p class="card-text"><?php echo e(mb_substr($item['description'], 0, 120)); ?>...</p>
          <p class="card-text fw-bold"><?php echo e(number_format((float)$item['price'], 2)); ?> €</p>
          <p class="card-text">Stock: <?php echo (int)$item['stock']; ?></p>
          <div class="d-flex gap-2">
            <a class="btn btn-primary btn-sm" href="item.php?id=<?php echo (int)$item['id']; ?>">Details</a>
            <form method="post" action="cart.php" class="d-flex gap-2">
              <input type="hidden" name="action" value="add">
              <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
              <input type="hidden" name="item_id" value="<?php echo (int)$item['id']; ?>">
              <input type="number" name="qty" value="1" min="1" class="form-control form-control-sm" style="width:90px;">
              <button class="btn btn-success btn-sm" type="submit" <?php echo ((int)$item['stock'] <= 0) ? 'disabled' : ''; ?>>Add</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/../templates/footer.php'; ?>
