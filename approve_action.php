<?php
session_start();
require 'db.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: dashboard.php'); exit; }

$id=intval($_POST['id']);
$action=$_POST['action'] ?? '';

if($action==='approve') $status='approved';
elseif($action==='cancel') $status='cancelled';
else { header('Location: dashboard.php'); exit; }

$pdo->prepare('UPDATE bookings SET status=? WHERE id=?')->execute([$status,$id]);
header('Location: dashboard.php'); exit;
?>
