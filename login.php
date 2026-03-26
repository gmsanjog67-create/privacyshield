<?php
require_once 'includes/auth.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter your email and password.';
    } elseif (loginUser($email, $password)) {
        redirect('dashboard.php');
    } else {
        $error = 'Incorrect email or password.';
    }
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="auth-card">
    <h1 class="auth-title">Welcome Back</h1>
    <p class="auth-subtitle">Login to your PrivacyShield account.</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= sanitize($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php" class="auth-form">
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                   value="<?= sanitize($_POST['email'] ?? '') ?>"
                   placeholder="you@example.com" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="Your password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-full">Login</button>
    </form>
    <p class="auth-switch">Don't have an account? <a href="index.php">Register</a></p>
</div>

<?php require_once 'includes/footer.php'; ?>