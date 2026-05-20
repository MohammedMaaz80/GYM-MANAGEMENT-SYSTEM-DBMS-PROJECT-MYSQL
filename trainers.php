<?php
include 'config/db.php';

if(isset($_POST['assign_trainer'])){
    $member_id = mysqli_real_escape_string($conn, $_POST['member_id']);
    $trainer_id = mysqli_real_escape_string($conn, $_POST['trainer_id']);
    $goal = mysqli_real_escape_string($conn, $_POST['assigned_goal']);
    mysqli_query($conn,"INSERT INTO trainer_assignments(member_id,trainer_id,assigned_goal,assigned_date) VALUES('$member_id','$trainer_id','$goal',CURDATE())");
    header('Location: trainers.php');
}

$page_title = "Trainer Assignment";
$specialization = isset($_GET['specialization']) ? mysqli_real_escape_string($conn, $_GET['specialization']) : '';
$trainer_sql = $specialization ? "SELECT * FROM trainers WHERE specialization LIKE '%$specialization%' ORDER BY rating DESC" : "SELECT * FROM trainers ORDER BY rating DESC";
$trainers = mysqli_query($conn,$trainer_sql);
$members = mysqli_query($conn,"SELECT id,full_name,goal FROM members ORDER BY full_name");
$trainer_options = mysqli_query($conn,"SELECT id,name,specialization FROM trainers ORDER BY name");
$assignments = mysqli_query($conn,"SELECT ta.*, m.full_name, t.name AS trainer_name, t.specialization FROM trainer_assignments ta LEFT JOIN members m ON ta.member_id=m.id LEFT JOIN trainers t ON ta.trainer_id=t.id ORDER BY ta.id DESC");
include 'includes/header.php';
?>

<section class="page-hero">
    <div>
        <p class="eyebrow">Trainer Assignment System</p>
        <h1>Assign the right coach to every member</h1>
        <p class="page-subtitle">Use unique Trainer ID and Member ID to assign coaches based on weight loss, muscle gain, cardio, and strength training goals.</p>
    </div>
</section>

<section class="split-grid">
    <form method="POST">
        <select name="member_id" required>
            <option value="">Select Member ID</option>
            <?php while($member=mysqli_fetch_assoc($members)){ ?>
                <option value="<?php echo $member['id']; ?>">#<?php echo $member['id']; ?> - <?php echo $member['full_name']; ?> (<?php echo $member['goal']; ?>)</option>
            <?php } ?>
        </select>
        <select name="trainer_id" required>
            <option value="">Select Trainer ID</option>
            <?php while($trainer=mysqli_fetch_assoc($trainer_options)){ ?>
                <option value="<?php echo $trainer['id']; ?>">T-<?php echo $trainer['id']; ?> - <?php echo $trainer['name']; ?> | <?php echo $trainer['specialization']; ?></option>
            <?php } ?>
        </select>
        <select name="assigned_goal" required>
            <option value="">Fitness Goal</option>
            <option>Weight Loss</option>
            <option>Muscle Gain</option>
            <option>Cardio</option>
            <option>Strength Training</option>
        </select>
        <button type="submit" name="assign_trainer">Assign Trainer</button>
    </form>

    <form method="GET">
        <input type="text" name="specialization" placeholder="Search trainers by specialization" value="<?php echo $specialization; ?>">
        <button type="submit">Search Trainers</button>
        <a class="btn secondary" href="trainers.php">Reset</a>
    </form>
</section>

<section class="trainer-grid" style="margin-top:18px;">
<?php while($trainer=mysqli_fetch_assoc($trainers)){ ?>
    <article class="module-card" data-search-row>
        <div class="trainer-card-header">
            <div class="member-avatar">T<?php echo $trainer['id']; ?></div>
            <div>
                <h3><?php echo $trainer['name']; ?></h3>
                <p>Trainer ID: T-<?php echo $trainer['id']; ?></p>
            </div>
        </div>
        <p><span class="badge success"><?php echo $trainer['specialization']; ?></span> <span class="badge">Rating <?php echo $trainer['rating']; ?></span></p>
        <p>Availability: <?php echo $trainer['availability']; ?></p>
        <button type="button" data-toast="Trainer availability checked">Check Schedule</button>
    </article>
<?php } ?>
</section>

<div class="table-wrap" style="margin-top:18px;">
<table>
<tr><th>Member ID</th><th>Member</th><th>Trainer</th><th>Specialization</th><th>Goal</th><th>Assigned Date</th></tr>
<?php while($assignment=mysqli_fetch_assoc($assignments)){ ?>
<tr data-search-row>
<td>#<?php echo $assignment['member_id']; ?></td>
<td><?php echo $assignment['full_name']; ?></td>
<td><?php echo $assignment['trainer_name']; ?></td>
<td><span class="badge"><?php echo $assignment['specialization']; ?></span></td>
<td><?php echo $assignment['assigned_goal']; ?></td>
<td><?php echo $assignment['assigned_date']; ?></td>
</tr>
<?php } ?>
</table>
</div>

<?php include 'includes/footer.php'; ?>
