<?php
require_once 'includes/auth.php';
require_once 'includes/audit.php';
if (!isLoggedIn()) redirect('login.php');

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (empty($password)) {
        $error = 'Please enter your password to confirm deletion.';
    } elseif ($confirm !== 'DELETE') {
        $error = 'You must type DELETE exactly to confirm.';
    } else {
        require_once 'includes/db.php';
        $uid = $_SESSION['user']['id'];

        // Verify password before deleting
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$uid]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            $error = 'Incorrect password. Account not deleted.';
        } else {
            // Log before deleting (audit entry will cascade-delete with the user)
            logAudit($uid, 'account_deletion_requested', 'User requested full account and data erasure under GDPR Article 17.');

            // Delete user — CASCADE will remove submissions, consents, audit_log
            $stmt2 = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt2->execute([$uid]);

            // Destroy session fully
            logout();
            header("Location: index.php?deleted=1");
            exit;
        }
    }
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-header">
    <h1>Delete My Account</h1>
    <p class="page-subtitle">Permanently erase all your data from PrivacyShield under your GDPR right to erasure.</p>
</div>

<div class="danger-zone">

    <div class="danger-warning">
        <span class="danger-icon">⚠️</span>
        <div>
            <strong>This action is permanent and cannot be undone.</strong>
            <p>Deleting your account will immediately remove:</p>
            <ul>
                <li>Your login credentials</li>
                <li>All form submissions you have made</li>
                <li>All consent choices recorded</li>
                <li>Your full audit log</li>
            </ul>
            <p>This is your right under <strong>GDPR Article 17 — Right to Erasure</strong>.</p>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= sanitize($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="delete_account.php" class="danger-form">
        <div class="form-group">
            <label for="password">Enter your current password to confirm</label>
            <input type="password" id="password" name="password" placeholder="Your password" required>
        </div>
        <div class="form-group">
            <label for="confirm">Type <strong>DELETE</strong> to confirm</label>
            <input type="text" id="confirm" name="confirm" placeholder="DELETE" autocomplete="off" required>
        </div>
        <div class="danger-actions">
            <a href="dashboard.php" class="btn btn-outline">← Cancel</a>
            <button type="submit" class="btn btn-danger">Permanently Delete My Account</button>
        </div>
    </form>

</div>

<?php require_once 'includes/footer.php'; ?>