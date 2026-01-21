<?php
function get_settings(PDO $pdo) {
  $stmt = $pdo->query("SELECT `key`,`value` FROM settings");
  return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
}
