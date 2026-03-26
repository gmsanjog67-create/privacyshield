<?php
require_once 'includes/auth.php';
require_once 'includes/audit.php';
require_once 'includes/db.php';
if (!isLoggedIn()) redirect('login.php');

$uid     = $_SESSION['user']['id'];
$success = '';

// Fetch the user's most recent consent record
$stmt = $pdo->prepare(
    "SELECT c.* FROM consents c
     JOIN submissions s ON c.submission_id = s.id
     WHERE s.user_id = ?
     ORDER BY c.recorded_at DESC
     LIMIT 1"
);
$stmt->execute([$uid]);
$current = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new = [
        'analytics'        => isset($_POST['analytics'])        ? 1 : 0,
        'marketing'        => isset($_POST['marketing'])        ? 1 : 0,
        'third_party'      => isset($_POST['third_party'])      ? 1 : 0,
        'org_experience'   => isset($_POST['org_experience'])   ? 1 : 0,
        'org_private_info' => isset($_POST['org_private_info']) ? 1 : 0,
    ];

    if ($current) {
        // Update existing consent record
        $stmt2 = $pdo->prepare(
            "UPDATE consents SET
                consent_analytics        = ?,
                consent_marketing        = ?,
                consent_third_party      = ?,
                consent_org_experience   = ?,
                consent_org_private_info = ?,
                recorded_at              = NOW()
             WHERE id = ?"
        );
        $stmt2->execute([
            $new['analytics'],
            $new['marketing'],
            $new['third_party'],
            $new['org_experience'],
            $new['org_private_info'],
            $current['id'],
        ]);
    }

    // Build audit detail showing what changed
    $labels = [
        'analytics'        => 'Usage Analytics',
        'marketing'        => 'Marketing Emails',
        'third_party'      => 'Third-Party Sharing',
        'org_experience'   => 'Org — Improve Experience',
        'org_private_info' => 'Org — Private Info',
    ];
    $changes = [];
    foreach ($labels as $key => $label) {
        $old_val = $current ? (int)$current["consent_{$key}"] : 0;
        if ($old_val !== $new[$key]) {
            $changes[] = $label . ': ' . ($old_val ? 'Allowed → Withdrawn' : 'Withdrawn → Allowed');
        }
    }
    $detail = empty($changes) ? 'No changes made.' : implode('; ', $changes);
    logAudit($uid, 'consent_updated', $detail);

    $current = array_merge(is_array($current) ? $current : [], [
        'consent_analytics'        => $new['analytics'],
        'consent_marketing'        => $new['marketing'],
        'consent_third_party'      => $new['third_party'],
        'consent_org_experience'   => $new['org_experience'],
        'consent_org_private_info' => $new['org_private_info'],
    ]);
    $success = 'Your consent preferences have been updated and logged.';
}

// Default all off if no consent record exists
$vals = [
    'analytics'        => $current['consent_analytics']        ?? 0,
    'marketing'        => $current['consent_marketing']        ?? 0,
    'third_party'      => $current['consent_third_party']      ?? 0,
    'org_experience'   => $current['consent_org_experience']   ?? 0,
    'org_private_info' => $current['consent_org_private_info'] ?? 0,
];
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-header">
    <h1>Manage My Consent</h1>
    <p class="page-subtitle">Update or withdraw your consent choices at any time. Every change is logged in your audit trail.</p>
</div>

<?php if (!$current && !$success): ?>
    <div class="alert alert-error">You have no recorded submissions yet. Complete the <a href="privacy_notice.php">privacy flow</a> first to set your initial consent choices.</div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success">✅ <?= sanitize($success) ?></div>
<?php endif; ?>

<form method="POST" action="manage_consent.php" class="consent-form">

    <div class="consent-group-label">General</div>

    <div class="consent-card">
        <div class="consent-info">
            <div class="consent-label">
                <span class="consent-icon">📊</span>
                <div>
                    <strong>Usage Analytics</strong>
                    <p>Anonymous statistics on app usage to help us improve. No personal data included.</p>
                </div>
            </div>
            <label class="toggle">
                <input type="checkbox" name="analytics" <?= $vals['analytics'] ? 'checked' : '' ?>>
                <span class="toggle-track"><span class="toggle-thumb"></span></span>
            </label>
        </div>
    </div>

    <div class="consent-card">
        <div class="consent-info">
            <div class="consent-label">
                <span class="consent-icon">📧</span>
                <div>
                    <strong>Marketing Emails</strong>
                    <p>Occasional product updates and news. Unsubscribe at any time.</p>
                </div>
            </div>
            <label class="toggle">
                <input type="checkbox" name="marketing" <?= $vals['marketing'] ? 'checked' : '' ?>>
                <span class="toggle-track"><span class="toggle-thumb"></span></span>
            </label>
        </div>
    </div>

    <div class="consent-card">
        <div class="consent-info">
            <div class="consent-label">
                <span class="consent-icon">🔗</span>
                <div>
                    <strong>Third-Party Sharing</strong>
                    <p>Anonymised data shared with trusted research partners only. Never sold.</p>
                </div>
            </div>
            <label class="toggle">
                <input type="checkbox" name="third_party" <?= $vals['third_party'] ? 'checked' : '' ?>>
                <span class="toggle-track"><span class="toggle-thumb"></span></span>
            </label>
        </div>
    </div>

    <div class="consent-group-label" style="margin-top: 1.25rem;">Organisation Data</div>

    <div class="consent-card consent-card-org">
        <div class="consent-info">
            <div class="consent-label">
                <span class="consent-icon">🏢</span>
                <div>
                    <strong>Use Organisation Info to Improve Your Experience</strong>
                    <p>Your organisation name used internally to personalise content. Never shared.</p>
                    <span class="consent-tag">Organisation data</span>
                </div>
            </div>
            <label class="toggle">
                <input type="checkbox" name="org_experience" <?= $vals['org_experience'] ? 'checked' : '' ?>>
                <span class="toggle-track"><span class="toggle-thumb"></span></span>
            </label>
        </div>
    </div>

    <div class="consent-card consent-card-org">
        <div class="consent-info">
            <div class="consent-label">
                <span class="consent-icon">🔒</span>
                <div>
                    <strong>Use Organisation Private Information</strong>
                    <p>Additional private org details processed only for your stated purpose.</p>
                    <span class="consent-tag consent-tag-sensitive">Sensitive — private info</span>
                </div>
            </div>
            <label class="toggle">
                <input type="checkbox" name="org_private_info" <?= $vals['org_private_info'] ? 'checked' : '' ?>>
                <span class="toggle-track"><span class="toggle-thumb"></span></span>
            </label>
        </div>
    </div>

    <div class="consent-note">
        <span>📋</span>
        <p>Every change you make here is timestamped and saved to your personal <a href="audit_log.php" style="color:var(--accent)">audit log</a>.</p>
    </div>

    <div class="step-nav">
        <a href="dashboard.php" class="btn btn-outline">← Back to Dashboard</a>
        <button type="submit" class="btn btn-primary">Save Changes</button>
    </div>
</form>

<?php require_once 'includes/footer.php'; ?>