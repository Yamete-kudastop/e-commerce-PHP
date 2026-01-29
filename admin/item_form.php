<?php
require_once __DIR__ . '/../bootstrap.php';
require_admin('login.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$item = null;

if ($id > 0) {
    $stmt = db()->prepare("SELECT * FROM items WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    if (!$item) {
        flash_set('danger', 'Item not found.');
        redirect('items.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        flash_set('danger', 'Invalid request.');
        redirect('items.php');
    }

    $name = trim((string)($_POST['name'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $price = (string)($_POST['price'] ?? '0');
    $stockQty = (string)($_POST['stock'] ?? '0');

    if (!str_len_between($name, 2, 180) || !str_len_between($description, 5, 5000) || !is_valid_price($price) || !is_non_negative_int($stockQty)) {
        flash_set('danger', 'Invalid data.');
        redirect('item_form.php' . ($id > 0 ? '?id=' . $id : ''));
    }

    $imagePath = $item ? $item['image_path'] : null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES['image']['tmp_name'];
        $nameFile = basename((string)$_FILES['image']['name']);
        $ext = strtolower(pathinfo($nameFile, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if (in_array($ext, $allowed, true)) {
            $newName = bin2hex(random_bytes(8)) . '.' . $ext;
            $targetDir = __DIR__ . '/../uploads';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
            $targetPath = $targetDir . '/' . $newName;
            if (move_uploaded_file($tmp, $targetPath)) {
                $imagePath = '../uploads/' . $newName;
            }
        }
    }

    $pdo = db();
    $pdo->beginTransaction();

    try {
        if ($id > 0) {
            $st = $pdo->prepare("UPDATE items SET name=?, description=?, price=?, stock=?, image_path=? WHERE id=?");
            $st->execute([$name, $description, (float)$price, (int)$stockQty, $imagePath, $id]);

            $st = $pdo->prepare("INSERT INTO stock (item_id, quantity) VALUES (?, ?) ON DUPLICATE KEY UPDATE quantity = VALUES(quantity)");
            $st->execute([$id, (int)$stockQty]);
        } else {
            $st = $pdo->prepare("INSERT INTO items (name, description, price, stock, image_path) VALUES (?, ?, ?, ?, ?)");
            $st->execute([$name, $description, (float)$price, (int)$stockQty, $imagePath]);
            $newId = (int)$pdo->lastInsertId();

            $st = $pdo->prepare("INSERT INTO stock (item_id, quantity) VALUES (?, ?)");
            $st->execute([$newId, (int)$stockQty]);
        }

        $pdo->commit();
        flash_set('success', 'Saved.');
        redirect('items.php');
    } catch (Throwable $e) {
        $pdo->rollBack();
        flash_set('danger', 'Save failed.');
        redirect('items.php');
    }
}

require_once __DIR__ . '/../templates/header.php';
?>
<h1><?php echo $id > 0 ? 'Edit item' : 'Add item'; ?></h1>

<form method="post" enctype="multipart/form-data" class="col-md-8">
  <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input class="form-control" name="name" required value="<?php echo $item ? e($item['name']) : ''; ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Description</label>
    <textarea class="form-control" name="description" rows="5" required><?php echo $item ? e($item['description']) : ''; ?></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Price</label>
    <input class="form-control" name="price" required value="<?php echo $item ? e((string)$item['price']) : '0.00'; ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Stock</label>
    <input class="form-control" name="stock" required value="<?php echo $item ? e((string)$item['stock']) : '0'; ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Image</label>
    <input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
  </div>
  <button class="btn btn-success" type="submit">Save</button>
  <a class="btn btn-outline-secondary" href="items.php">Back</a>
</form>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
