<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

$rows = $pdo->query("
  SELECT *,
  (SELECT COUNT(*) FROM submissions s2 WHERE s2.fingerprint = s1.fingerprint) AS fingerprint_count
  FROM submissions s1
  ORDER BY created_at DESC
")->fetchAll();
?>
<h1>Dashboard</h1>
<a href="export.php">Export CSV</a>
<table border="1">
<tr>
<th>Username</th>
<th>Wallet</th>
<th>Fingerprint count</th>
<th>Flagged</th>
<th>Date</th>
</tr>
<?php foreach ($rows as $r): ?>
<tr>
<td><?= htmlspecialchars($r['username']) ?></td>
<td><?= htmlspecialchars($r['wallet_address']) ?></td>
<td><?= $r['fingerprint_count'] ?></td>
<td><?= $r['flagged'] ? 'YES' : 'NO' ?></td>
<td><?= $r['created_at'] ?></td>
</tr>
<?php endforeach ?>
</table>
