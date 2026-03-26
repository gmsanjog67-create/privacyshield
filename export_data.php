<?php
require_once 'includes/auth.php';
require_once 'includes/audit.php';
require_once 'includes/db.php';
if (!isLoggedIn()) redirect('login.php');

$uid = $_SESSION['user']['id'];

// If download requested, serve JSON file
if (isset($_GET['download'])) {

    // Fetch user profile
    $stmt = $pdo->prepare("SELECT id, email, created_at FROM users WHERE id = ?");
    $stmt->execute([$uid]);
    $user = $stmt->fetch();

    // Fetch all submissions
    $stmt2 = $pdo->prepare("SELECT * FROM submissions WHERE user_id = ? ORDER BY submitted_at DESC");
    $stmt2->execute([$uid]);
    $submissions = $stmt2->fetchAll();

    // Fetch consents per submission
    $export = [
        'exported_at'  => date('Y-m-d\TH:i:s\Z'),
        'gdpr_basis'   => 'GDPR Article 20 — Right to Data Portability',
        'account'      => [
            'id'         => $user['id'],
            'email'      => $user['email'],
            'created_at' => $user['created_at'],
        ],
        'submissions'  => [],
        'audit_log'    => [],
    ];

    foreach ($submissions as $sub) {
        $stmt3 = $pdo->prepare("SELECT * FROM consents WHERE submission_id = ?");
        $stmt3->execute([$sub['id']]);
        $consents = $stmt3->fetch();

        $export['submissions'][] = [
            'id'            => $sub['id'],
            'submitted_at'  => $sub['submitted_at'],
            'full_name'     => $sub['full_name'],
            'email'         => $sub['email'],
            'organisation'  => $sub['organisation'],
            'reason_for_use'=> $sub['reason_for_use'],
            'consents'      => $consents ? [
                'analytics'        => (bool)$consents['consent_analytics'],
                'marketing'        => (bool)$consents['consent_marketing'],
                'third_party'      => (bool)$consents['consent_third_party'],
                'org_experience'   => (bool)$consents['consent_org_experience'],
                'org_private_info' => (bool)$consents['consent_org_private_info'],
            ] : null,
        ];
    }

    // Fetch audit log
    $stmt4 = $pdo->prepare("SELECT action, detail, created_at FROM audit_log WHERE user_id = ? ORDER BY created_at DESC");
    $stmt4->execute([$uid]);
    $export['audit_log'] = $stmt4->fetchAll();

    logAudit($uid, 'data_exported', 'User downloaded their full data export as JSON (GDPR Article 20).');

    header('Content-Type: application/json');
    header('Content-Disposition: attachment; filename="privacyshield_my_data_' . date('Y-m-d') . '.json"');
    echo json_encode($export, JSON_PRETTY_PRINT);
    exit;
}

// Count records to show user what will be exported
$stmt = $pdo->prepare("SELECT COUNT(*) FROM submissions WHERE user_id = ?");
$stmt->execute([$uid]);
$submission_count = $stmt->fetchColumn();

$stmt2 = $pdo->prepare("SELECT COUNT(*) FROM audit_log WHERE user_id = ?");
$stmt2->execute([$uid]);
$log_count = $stmt2->fetchColumn();
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-header">
    <h1>Export My Data</h1>
    <p class="page-subtitle">Download everything PrivacyShield holds about you as a JSON file — your right under GDPR Article 20.</p>
</div>

<div class="export-card">

    <div class="export-summary">
        <div class="export-stat">
            <span class="export-stat-num"><?= $submission_count ?></span>
            <span class="export-stat-label">Submissions</span>
        </div>
        <div class="export-stat">
            <span class="export-stat-num"><?= $log_count ?></span>
            <span class="export-stat-label">Audit log entries</span>
        </div>
        <div class="export-stat">
            <span class="export-stat-num">1</span>
            <span class="export-stat-label">Account record</span>
        </div>
    </div>

    <div class="export-info">
        <p>Your export will include:</p>
        <ul>
            <li>Your account email and registration date</li>
            <li>All form submissions (name, email, organisation, reason for use)</li>
            <li>All consent decisions recorded per submission</li>
            <li>Your complete timestamped audit log</li>
        </ul>
        <p>The file is formatted as <strong>JSON</strong> — a standard, machine-readable format that can be opened in any text editor or imported into other services.</p>
    </div>

    <div class="export-gdpr-note">
        <span>📜</span>
        <p>This feature implements your <strong>GDPR Article 20 right to data portability</strong>. You are entitled to receive your personal data in a structured, commonly used, and machine-readable format.</p>
    </div>

    <div class="step-nav">
        <a href="dashboard.php" class="btn btn-outline">← Back to Dashboard</a>
        <a href="export_data.php?download=1" class="btn btn-primary">⬇ Download My Data (JSON)</a>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>