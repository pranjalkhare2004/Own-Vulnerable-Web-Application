<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?><?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1><?php echo APP_NAME; ?></h1>
            <p class="subtitle">⚠️ Pranjal's Security Testing Environment - For Learning Purposes Only ⚠️</p>
            <nav class="nav">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="vulnerabilities/sqli.php">SQL Injection</a></li>
                        <li><a href="vulnerabilities/xss.php">XSS</a></li>
                        <li><a href="vulnerabilities/command_injection.php">Command Injection</a></li>
                        <li><a href="setup.php">Setup Database</a></li>
                        <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="setup.php">Setup Database</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </header>
        <main class="main-content">
