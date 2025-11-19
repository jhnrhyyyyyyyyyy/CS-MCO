<?php
session_start();
require 'db.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: dashboard.php'); exit; }
$id=intval($_POST['id']);
$pdo->prepare('UPDATE bookings SET status="cancelled" WHERE id=?')->execute([$id]);
header('Location: dashboard.php'); exit;
?>
