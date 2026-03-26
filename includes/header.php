<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrivacyShield</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar">
    <div class="nav-brand">&#128274; PrivacyShield</div>
    <div class="nav-links">
        <?php if (isLoggedIn()): ?>
            <span class="nav-user"><?= sanitize($_SESSION['user']['email']) ?></span>
            <a href="logout.php" class="btn btn-outline">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-outline">Login</a>
            <a href="index.php" class="btn btn-primary">Register</a>
        <?php endif; ?>
    </div>
</nav>
<main class="container">