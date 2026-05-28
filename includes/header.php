<?php
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="dashboard.php"><?= e(APP_NAME); ?></a>
    <button class="menu-toggle" type="button" aria-label="Toggle menu">☰</button>
    <nav class="nav">
        <?php if (!empty($_SESSION['admin_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="add_student.php">Add Student</a>
            <a href="view_students.php">View Students</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.querySelector('.menu-toggle');
        const nav = document.querySelector('.nav');
        if (toggle && nav) {
            toggle.addEventListener('click', function () {
                nav.classList.toggle('show');
            });
        }
    });
</script>
