<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if (!$email || !$password) {
    $_SESSION['error'] = 'Email and password are required';
    header('Location: index.php');
    exit;
}

// Check user in database
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
$stmt->execute([$email, $password]);
$user = $stmt->fetch();

if (!$user) {
    $_SESSION['error'] = 'Invalid email or password';
    header('Location: index.php');
    exit;
}

// Login successful
$_SESSION['user_id'] = $user['id'];
$_SESSION['role'] = $user['role'];
header('Location: dashboard.php');
exit;
