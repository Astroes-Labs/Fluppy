<?php
if (empty($_SESSION['csrf'])) {
  $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function csrf_field() {
  echo '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';
}

function check_csrf() {
  if (!isset($_POST['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) {
    http_response_code(403);
    exit('Invalid CSRF');
  }
}
