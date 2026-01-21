<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="fluppy_submissions.csv"');

$out = fopen('php://output', 'w');

fputcsv($out, [
  'Username','Wallet','Fingerprint','IP','Flagged','Date'
]);

$stmt = $pdo->query("SELECT * FROM submissions");

while ($row = $stmt->fetch()) {
  fputcsv($out, [
    $row['username'],
    $row['wallet_address'],
    $row['fingerprint'],
    $row['ip_address'],
    $row['flagged'],
    $row['created_at']
  ]);
}

fclose($out);
exit;
