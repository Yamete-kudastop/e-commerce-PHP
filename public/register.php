<?php
require_once __DIR__ . '/../bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        flash_set('danger', 'Invalid request.');
        redirect('register.php');
    }

    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');

    if (!str_len_between($name, 2, 120)) {
        flash_set('danger', 'Name is invalid.');
        redirect('register.php');
    }
    if (!is_valid_email($email)) {
        flash_set('danger', 'Email is invalid.');
        redirect('register.php');
    }
    if (mb_strlen($password) < 6) {
        flash_set('danger', 'Password must be at least 6 characters.');
        redirect('register.php');
    }
    if ($password !== $confirm) {
        flash_set('danger', 'Passwords do not match.');
        redirect('register.php');
    }

    $stmt = db()->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        flash_set('danger', 'Email already exists.');
        redirect('register.php');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = db()->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'user')");
    $stmt->execute([$name, $email, $hash]);

    flash_set('success', 'Account created. You can login now.');
    redirect('login.php');
}

require_once __DIR__ . '/../templates/header.php';
?>
<h1>Register</h1>

<form method="post" class="col-md-6">
  <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input class="form-control" name="name" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Email</label>
    <input class="form-control" name="email" type="email" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input class="form-control" name="password" type="password" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Confirm password</label>
    <input class="form-control" name="confirm_password" type="password" required>
  </div>
  <button class="btn btn-primary" type="submit">Create account</button>
</form>
<?php require_once __DIR__ . '/../templates/footer.php'; ?>
