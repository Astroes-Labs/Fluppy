<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  foreach ($_POST['settings'] as $key => $value) {
    $stmt = $pdo->prepare("
      UPDATE settings SET value = ? WHERE `key` = ?
    ");
    $stmt->execute([$value, $key]);
  }
}

$settings = $pdo->query("SELECT * FROM settings")->fetchAll();
?>
<form method="post">
<?php foreach ($settings as $s): ?>
<label><?= $s['key'] ?></label><br>
<input name="settings[<?= $s['key'] ?>]" value="<?= htmlspecialchars($s['value']) ?>"><br><br>
<?php endforeach ?>
<button>Save</button>
</form>
