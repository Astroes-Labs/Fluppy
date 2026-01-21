<?php
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
  $stmt->execute([$_POST['email']]);
  $admin = $stmt->fetch();

  if ($admin && password_verify($_POST['password'], $admin['password'])) {
    $_SESSION['admin_id'] = $admin['id'];
    header('Location: dashboard.php');
    exit;
  }

  $error = 'Invalid login';
}
?>
<form method="post">
  <input name="email" placeholder="Email"><br>
  <input name="password" type="password"><br>
  <button>Login</button>
</form>
<?= $error ?? '' ?>
