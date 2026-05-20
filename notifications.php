<?php
$page_title = "Notifications";
include 'includes/header.php';
?>

<section class="page-hero">
    <div>
        <p class="eyebrow">Notifications</p>
        <h1>Activity center</h1>
        <p class="page-subtitle">Toast messages, reminders, real-time activity feed, and smart member nudges.</p>
    </div>
    <button type="button" data-toast="Reminder sent to inactive members">Send Reminder</button>
</section>

<section class="split-grid">
    <div class="panel">
        <div class="panel-header"><h2 class="panel-title">Reminder Cards</h2><span class="badge warn">4 pending</span></div>
        <div class="timeline">
            <div class="timeline-item"><span class="timeline-dot"></span><div><strong>Payment reminder</strong><p>Notify members with pending monthly plan payments.</p></div></div>
            <div class="timeline-item"><span class="timeline-dot"></span><div><strong>Attendance alert</strong><p>Members absent for 3 days should get a check-in message.</p></div></div>
            <div class="timeline-item"><span class="timeline-dot"></span><div><strong>BMI review</strong><p>Schedule BMI review for new members after 30 days.</p></div></div>
        </div>
    </div>
    <div class="panel">
        <div class="panel-header"><h2 class="panel-title">Live Feed</h2><span class="badge success">Realtime UI</span></div>
        <div class="timeline">
            <div class="timeline-item"><span class="timeline-dot"></span><div><strong>New check-in</strong><p>Morning batch attendance updated.</p></div></div>
            <div class="timeline-item"><span class="timeline-dot"></span><div><strong>Invoice paid</strong><p>Payment status changed to paid.</p></div></div>
            <div class="timeline-item"><span class="timeline-dot"></span><div><strong>Workout assigned</strong><p>Strength plan assigned to a member.</p></div></div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
