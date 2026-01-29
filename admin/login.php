<?php
require_once __DIR__ . '/../bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        flash_set('danger', 'Invalid request.');
        redirect('login.php');
    }

    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    $stmt = db()->prepare("SELECT id, password_hash, role FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || $user['role'] !== 'admin' || !password_verify($password, $user['password_hash'])) {
        flash_set('danger', 'Invalid admin credentials.');
        redirect('login.php');
    }

    login_user((int)$user['id']);
    flash_set('success', 'Admin logged in.');
    redirect('dashboard.php');
}

require_once __DIR__ . '/../templates/header.php';
?>
<h1>Admin login</h1>

<form method="post" class="col-md-6">
  <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
  <div class="mb-3">
    <label class="form-label">Email</label>
    <input class="form-control" name="email" type="email" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input class="form-control" name="password" type="password" required>
  </div>
  <button class="btn btn-warning" type="submit">Login</button>
</form>
<?php require_once __DIR__ . '/../templates/footer.php'; ?>
