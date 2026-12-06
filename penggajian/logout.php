<?php
/**
 * logout.php
 * [PENGEMBANGAN] Keluar: hapus session lalu kembali ke login.
 */
require 'config.php';
$_SESSION = [];
session_destroy();
header('Location: login.php');
