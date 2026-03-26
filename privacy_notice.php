<?php
require_once 'includes/auth.php';
if (!isLoggedIn()) redirect('login.php');
?>
<?php require_once 'includes/header.php'; ?>

<div class="page-header">
    <?php require_once 'includes/steps.php'; renderSteps(1); ?>
    <h1>Privacy Notice</h1>
    <p class="page-subtitle">Please read how we collect and use your data. Click each section to expand it.</p>
</div>

<div class="notice-grid">

    <details class="notice-card" open>
        <summary>
            <span class="notice-icon">📋</span>
            <span class="notice-title">What data do we collect?</span>
            <span class="notice-chevron">&#8250;</span>
        </summary>
        <div class="notice-body">
            <p>We only collect <strong>four pieces of information</strong>:</p>
            <ul>
                <li><strong>Full name</strong> — so we know who you are</li>
                <li><strong>Email address</strong> — so we can contact you</li>
                <li><strong>Organisation</strong> — so we understand your context</li>
                <li><strong>Reason for use</strong> — so we can serve you better</li>
            </ul>
            <div class="notice-callout">
                Compare this to Cambridge Analytica, which collected <strong>570 data points</strong> per person.
                We collect <strong>4</strong> — a 99% reduction.
            </div>
        </div>
    </details>

    <details class="notice-card">
        <summary>
            <span class="notice-icon">🎯</span>
            <span class="notice-title">Why do we collect it?</span>
            <span class="notice-chevron">&#8250;</span>
        </summary>
        <div class="notice-body">
            <p>Each field has a clear, specific purpose and nothing more:</p>
            <ul>
                <li><strong>Name</strong> — to personalise your experience</li>
                <li><strong>Email</strong> — for account login and notifications you request</li>
                <li><strong>Organisation</strong> — to understand how the app is being used</li>
                <li><strong>Reason for use</strong> — to improve our service for your needs</li>
            </ul>
            <p>This follows the GDPR principle of <strong>purpose limitation</strong> — data is only used for the reason it was collected.</p>
        </div>
    </details>

    <details class="notice-card">
        <summary>
            <span class="notice-icon">🤝</span>
            <span class="notice-title">Who do we share it with?</span>
            <span class="notice-chevron">&#8250;</span>
        </summary>
        <div class="notice-body">
            <p>Your data is <strong>never sold</strong> and never shared with third parties without your explicit consent.</p>
            <p>You will be asked separately on the next screen which (if any) optional sharing you agree to. You are free to say no to all of them — the service will still work fully.</p>
        </div>
    </details>

    <details class="notice-card">
        <summary>
            <span class="notice-icon">⏳</span>
            <span class="notice-title">How long do we keep it?</span>
            <span class="notice-chevron">&#8250;</span>
        </summary>
        <div class="notice-body">
            <p>We retain your data only as long as your account is active. If you delete your account, all of your data is permanently removed within <strong>30 days</strong>.</p>
            <p>This follows the GDPR principle of <strong>storage limitation</strong>.</p>
        </div>
    </details>

    <details class="notice-card">
        <summary>
            <span class="notice-icon">🔐</span>
            <span class="notice-title">Your rights</span>
            <span class="notice-chevron">&#8250;</span>
        </summary>
        <div class="notice-body">
            <p>Under GDPR, you have the right to:</p>
            <ul>
                <li><strong>Access</strong> — request a copy of your data</li>
                <li><strong>Rectify</strong> — correct any inaccurate data</li>
                <li><strong>Erase</strong> — request deletion ("right to be forgotten")</li>
                <li><strong>Withdraw consent</strong> — at any time, without penalty</li>
            </ul>
        </div>
    </details>

</div>

<div class="step-nav">
    <a href="dashboard.php" class="btn btn-outline">← Back to Dashboard</a>
    <a href="consent.php" class="btn btn-primary">I understand — Continue →</a>
</div>

<?php require_once 'includes/footer.php'; ?>