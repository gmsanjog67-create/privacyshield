<?php
require_once 'includes/auth.php';
require_once 'includes/audit.php';
if (!isLoggedIn()) redirect('login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['consent'] = [
        'analytics'        => isset($_POST['analytics'])        ? 1 : 0,
        'marketing'        => isset($_POST['marketing'])        ? 1 : 0,
        'third_party'      => isset($_POST['third_party'])      ? 1 : 0,
        'org_experience'   => isset($_POST['org_experience'])   ? 1 : 0,
        'org_private_info' => isset($_POST['org_private_info']) ? 1 : 0,
    ];

    $uid = $_SESSION['user']['id'];
    $choices = [];
    if ($_SESSION['consent']['analytics'])        $choices[] = 'Usage Analytics';
    if ($_SESSION['consent']['marketing'])        $choices[] = 'Marketing Emails';
    if ($_SESSION['consent']['third_party'])      $choices[] = 'Third-Party Sharing';
    if ($_SESSION['consent']['org_experience'])   $choices[] = 'Organisation — Improve User Experience';
    if ($_SESSION['consent']['org_private_info']) $choices[] = 'Organisation — Use Private Info';
    $detail = empty($choices) ? 'No optional consents given' : 'Consented to: ' . implode(', ', $choices);

    logAudit($uid, 'consent_choices_made', $detail);
    redirect('data_entry.php');
}

$saved = $_SESSION['consent'] ?? [
    'analytics'        => 0,
    'marketing'        => 0,
    'third_party'      => 0,
    'org_experience'   => 0,
    'org_private_info' => 0,
];
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-header">
    <?php require_once 'includes/steps.php'; renderSteps(2); ?>
    <h1>Your Consent Choices</h1>
    <p class="page-subtitle">These are all <strong>optional</strong>. Turning them off will not affect your access to any feature.</p>
</div>

<form method="POST" action="consent.php" class="consent-form">

    <div class="consent-group-label">General</div>

    <div class="consent-card">
        <div class="consent-info">
            <div class="consent-label">
                <span class="consent-icon">📊</span>
                <div>
                    <strong>Usage Analytics</strong>
                    <p>Allows us to collect anonymous statistics on how the app is used, to improve it over time. No personal data is included.</p>
                </div>
            </div>
            <label class="toggle">
                <input type="checkbox" name="analytics" <?= $saved['analytics'] ? 'checked' : '' ?>>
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
                    <p>We may send you occasional product updates and news. You can unsubscribe at any time from any email.</p>
                </div>
            </div>
            <label class="toggle">
                <input type="checkbox" name="marketing" <?= $saved['marketing'] ? 'checked' : '' ?>>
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
                    <p>Allows your anonymised data to be shared with trusted research partners only. We never sell your data.</p>
                </div>
            </div>
            <label class="toggle">
                <input type="checkbox" name="third_party" <?= $saved['third_party'] ? 'checked' : '' ?>>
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
                    <p>Allows us to use your organisation name to personalise the app — for example, showing content or defaults relevant to your sector. Used internally only and never shared.</p>
                    <span class="consent-tag">Organisation data</span>
                </div>
            </div>
            <label class="toggle">
                <input type="checkbox" name="org_experience" <?= $saved['org_experience'] ? 'checked' : '' ?>>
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
                    <p>Allows us to store and process additional private details linked to your organisation (such as sector, size, or internal reference codes) that you choose to provide. Used only for the purpose stated in your submission.</p>
                    <span class="consent-tag consent-tag-sensitive">Sensitive — private info</span>
                </div>
            </div>
            <label class="toggle">
                <input type="checkbox" name="org_private_info" <?= $saved['org_private_info'] ? 'checked' : '' ?>>
                <span class="toggle-track"><span class="toggle-thumb"></span></span>
            </label>
        </div>
    </div>

    <div class="consent-note">
        <span>💡</span>
        <p>You chose to turn everything off? That is completely fine. This is <em>your</em> data and <em>your</em> choice.</p>
    </div>

    <div class="step-nav">
        <a href="privacy_notice.php" class="btn btn-outline">← Back</a>
        <button type="submit" class="btn btn-primary">Save &amp; Continue →</button>
    </div>
</form>

<?php require_once 'includes/footer.php'; ?>