<?php
require_once __DIR__ . '/../bootstrap.php';
require_admin('login.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    redirect('items.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        flash_set('danger', 'Invalid request.');
        redirect('items.php');
    }

    $stmt = db()->prepare("DELETE FROM items WHERE id = ?");
    $stmt->execute([$id]);

    flash_set('success', 'Deleted.');
    redirect('items.php');
}

require_once __DIR__ . '/../templates/header.php';
?>
<h1>Delete item</h1>
<p>Are you sure?</p>

<form method="post" class="d-flex gap-2">
  <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
  <button class="btn btn-danger" type="submit">Delete</button>
  <a class="btn btn-outline-secondary" href="items.php">Cancel</a>
</form>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
