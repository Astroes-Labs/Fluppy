<?php
require_once '../includes/db.php';
require_once '../includes/csrf.php';
check_csrf();

$username = trim($_POST['username'] ?? '');

if (strlen($username) < 2) {
  http_response_code(422);
  exit('Invalid username');
}

$_SESSION['username'] = $username;
