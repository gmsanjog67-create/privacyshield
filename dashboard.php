<?php
require_once 'includes/auth.php';
require_once 'includes/audit.php';
if (!isLoggedIn()) redirect('login.php');

$uid         = $_SESSION['user']['id'];
$recent_logs = array_slice(getAuditLog($uid), 0, 3);

// Show deleted confirmation if redirected from delete_account
$deleted = isset($_GET['deleted']);
?>
<?php require_once 'includes/header.php'; ?>

<?php if ($deleted): ?>
    <div class="alert alert-success">Your account has been permanently deleted. All data has been erased.</div>
<?php endif; ?>

<div class="dashboard-header">
    <div>
        <h1>Dashboard</h1>
        <p class="page-subtitle">Welcome back, <strong><?= sanitize($_SESSION['user']['email']) ?></strong></p>
    </div>
    <a href="privacy_notice.php" class="btn btn-primary">+ New Submission</a>
</div>

<h2 class="section-title">Privacy Flow</h2>
<div class="dashboard-grid">
    <a href="privacy_notice.php" class="card card-link">
        <div class="card-step">Step 1</div>
        <div class="card-icon">📋</div>
        <h3>Privacy Notice</h3>
        <p>Read how we collect and use your data in plain English.</p>
    </a>
    <a href="consent.php" class="card card-link">
        <div class="card-step">Step 2</div>
        <div class="card-icon">🔒</div>
        <h3>Consent Choices</h3>
        <p>Choose exactly what you are and aren't comfortable sharing.</p>
    </a>
    <a href="data_entry.php" class="card card-link">
        <div class="card-step">Step 3</div>
        <div class="card-icon">📝</div>
        <h3>Your Information</h3>
        <p>We collect only 4 fields — name, email, organisation, and reason.</p>
    </a>
    <a href="review.php" class="card card-link">
        <div class="card-step">Step 4</div>
        <div class="card-icon">🔍</div>
        <h3>Review</h3>
        <p>See a full summary of your choices before you submit.</p>
    </a>
    <a href="audit_log.php" class="card card-link">
        <div class="card-step">Step 5</div>
        <div class="card-icon">📜</div>
        <h3>Audit Log</h3>
        <p>A timestamped record of every privacy decision you have made.</p>
    </a>
</div>

<h2 class="section-title" style="margin-top:2.5rem;">Your Rights (GDPR)</h2>
<div class="dashboard-grid">
    <a href="manage_consent.php" class="card card-link">
        <div class="card-icon">✏️</div>
        <h3>Manage Consent</h3>
        <p>Update or withdraw your consent choices at any time. Every change is logged.</p>
        <span class="card-badge">Article 7</span>
    </a>
    <a href="export_data.php" class="card card-link">
        <div class="card-icon">⬇️</div>
        <h3>Export My Data</h3>
        <p>Download everything we hold about you as a JSON file.</p>
        <span class="card-badge">Article 20</span>
    </a>
    <a href="delete_account.php" class="card card-link card-danger">
        <div class="card-icon">🗑️</div>
        <h3>Delete My Account</h3>
        <p>Permanently erase all your data from PrivacyShield.</p>
        <span class="card-badge card-badge-danger">Article 17</span>
    </a>
</div>

<h2 class="section-title" style="margin-top:2.5rem;">Recent Activity</h2>
<?php if (empty($recent_logs)): ?>
    <div class="empty-log">
        <span>📭</span>
        <p>No activity yet. <a href="privacy_notice.php">Start the privacy flow</a> to get started.</p>
    </div>
<?php else: ?>
    <div class="audit-table-wrap">
        <table class="audit-table">
            <thead>
                <tr><th>Date &amp; Time</th><th>Action</th><th>Detail</th></tr>
            </thead>
            <tbody>
                <?php foreach ($recent_logs as $entry): ?>
                <tr>
                    <td class="audit-time">
                        <span class="audit-date"><?= date('d M Y', strtotime($entry['created_at'])) ?></span>
                        <span class="audit-clock"><?= date('H:i:s', strtotime($entry['created_at'])) ?></span>
                    </td>
                    <td class="audit-action"><?= sanitize(ucwords(str_replace('_', ' ', $entry['action']))) ?></td>
                    <td class="audit-detail"><?= sanitize($entry['detail']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div style="margin-top:0.75rem;">
        <a href="audit_log.php" class="btn btn-outline">View full audit log</a>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>