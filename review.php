<?php
require_once 'includes/auth.php';
require_once 'includes/audit.php';
if (!isLoggedIn()) redirect('login.php');
if (!isset($_SESSION['form_data'])) redirect('data_entry.php');
if (!isset($_SESSION['consent']))   redirect('consent.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'includes/db.php';

    $uid  = $_SESSION['user']['id'];
    $data = $_SESSION['form_data'];
    $con  = $_SESSION['consent'];

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            "INSERT INTO submissions (user_id, full_name, email, organisation, reason_for_use)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $uid,
            $data['full_name'],
            $data['email'],
            $data['organisation'],
            $data['reason_for_use'],
        ]);
        $submission_id = $pdo->lastInsertId();

        $stmt2 = $pdo->prepare(
            "INSERT INTO consents
                (submission_id, consent_analytics, consent_marketing, consent_third_party,
                 consent_org_experience, consent_org_private_info)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt2->execute([
            $submission_id,
            $con['analytics'],
            $con['marketing'],
            $con['third_party'],
            $con['org_experience'],
            $con['org_private_info'],
        ]);

        logAudit($uid, 'submission_completed', "Submission ID #{$submission_id} saved successfully.");

        $pdo->commit();

        unset($_SESSION['form_data'], $_SESSION['consent']);
        redirect('audit_log.php?submitted=1');

    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Submission error: " . $e->getMessage());
        $db_error = 'Something went wrong saving your submission. Please try again.';
    }
}

$data = $_SESSION['form_data'];
$con  = $_SESSION['consent'];

function badge($val) {
    return $val
        ? '<span class="badge badge-yes">✓ Allowed</span>'
        : '<span class="badge badge-no">✗ Not allowed</span>';
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-header">
    <?php require_once 'includes/steps.php'; renderSteps(4); ?>
    <h1>Review Your Submission</h1>
    <p class="page-subtitle">Check everything below before you submit. You can go back and change anything.</p>
</div>

<?php if (!empty($db_error)): ?>
    <div class="alert alert-error"><?= sanitize($db_error) ?></div>
<?php endif; ?>

<div class="review-grid">

    <div class="review-section">
        <div class="review-section-header">
            <h2>📋 Your Information</h2>
            <a href="data_entry.php" class="btn btn-outline btn-sm">Edit</a>
        </div>
        <table class="review-table">
            <tr><th>Full Name</th><td><?= sanitize($data['full_name']) ?></td></tr>
            <tr><th>Email</th><td><?= sanitize($data['email']) ?></td></tr>
            <tr><th>Organisation</th><td><?= sanitize($data['organisation']) ?></td></tr>
            <tr><th>Reason for Use</th><td><?= sanitize($data['reason_for_use']) ?></td></tr>
        </table>
    </div>

    <div class="review-section">
        <div class="review-section-header">
            <h2>🔒 Your Consent Choices</h2>
            <a href="consent.php" class="btn btn-outline btn-sm">Edit</a>
        </div>
        <table class="review-table">
            <tr>
                <th colspan="2" class="review-subheading">General</th>
            </tr>
            <tr>
                <th>Usage Analytics</th>
                <td><?= badge($con['analytics']) ?></td>
            </tr>
            <tr>
                <th>Marketing Emails</th>
                <td><?= badge($con['marketing']) ?></td>
            </tr>
            <tr>
                <th>Third-Party Sharing</th>
                <td><?= badge($con['third_party']) ?></td>
            </tr>
            <tr>
                <th colspan="2" class="review-subheading">Organisation Data</th>
            </tr>
            <tr>
                <th>Use Org Info for Experience</th>
                <td><?= badge($con['org_experience']) ?></td>
            </tr>
            <tr>
                <th>Use Org Private Information</th>
                <td><?= badge($con['org_private_info']) ?></td>
            </tr>
        </table>
    </div>

</div>

<div class="review-confirm-box">
    <p>By clicking <strong>Submit</strong>, you confirm that the information above is correct and that you have read the <a href="privacy_notice.php">Privacy Notice</a>.</p>
</div>

<form method="POST" action="review.php">
    <div class="step-nav">
        <a href="data_entry.php" class="btn btn-outline">← Go Back &amp; Edit</a>
        <button type="submit" class="btn btn-primary">✓ Confirm &amp; Submit</button>
    </div>
</form>

<?php require_once 'includes/footer.php'; ?>