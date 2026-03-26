<?php
require_once 'includes/auth.php';
require_once 'includes/audit.php';
if (!isLoggedIn()) redirect('login.php');

$uid     = $_SESSION['user']['id'];
$entries = getAuditLog($uid);
$submitted = isset($_GET['submitted']);

// Action label map for human-readable display
$action_labels = [
    'consent_choices_made'   => ['icon' => '🔒', 'label' => 'Consent choices saved'],
    'submission_completed'   => ['icon' => '✅', 'label' => 'Submission completed'],
    'login'                  => ['icon' => '🔑', 'label' => 'Logged in'],
    'logout'                 => ['icon' => '👋', 'label' => 'Logged out'],
];
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-header">
    <?php require_once 'includes/steps.php'; renderSteps(5); ?>
    <h1>Your Audit Log</h1>
    <p class="page-subtitle">A full, timestamped record of every privacy decision you have made.</p>
</div>

<?php if ($submitted): ?>
    <div class="alert alert-success">
        ✅ Your submission was saved successfully. Your audit log has been updated below.
    </div>
<?php endif; ?>

<?php if (empty($entries)): ?>
    <div class="empty-log">
        <span>📭</span>
        <p>No activity recorded yet. Complete the privacy flow to see entries here.</p>
        <a href="privacy_notice.php" class="btn btn-primary">Start Privacy Flow →</a>
    </div>
<?php else: ?>
    <div class="audit-table-wrap">
        <table class="audit-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date &amp; Time</th>
                    <th>Action</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($entries as $i => $entry):
                    $meta = $action_labels[$entry['action']] ?? ['icon' => '📌', 'label' => ucwords(str_replace('_', ' ', $entry['action']))];
                ?>
                <tr>
                    <td class="audit-num"><?= count($entries) - $i ?></td>
                    <td class="audit-time">
                        <span class="audit-date"><?= date('d M Y', strtotime($entry['created_at'])) ?></span>
                        <span class="audit-clock"><?= date('H:i:s', strtotime($entry['created_at'])) ?></span>
                    </td>
                    <td class="audit-action">
                        <span class="audit-icon"><?= $meta['icon'] ?></span>
                        <?= sanitize($meta['label']) ?>
                    </td>
                    <td class="audit-detail"><?= sanitize($entry['detail']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<div class="step-nav" style="margin-top: 2rem;">
    <a href="dashboard.php" class="btn btn-outline">← Back to Dashboard</a>
    <a href="privacy_notice.php" class="btn btn-primary">Start New Submission →</a>
</div>

<?php require_once 'includes/footer.php'; ?>