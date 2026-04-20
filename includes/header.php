<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>CommunityConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">CommunityConnect</a>

        <div>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="services.php" class="btn btn-light btn-sm">Services</a>
                <a href="my_requests.php" class="btn btn-warning btn-sm">My Requests</a>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-light btn-sm">Login</a>
                <a href="register.php" class="btn btn-success btn-sm">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container mt-4">