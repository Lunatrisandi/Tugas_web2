<?php
require 'config.php';
$hash = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare(
  "INSERT INTO users (username, password_hash, nama) VALUES ('admin', ?, 'Administrator')"
);
$stmt->execute([$hash]);
echo 'Admin siap. Login: admin / admin123';