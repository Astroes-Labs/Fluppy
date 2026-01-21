<?php
require_once '../includes/db.php';
require_once '../includes/csrf.php';
check_csrf();

if (empty($_SESSION['username'])) {
  http_response_code(400);
  exit('Session expired');
}

$wallet = trim($_POST['wallet'] ?? '');
$fingerprint = $_POST['fingerprint'] ?? '';

if (!preg_match('/^0x[a-fA-F0-9]{40}$/', $wallet)) {
  http_response_code(422);
  exit('Invalid wallet');
}

/* fingerprint clustering */
$stmt = $pdo->prepare("SELECT COUNT(*) FROM submissions WHERE fingerprint = ?");
$stmt->execute([$fingerprint]);
$count = $stmt->fetchColumn();

$flagged = $count >= 3 ? 1 : 0;

$stmt = $pdo->prepare("
  INSERT INTO submissions
  (username, wallet_address, fingerprint, ip_address, user_agent, flagged)
  VALUES (?, ?, ?, ?, ?, ?)
");

try {
  $stmt->execute([
    $_SESSION['username'],
    $wallet,
    $fingerprint,
    $_SERVER['REMOTE_ADDR'],
    $_SERVER['HTTP_USER_AGENT'],
    $flagged
  ]);
} catch (PDOException $e) {
  http_response_code(409);
  exit('Wallet already registered');
}

unset($_SESSION['username']);
