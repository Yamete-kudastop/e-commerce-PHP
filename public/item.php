<?php
require_once __DIR__ . '/../bootstrap.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = db()->prepare("SELECT id, name, description, price, stock, image_path FROM items WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    http_response_code(404);
    exit('Not Found');
}

require_once __DIR__ . '/../templates/header.php';
?>
<h1><?php echo e($item['name']); ?></h1>

<div class="row g-3">
  <div class="col-md-5">
    <?php if ($item['image_path']): ?>
      <img src="<?php echo e($item['image_path']); ?>" class="img-fluid rounded">
    <?php endif; ?>
  </div>
  <div class="col-md-7">
    <p><?php echo nl2br(e($item['description'])); ?></p>
    <p class="fw-bold"><?php echo e(number_format((float)$item['price'], 2)); ?> €</p>
    <p>Stock: <?php echo (int)$item['stock']; ?></p>

    <form method="post" action="cart.php" class="d-flex gap-2 align-items-center">
      <input type="hidden" name="action" value="add">
      <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
      <input type="hidden" name="item_id" value="<?php echo (int)$item['id']; ?>">
      <input type="number" name="qty" value="1" min="1" class="form-control" style="width:120px;">
      <button class="btn btn-success" type="submit" <?php echo ((int)$item['stock'] <= 0) ? 'disabled' : ''; ?>>Add to cart</button>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../templates/footer.php'; ?>
