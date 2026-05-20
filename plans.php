<?php
$page_title = "Membership Plans";
include 'includes/header.php';
?>

<section class="page-hero">
    <div>
        <p class="eyebrow">Membership Plans</p>
        <h1>Pricing built for every fitness goal</h1>
        <p class="page-subtitle">Plan comparison cards with monthly/yearly concepts, status badges, and premium highlighting.</p>
    </div>
    <button type="button" data-toast="Monthly/yearly toggle concept ready">Monthly / Yearly</button>
</section>

<section class="pricing-grid">
    <div class="plan-card">
        <span class="badge">Starter</span>
        <h2>Basic Access</h2>
        <p>For students starting a regular gym routine.</p>
        <div class="price">INR 799</div>
        <ul class="feature-list">
            <li>Gym floor access</li>
            <li>Basic attendance tracking</li>
            <li>Monthly BMI check</li>
        </ul>
        <a class="btn secondary" href="members.php">Assign Plan</a>
    </div>
    <div class="plan-card featured">
        <span class="badge success">Most Popular</span>
        <h2>Pro Fitness</h2>
        <p>Premium plan with trainer and workout support.</p>
        <div class="price">INR 1,499</div>
        <ul class="feature-list">
            <li>Trainer consultation</li>
            <li>Workout planner</li>
            <li>Diet recommendations</li>
        </ul>
        <a class="btn" href="members.php">Choose Premium</a>
    </div>
    <div class="plan-card">
        <span class="badge warn">Advanced</span>
        <h2>Athlete Plan</h2>
        <p>For serious members tracking performance.</p>
        <div class="price">INR 2,299</div>
        <ul class="feature-list">
            <li>Progress reviews</li>
            <li>Custom training split</li>
            <li>Priority trainer slots</li>
        </ul>
        <a class="btn secondary" href="members.php">Assign Plan</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
