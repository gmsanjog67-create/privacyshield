<?php
require_once 'includes/auth.php';
if (!isLoggedIn()) redirect('login.php');
if (!isset($_SESSION['consent'])) redirect('consent.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $org   = trim($_POST['organisation'] ?? '');
    $reason = trim($_POST['reason_for_use'] ?? '');

    if (empty($name) || empty($email) || empty($org) || empty($reason)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Store in session for review step
        $_SESSION['form_data'] = [
            'full_name'     => $name,
            'email'         => $email,
            'organisation'  => $org,
            'reason_for_use'=> $reason,
        ];
        redirect('review.php');
    }
}

$saved = $_SESSION['form_data'] ?? [];
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-header">
    <?php require_once 'includes/steps.php'; renderSteps(3); ?>
    <h1>Your Information</h1>
    <p class="page-subtitle">We only ask for what we truly need — nothing more.</p>
</div>

<?php if ($error): ?>
    <div class="alert alert-error"><?= sanitize($error) ?></div>
<?php endif; ?>

<form method="POST" action="data_entry.php" class="data-form">

    <div class="form-group">
        <label for="full_name">Full Name</label>
        <span class="field-why">Why we ask: to personalise your experience</span>
        <input type="text" id="full_name" name="full_name"
               value="<?= sanitize($saved['full_name'] ?? '') ?>"
               placeholder="Jane Smith" required>
    </div>

    <div class="form-group">
        <label for="email">Email Address</label>
        <span class="field-why">Why we ask: for account login and notifications you request</span>
        <input type="email" id="email" name="email"
               value="<?= sanitize($saved['email'] ?? '') ?>"
               placeholder="jane@example.com" required>
    </div>

    <div class="form-group">
        <label for="organisation">Organisation</label>
        <span class="field-why">Why we ask: to understand how this app is being used</span>
        <input type="text" id="organisation" name="organisation"
               value="<?= sanitize($saved['organisation'] ?? '') ?>"
               placeholder="University of Sheffield" required>
    </div>

    <div class="form-group">
        <label for="reason_for_use">Reason for Use</label>
        <span class="field-why">Why we ask: to improve the service for your specific needs</span>
        <textarea id="reason_for_use" name="reason_for_use"
                  rows="4" placeholder="e.g. Academic research on privacy-aware systems" required><?= sanitize($saved['reason_for_use'] ?? '') ?></textarea>
    </div>

    <div class="data-minimization-note">
        <span>🛡️</span>
        <p><strong>Data minimisation in action:</strong> This form collects exactly 4 fields. Cambridge Analytica collected 570 per person. Every field above has a stated purpose — if we cannot justify it, we do not ask for it.</p>
    </div>

    <div class="step-nav">
        <a href="consent.php" class="btn btn-outline">← Back</a>
        <button type="submit" class="btn btn-primary">Review My Submission →</button>
    </div>
</form>

<?php require_once 'includes/footer.php'; ?>