<?php
require_once __DIR__ . '/../bootstrap.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        flash_set('danger', 'Invalid request.');
        redirect('cart.php');
    }

    $action = (string)($_POST['action'] ?? '');
    if ($action === 'add') {
        $itemId = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;
        $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
        if ($itemId > 0 && $qty > 0) {
            $_SESSION['cart'][$itemId] = ($_SESSION['cart'][$itemId] ?? 0) + $qty;
            flash_set('success', 'Item added to cart.');
        }
        redirect('cart.php');
    }

    if ($action === 'remove') {
        $itemId = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;
        unset($_SESSION['cart'][$itemId]);
        flash_set('success', 'Item removed.');
        redirect('cart.php');
    }

    if ($action === 'clear') {
        $_SESSION['cart'] = [];
        flash_set('success', 'Cart cleared.');
        redirect('cart.php');
    }
}

$cart = $_SESSION['cart'];
$items = [];
$total = 0.0;

if ($cart) {
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = db()->prepare("SELECT id, name, price, stock, image_path FROM items WHERE id IN ({$placeholders})");
    $stmt->execute($ids);
    $items = $stmt->fetchAll();

    foreach ($items as $it) {
        $qty = (int)($cart[(int)$it['id']] ?? 0);
        $total += ((float)$it['price']) * $qty;
    }
}

require_once __DIR__ . '/../templates/header.php';
?>
<h1>Cart</h1>

<?php if (!$cart): ?>
  <p>Your cart is empty.</p>
<?php else: ?>
  <table class="table">
    <thead>
      <tr>
        <th>Item</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Subtotal</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $it): ?>
        <?php $qty = (int)$cart[(int)$it['id']]; ?>
        <tr>
          <td><?php echo e($it['name']); ?></td>
          <td><?php echo e(number_format((float)$it['price'], 2)); ?> €</td>
          <td><?php echo $qty; ?></td>
          <td><?php echo e(number_format(((float)$it['price']) * $qty, 2)); ?> €</td>
          <td>
            <form method="post">
              <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
              <input type="hidden" name="action" value="remove">
              <input type="hidden" name="item_id" value="<?php echo (int)$it['id']; ?>">
              <button class="btn btn-danger btn-sm" type="submit">Remove</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="d-flex justify-content-between align-items-center">
    <div class="fw-bold">Total: <?php echo e(number_format($total, 2)); ?> €</div>
    <div class="d-flex gap-2">
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
        <input type="hidden" name="action" value="clear">
        <button class="btn btn-outline-danger" type="submit">Clear cart</button>
      </form>
      <a class="btn btn-success" href="checkout.php">Checkout</a>
    </div>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
