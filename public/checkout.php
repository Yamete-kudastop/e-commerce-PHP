<?php
require_once __DIR__ . '/../bootstrap.php';

require_login('login.php');

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart = $_SESSION['cart'];
if (!$cart) {
    flash_set('danger', 'Your cart is empty.');
    redirect('cart.php');
}

$user = auth_user();

$ids = array_keys($cart);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = db()->prepare("SELECT id, name, price, stock FROM items WHERE id IN ({$placeholders})");
$stmt->execute($ids);
$dbItems = $stmt->fetchAll();

$itemsById = [];
foreach ($dbItems as $it) {
    $itemsById[(int)$it['id']] = $it;
}

$total = 0.0;
foreach ($cart as $itemId => $qty) {
    if (!isset($itemsById[(int)$itemId])) {
        flash_set('danger', 'An item no longer exists.');
        redirect('cart.php');
    }
    $total += ((float)$itemsById[(int)$itemId]['price']) * (int)$qty;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        flash_set('danger', 'Invalid request.');
        redirect('checkout.php');
    }

    $address = trim((string)($_POST['billing_address'] ?? ''));
    $city = trim((string)($_POST['city'] ?? ''));
    $postal = trim((string)($_POST['postal_code'] ?? ''));

    if (!str_len_between($address, 5, 255) || !str_len_between($city, 2, 120) || !str_len_between($postal, 3, 30)) {
        flash_set('danger', 'Billing info is invalid.');
        redirect('checkout.php');
    }

    $pdo = db();
    $pdo->beginTransaction();

    try {
        foreach ($cart as $itemId => $qty) {
            $itemId = (int)$itemId;
            $qty = (int)$qty;

            $st = $pdo->prepare("SELECT quantity FROM stock WHERE item_id = ? FOR UPDATE");
            $st->execute([$itemId]);
            $row = $st->fetch();

            $available = $row ? (int)$row['quantity'] : 0;
            if ($available < $qty) {
                throw new Exception('Not enough stock for an item.');
            }
        }

        $st = $pdo->prepare("INSERT INTO invoices (user_id, amount, billing_address, city, postal_code) VALUES (?, ?, ?, ?, ?)");
        $st->execute([(int)$user['id'], $total, $address, $city, $postal]);
        $invoiceId = (int)$pdo->lastInsertId();

        foreach ($cart as $itemId => $qty) {
            $itemId = (int)$itemId;
            $qty = (int)$qty;
            $unitPrice = (float)$itemsById[$itemId]['price'];

            $st = $pdo->prepare("INSERT INTO orders (user_id, item_id, invoice_id, quantity, unit_price) VALUES (?, ?, ?, ?, ?)");
            $st->execute([(int)$user['id'], $itemId, $invoiceId, $qty, $unitPrice]);

            $st = $pdo->prepare("UPDATE stock SET quantity = quantity - ? WHERE item_id = ?");
            $st->execute([$qty, $itemId]);

            $st = $pdo->prepare("UPDATE items SET stock = stock - ? WHERE id = ?");
            $st->execute([$qty, $itemId]);
        }

        $pdo->commit();
        $_SESSION['cart'] = [];
        flash_set('success', 'Order created.');
        redirect('index.php');
    } catch (Throwable $e) {
        $pdo->rollBack();
        flash_set('danger', 'Checkout failed: ' . $e->getMessage());
        redirect('checkout.php');
    }
}

require_once __DIR__ . '/../templates/header.php';
?>
<h1>Checkout</h1>

<p class="fw-bold">Total: <?php echo e(number_format($total, 2)); ?> €</p>

<form method="post" class="col-md-6">
  <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
  <div class="mb-3">
    <label class="form-label">Billing address</label>
    <input class="form-control" name="billing_address" required>
  </div>
  <div class="mb-3">
    <label class="form-label">City</label>
    <input class="form-control" name="city" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Postal code</label>
    <input class="form-control" name="postal_code" required>
  </div>
  <button class="btn btn-success" type="submit">Pay</button>
  <a class="btn btn-outline-secondary" href="cart.php">Back</a>
</form>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
