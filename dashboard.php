<?php
include 'config/db.php';

$page_title = "SmartFit Dashboard";
$members = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM members"));
$payments = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM payments"));
$attendance = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM attendance"));
$present = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM attendance WHERE status='Present'"));
$revenue_row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(amount),0) AS total FROM payments"));
$revenue = $revenue_row['total'];
$attendance_rate = $attendance > 0 ? round(($present / $attendance) * 100) : 0;

include 'includes/header.php';
?>

<section class="page-hero">
    <div>
        <p class="eyebrow">College DBMS Mini Project</p>
        <h1>SmartFit command center</h1>
        <p class="page-subtitle">A premium gym management dashboard for members, payments, attendance, trainers, workouts, diet, BMI insights, and progress tracking.</p>
    </div>
    <a class="btn" href="add_member.php">Add New Member</a>
</section>

<section class="stats-grid">
    <a class="stat-card" href="members.php">
        <div class="stat-top"><span class="stat-label">Total Members</span><span class="badge success">Live</span></div>
        <span class="stat-value"><?php echo $members; ?></span>
        <span class="trend">+12% engagement</span>
    </a>
    <a class="stat-card" href="plans.php">
        <div class="stat-top"><span class="stat-label">Active Plans</span><span class="badge">Plans</span></div>
        <span class="stat-value">4</span>
        <span class="trend">Premium highlighted</span>
    </a>
    <a class="stat-card" href="payments.php">
        <div class="stat-top"><span class="stat-label">Monthly Revenue</span><span class="badge success">INR</span></div>
        <span class="stat-value"><?php echo number_format($revenue); ?></span>
        <span class="trend">Invoices ready</span>
    </a>
    <a class="stat-card" href="attendance.php">
        <div class="stat-top"><span class="stat-label">Attendance Rate</span><span class="badge warn">Today</span></div>
        <span class="stat-value"><?php echo $attendance_rate; ?>%</span>
        <span class="trend warn"><?php echo $attendance; ?> check-ins</span>
    </a>
</section>

<section class="dashboard-grid">
    <div class="panel chart-card">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Revenue and attendance analytics</h2>
                <p class="page-subtitle">Animated weekly activity bars for a modern SaaS-style dashboard preview.</p>
            </div>
            <span class="badge success">AI insight: stable</span>
        </div>
        <div class="line-chart">
            <div class="chart-bar" style="height:48%" data-label="Mon"></div>
            <div class="chart-bar" style="height:68%" data-label="Tue"></div>
            <div class="chart-bar" style="height:54%" data-label="Wed"></div>
            <div class="chart-bar" style="height:82%" data-label="Thu"></div>
            <div class="chart-bar" style="height:72%" data-label="Fri"></div>
            <div class="chart-bar" style="height:92%" data-label="Sat"></div>
            <div class="chart-bar" style="height:64%" data-label="Sun"></div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title">Trainer Availability</h2>
            <span class="badge success">6 online</span>
        </div>
        <div class="progress-ring"><div>78%</div></div>
        <p class="page-subtitle">Most trainers are free between 5 PM and 8 PM. Suggested: push strength sessions in evening slots.</p>
    </div>
</section>

<section class="module-grid" style="margin-top:18px;">
    <a class="module-card" href="members.php"><span class="badge">Members</span><h3>Profiles and filters</h3><p>Modern searchable member table with avatars, status badges, edit and delete actions.</p></a>
    <a class="module-card" href="plans.php"><span class="badge success">Plans</span><h3>Pricing cards</h3><p>Monthly and yearly membership concepts with premium plan highlighting.</p></a>
    <a class="module-card" href="payments.php"><span class="badge">Payments</span><h3>Transactions</h3><p>Track revenue, status indicators, invoice actions, and payment records.</p></a>
    <a class="module-card" href="attendance.php"><span class="badge warn">Attendance</span><h3>Check-in heatmap</h3><p>Daily attendance entry, QR concept, attendance rate, and activity heatmap.</p></a>
    <a class="module-card" href="workouts.php"><span class="badge">Workout</span><h3>Weekly planner</h3><p>Drag-style workout schedule cards for strength, cardio, yoga, and HIIT.</p></a>
    <a class="module-card" href="progress.php"><span class="badge success">Progress</span><h3>Goal tracking</h3><p>Weight graph, goal bars, streaks, and before-after comparison cards.</p></a>
</section>

<a class="fab" href="add_member.php">+</a>

<?php include 'includes/footer.php'; ?>
