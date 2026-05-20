<?php
include 'config/db.php';

if(isset($_POST['save_progress'])){
    $member_id = mysqli_real_escape_string($conn, $_POST['member_id']);
    $weight = mysqli_real_escape_string($conn, $_POST['weight']);
    $bmi = mysqli_real_escape_string($conn, $_POST['bmi']);
    $goal_completion = mysqli_real_escape_string($conn, $_POST['goal_completion']);
    mysqli_query($conn,"INSERT INTO progress_records(member_id,weight,bmi,goal_completion,record_date) VALUES('$member_id','$weight','$bmi','$goal_completion',CURDATE())");
    header('Location: progress.php?member_id='.$member_id);
}

$selected_member_id = isset($_GET['member_id']) ? mysqli_real_escape_string($conn, $_GET['member_id']) : '';
$members = mysqli_query($conn,"SELECT id,full_name,goal FROM members ORDER BY full_name");

if(!$selected_member_id){
    $first = mysqli_fetch_assoc(mysqli_query($conn,"SELECT id FROM members ORDER BY id DESC LIMIT 1"));
    $selected_member_id = $first ? $first['id'] : 0;
}

$member = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM members WHERE id='$selected_member_id'"));
$paid_row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(amount),0) AS paid FROM payments WHERE member_name='".mysqli_real_escape_string($conn, $member ? $member['full_name'] : '')."'"));
$attendance_total = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM attendance WHERE member_id='$selected_member_id' OR member_name='".mysqli_real_escape_string($conn, $member ? $member['full_name'] : '')."'"));
$attendance_present = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM attendance WHERE (member_id='$selected_member_id' OR member_name='".mysqli_real_escape_string($conn, $member ? $member['full_name'] : '')."') AND status='Present'"));
$attendance_rate = $attendance_total > 0 ? round(($attendance_present/$attendance_total)*100) : 0;
$trainer = mysqli_fetch_assoc(mysqli_query($conn,"SELECT t.* FROM trainer_assignments ta LEFT JOIN trainers t ON ta.trainer_id=t.id WHERE ta.member_id='$selected_member_id' ORDER BY ta.id DESC LIMIT 1"));
$diet = mysqli_fetch_assoc(mysqli_query($conn,"SELECT d.* FROM diet_assignments da LEFT JOIN diet_plans d ON da.diet_plan_id=d.id WHERE da.member_id='$selected_member_id' ORDER BY da.id DESC LIMIT 1"));
$progress = mysqli_query($conn,"SELECT * FROM progress_records WHERE member_id='$selected_member_id' ORDER BY record_date DESC, id DESC LIMIT 6");
$latest_progress = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM progress_records WHERE member_id='$selected_member_id' ORDER BY record_date DESC, id DESC LIMIT 1"));

$goal_completion = $latest_progress ? $latest_progress['goal_completion'] : 62;
$latest_weight = $latest_progress ? $latest_progress['weight'] : 0;
$latest_bmi = $latest_progress ? $latest_progress['bmi'] : 0;
$fee_target = 2500;
$pending_fee = max(0, $fee_target - $paid_row['paid']);

$page_title = "Member Progress";
include 'includes/header.php';
?>

<section class="page-hero">
    <div>
        <p class="eyebrow">Member Progress Tracking</p>
        <h1><?php echo $member ? $member['full_name'] : 'Select a member'; ?> analytics</h1>
        <p class="page-subtitle">View fee details, trainer, diet, workout plan, attendance history, BMI progress, weight charts, and goal completion percentage.</p>
    </div>
</section>

<form method="GET">
    <select name="member_id" required>
        <option value="">Select Member ID</option>
        <?php while($row=mysqli_fetch_assoc($members)){ ?>
            <option value="<?php echo $row['id']; ?>" <?php if($row['id'] == $selected_member_id){ echo 'selected'; } ?>>#<?php echo $row['id']; ?> - <?php echo $row['full_name']; ?> (<?php echo $row['goal']; ?>)</option>
        <?php } ?>
    </select>
    <button type="submit">View Progress</button>
</form>

<section class="stats-grid" style="margin-top:18px;">
    <div class="stat-card"><span class="stat-label">Paid Fees</span><span class="stat-value"><?php echo number_format($paid_row['paid']); ?></span><span class="trend">INR received</span></div>
    <div class="stat-card"><span class="stat-label">Pending Fees</span><span class="stat-value"><?php echo number_format($pending_fee); ?></span><span class="trend warn">INR due</span></div>
    <div class="stat-card"><span class="stat-label">Attendance</span><span class="stat-value"><?php echo $attendance_rate; ?>%</span><span class="trend"><?php echo $attendance_present; ?> present</span></div>
    <div class="stat-card"><span class="stat-label">Goal Completion</span><span class="stat-value"><?php echo $goal_completion; ?>%</span><span class="trend">On track</span></div>
</section>

<section class="dashboard-grid">
    <div class="panel chart-card">
        <div class="panel-header"><h2 class="panel-title">Weight and BMI Progress</h2><span class="badge success">Interactive graph concept</span></div>
        <div class="line-chart">
            <?php
            $bars = [];
            while($row=mysqli_fetch_assoc($progress)){ $bars[] = $row; }
            $bars = array_reverse($bars);
            if(count($bars) == 0){ $bars = [['weight'=>55,'record_date'=>'W1'],['weight'=>62,'record_date'=>'W2'],['weight'=>66,'record_date'=>'W3'],['weight'=>70,'record_date'=>'W4']]; }
            foreach($bars as $bar){
                $height = min(95,max(30,($bar['weight']/100)*100));
                $label = isset($bar['record_date']) ? substr($bar['record_date'],5) : 'W';
            ?>
                <div class="chart-bar" style="height:<?php echo $height; ?>%" data-label="<?php echo $label; ?>"></div>
            <?php } ?>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header"><h2 class="panel-title">Assigned Plan</h2><span class="badge">Member ID #<?php echo $selected_member_id; ?></span></div>
        <p><strong>Workout:</strong> <?php echo $member ? $member['goal'] : 'Fitness'; ?> focused weekly plan</p>
        <p><strong>Trainer:</strong> <?php echo $trainer ? $trainer['name'].' - '.$trainer['specialization'] : 'Not assigned'; ?></p>
        <p><strong>Diet:</strong> <?php echo $diet ? $diet['plan_name'].' ('.$diet['calories'].' cal)' : 'Not assigned'; ?></p>
        <p><strong>Latest Weight:</strong> <?php echo $latest_weight; ?> kg</p>
        <p><strong>Latest BMI:</strong> <?php echo $latest_bmi; ?></p>
        <div class="progress-line"><span style="width:<?php echo $goal_completion; ?>%"></span></div>
    </div>
</section>

<section class="split-grid" style="margin-top:18px;">
    <form method="POST">
        <input type="hidden" name="member_id" value="<?php echo $selected_member_id; ?>">
        <input type="number" step="0.1" name="weight" placeholder="Current Weight" required>
        <input type="number" step="0.1" name="bmi" placeholder="Current BMI" required>
        <input type="number" min="0" max="100" name="goal_completion" placeholder="Goal Completion %" required>
        <button type="submit" name="save_progress">Save Progress Record</button>
    </form>

    <div class="panel">
        <div class="panel-header"><h2 class="panel-title">Timeline</h2><span class="badge success">History</span></div>
        <div class="timeline">
            <div class="timeline-item"><span class="timeline-dot"></span><div><strong>Payment</strong><p>Paid INR <?php echo number_format($paid_row['paid']); ?>, pending INR <?php echo number_format($pending_fee); ?>.</p></div></div>
            <div class="timeline-item"><span class="timeline-dot"></span><div><strong>Attendance</strong><p><?php echo $attendance_present; ?> present records from <?php echo $attendance_total; ?> total logs.</p></div></div>
            <div class="timeline-item"><span class="timeline-dot"></span><div><strong>AI Suggestion</strong><p>Keep workouts consistent and update BMI every two weeks.</p></div></div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
