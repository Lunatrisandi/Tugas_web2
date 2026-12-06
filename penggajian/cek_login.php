<?php
require 'config.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare(
  "SELECT id, username, password_hash, nama FROM users WHERE username = ?"
);
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'       => $user['id'],
        'username' => $user['username'],
        'nama'     => $user['nama'],
    ];
    header('Location: index.php');
    exit;
}

header('Location: login.php?error=1');
exit;