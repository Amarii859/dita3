<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Welcome to the Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    
</head>
<body>
<div class="container">
    <h1>Welcome to the Shop</h1>
    <p class="lead">Please login or signup to manage products.</p>
    <a href="login.php" class="btn btn-primary me-3 px-4">Login</a>
    <a href="signup.php" class="btn btn-success px-4">Signup</a>
</div>
</body>
</html>
