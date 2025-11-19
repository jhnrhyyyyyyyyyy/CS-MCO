<?php
session_start();
require 'db.php';

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $password = trim($_POST['password']); // now users provide their password

    if (empty($password)) {
        $error = "Please enter a password!";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email=?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $error = "Email already registered!";
        } else {
            // Insert new user
            $stmt = $pdo->prepare("INSERT INTO users (name, email, role, password) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$name, $email, $role, $password])) {
                $success = "Account created successfully! You can now login.";
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>CSHub: Faculty and Student Consultation Scheduling System - Register</title>
<style>
/* Background Gradient Animation */
body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(-45deg, #6a11cb, #2575fc, #43e97b, #f9d423);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #fff;
}
@keyframes gradientBG {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}

/* Registration Container */
.auth-container {
    background: rgba(255,255,255,0.95);
    padding: 40px 35px;
    border-radius: 16px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    max-width: 450px;
    width: 90%;
    text-align: center;
    color: #333;
}

.auth-container h2 {
    font-size: 32px;
    color: #1976d2;
    margin-bottom: 10px;
    font-weight: 700;
}

.auth-container p {
    font-size: 14px;
    color: #555;
    margin-bottom: 25px;
}

/* Alerts */
.alert {
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 6px;
    font-weight: 600;
}
.alert-error { background-color: #fdecea; color: #b71c1c; }
.alert-success { background-color: #e8f5e9; color: #2e7d32; }

/* Form Labels */
form label {
    display: block;
    text-align: left;
    margin-bottom: 5px;
    font-weight: 600;
}

/* Form Inputs */
form input, form select {
    width: 100%;
    padding: 14px;
    margin-bottom: 18px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
    box-sizing: border-box;
    transition: border 0.3s, box-shadow 0.3s;
}
form input:focus, form select:focus {
    border-color: #1976d2;
    box-shadow: 0 0 8px rgba(25, 118, 210, 0.4);
    outline: none;
}

/* Submit Button */
form button {
    width: 100%;
    padding: 14px;
    background-color: #1976d2;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(25, 118, 210, 0.4);
}
form button:hover {
    background-color: #1565c0;
    box-shadow: 0 8px 20px rgba(25, 118, 210, 0.6);
    transform: translateY(-2px);
}

/* Links inside form */
.auth-container a {
    color: #1976d2;
    text-decoration: none;
}
.auth-container a:hover {
    text-decoration: underline;
}

/* Responsive */
@media (max-width: 500px) {
    .auth-container {
        padding: 30px 20px;
    }
    .auth-container h2 {
        font-size: 28px;
    }
    form input, form button {
        font-size: 14px;
        padding: 12px;
    }
}
</style>
</head>
<body>
<div class="auth-container">
    <h2>CSHub</h2>
    <p>Faculty and Student Consultation Scheduling System</p>

    <?php if($error): ?>
        <div class="alert alert-error"><?=htmlspecialchars($error)?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="alert alert-success"><?=htmlspecialchars($success)?></div>
    <?php endif; ?>

    <form method="post">
        <label>Name</label>
        <input type="text" name="name" required placeholder="Enter your full name">

        <label>Email</label>
        <input type="email" name="email" required placeholder="Enter your email">

        <label>Password</label>
        <input type="password" name="password" required placeholder="Enter a password">

        <label>Role</label>
        <select name="role" required>
            <option value="">Select role</option>
            <option value="student">Student</option>
            <option value="faculty">Faculty</option>
        </select>

        <button type="submit">Register</button>
    </form>
    <p style="margin-top:15px;">
        Already have an account? <a href="index.php">Login here</a>
    </p>
</div>
</body>
</html>
