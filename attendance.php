<?php
include 'config/db.php';

if(isset($_GET['delete'])){
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    mysqli_query($conn,"DELETE FROM attendance WHERE id='$id'");
    header('Location: attendance.php');
}

if(isset($_POST['quick_checkin'])){
    $member_id = mysqli_real_escape_string($conn, $_POST['member_id']);
    $member = mysqli_fetch_assoc(mysqli_query($conn,"SELECT full_name FROM members WHERE id='$member_id'"));
    if($member){
        $name = mysqli_real_escape_string($conn, $member['full_name']);
        mysqli_query($conn,"INSERT INTO attendance(member_id,member_name,attendance_date,status,check_in) VALUES('$member_id','$name',CURDATE(),'Present',CURTIME())");
    }
    header('Location: attendance.php?marked=1');
}

if(isset($_POST['quick_checkout'])){
    $member_id = mysqli_real_escape_string($conn, $_POST['member_id']);
    mysqli_query($conn,"UPDATE attendance SET check_out=CURTIME() WHERE member_id='$member_id' AND attendance_date=CURDATE() ORDER BY id DESC LIMIT 1");
    header('Location: attendance.php?checkout=1');
}

if(isset($_POST['update'])){
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $member_id = mysqli_real_escape_string($conn, $_POST['member_id']);
    $member_name = mysqli_real_escape_string($conn, $_POST['member_name']);
    $attendance_date = mysqli_real_escape_string($conn, $_POST['attendance_date']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn,"UPDATE attendance SET member_id='$member_id', member_name='$member_name', attendance_date='$attendance_date', status='$status' WHERE id='$id'");
    header('Location: attendance.php');
}

if(isset($_POST['save'])){
    $member_id = mysqli_real_escape_string($conn, $_POST['member_id']);
    $member = mysqli_fetch_assoc(mysqli_query($conn,"SELECT full_name FROM members WHERE id='$member_id'"));
    $member_name = $member ? mysqli_real_escape_string($conn, $member['full_name']) : mysqli_real_escape_string($conn, $_POST['member_name']);
    $attendance_date = mysqli_real_escape_string($conn, $_POST['attendance_date']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn,"INSERT INTO attendance(member_id,member_name,attendance_date,status,check_in) VALUES('$member_id','$member_name','$attendance_date','$status',CURTIME())");
    header('Location: attendance.php');
}

$edit_attendance = null;
if(isset($_GET['edit'])){
    $id = mysqli_real_escape_string($conn, $_GET['edit']);
    $edit_attendance = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM attendance WHERE id='$id'"));
}

$page_title = "Attendance";
$result = mysqli_query($conn,"SELECT * FROM attendance ORDER BY attendance_date DESC, id DESC");
$total = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM attendance"));
$today = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM attendance WHERE attendance_date=CURDATE()"));
$present = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM attendance WHERE status='Present'"));
$rate = $total > 0 ? round(($present / $total) * 100) : 0;
include 'includes/header.php';
?>

<section class="page-hero">
    <div>
        <p class="eyebrow">Attendance By Member ID</p>
        <h1>Fast check-in system</h1>
        <p class="page-subtitle">Mark attendance using unique Member ID, capture check-in/check-out time, and review daily and monthly attendance analytics.</p>
    </div>
    <?php if(isset($_GET['marked'])){ ?><span class="badge success">Check-in marked</span><?php } ?>
    <?php if(isset($_GET['checkout'])){ ?><span class="badge success">Check-out updated</span><?php } ?>
</section>

<section class="stats-grid">
    <div class="stat-card"><span class="stat-label">Today Check-ins</span><span class="stat-value"><?php echo $today; ?></span><span class="trend">Live daily count</span></div>
    <div class="stat-card"><span class="stat-label">Attendance Rate</span><span class="stat-value"><?php echo $rate; ?>%</span><span class="trend">Monthly chart ready</span></div>
    <div class="stat-card"><span class="stat-label">Present Records</span><span class="stat-value"><?php echo $present; ?></span><span class="trend">Total present</span></div>
    <div class="stat-card"><span class="stat-label">Quick Mode</span><span class="stat-value">ID</span><span class="trend warn">Member lookup</span></div>
</section>

<section class="split-grid">
    <form method="POST">
        <input type="number" name="member_id" placeholder="Enter Unique Member ID" required>
        <button type="submit" name="quick_checkin">Mark Check-in</button>
        <button type="submit" name="quick_checkout">Mark Check-out</button>
    </form>

    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title">Monthly Attendance Heatmap</h2>
            <span class="badge success"><?php echo $rate; ?>%</span>
        </div>
        <div class="heatmap">
            <?php for($i=0;$i<40;$i++){ ?><span></span><?php } ?>
        </div>
        <p class="page-subtitle">Success animation concept is shown through instant badges after check-in or check-out.</p>
    </div>
</section>

<form method="POST" style="margin-top:18px;">
<?php if($edit_attendance){ ?>
    <input type="hidden" name="id" value="<?php echo $edit_attendance['id']; ?>">
    <input type="number" name="member_id" value="<?php echo $edit_attendance['member_id']; ?>" placeholder="Member ID" required>
    <input type="text" name="member_name" value="<?php echo $edit_attendance['member_name']; ?>" placeholder="Member Name" required>
    <input type="date" name="attendance_date" value="<?php echo $edit_attendance['attendance_date']; ?>" required>
    <select name="status" required>
        <option value="Present" <?php if($edit_attendance['status'] == 'Present'){ echo 'selected'; } ?>>Present</option>
        <option value="Absent" <?php if($edit_attendance['status'] == 'Absent'){ echo 'selected'; } ?>>Absent</option>
    </select>
    <button type="submit" name="update">Update Attendance</button>
    <a class="btn secondary" href="attendance.php">Cancel</a>
<?php }else{ ?>
    <input type="number" name="member_id" placeholder="Member ID" required>
    <input type="text" name="member_name" placeholder="Member Name fallback">
    <input type="date" name="attendance_date" required>
    <select name="status" required>
        <option value="">Select Status</option>
        <option value="Present">Present</option>
        <option value="Absent">Absent</option>
    </select>
    <button type="submit" name="save">Save Manual Attendance</button>
<?php } ?>
</form>

<div class="table-wrap" style="margin-top:18px;">
<table>
<tr>
<th>Member ID</th><th>Member Name</th><th>Date</th><th>Status</th><th>Check-in</th><th>Check-out</th><th>Actions</th>
</tr>
<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr data-search-row>
<td>#<?php echo $row['member_id']; ?></td>
<td><?php echo $row['member_name']; ?></td>
<td><?php echo $row['attendance_date']; ?></td>
<td><span class="badge <?php echo $row['status'] == 'Present' ? 'success' : 'danger'; ?>"><?php echo $row['status']; ?></span></td>
<td><?php echo $row['check_in']; ?></td>
<td><?php echo $row['check_out']; ?></td>
<td>
    <a class="action-link" href="attendance.php?edit=<?php echo $row['id']; ?>">Edit</a>
    <a class="action-link danger" href="attendance.php?delete=<?php echo $row['id']; ?>" data-confirm="Delete this attendance record?">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>

<?php include 'includes/footer.php'; ?>
