<?php
include 'config/db.php';

if(isset($_GET['delete'])){
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    mysqli_query($conn,"DELETE FROM members WHERE id='$id'");
    header('Location: members.php');
}

$page_title = "Members";
$result = mysqli_query($conn,"SELECT * FROM members ORDER BY id DESC");
$total_members = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM members"));
include 'includes/header.php';
?>

<section class="page-hero">
    <div>
        <p class="eyebrow">Members Module</p>
        <h1>Member management</h1>
        <p class="page-subtitle">Search, manage profiles, track goals, and maintain premium gym member records.</p>
    </div>
    <a class="btn" href="add_member.php">Add Member</a>
</section>

<section class="stats-grid">
    <div class="stat-card"><span class="stat-label">Total Members</span><span class="stat-value"><?php echo $total_members; ?></span><span class="trend">Profiles synced</span></div>
    <div class="stat-card"><span class="stat-label">Active Status</span><span class="stat-value">92%</span><span class="trend">Healthy retention</span></div>
    <div class="stat-card"><span class="stat-label">Top Goal</span><span class="stat-value">Fit</span><span class="trend warn">Strength and fat loss</span></div>
    <div class="stat-card"><span class="stat-label">AI Suggestion</span><span class="stat-value">3</span><span class="trend">Follow-ups due</span></div>
</section>

<div class="table-wrap">
<table>
<tr>
<th>ID</th>
<th>Member</th>
<th>Age</th>
<th>Gender</th>
<th>Phone</th>
<th>Goal</th>
<th>Status</th>
<th>Join Date</th>
<th>Actions</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr data-search-row>
<td><?php echo $row['id']; ?></td>
<td>
    <div class="member-cell">
        <div class="member-avatar"><?php echo strtoupper(substr($row['full_name'],0,1)); ?></div>
        <strong><?php echo $row['full_name']; ?></strong>
    </div>
</td>
<td><?php echo $row['age']; ?></td>
<td><?php echo $row['gender']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['goal']; ?></td>
<td><span class="badge success">Active</span></td>
<td><?php echo $row['join_date']; ?></td>
<td>
    <a class="action-link" href="edit_member.php?id=<?php echo $row['id']; ?>">Edit</a>
    <a class="action-link danger" href="members.php?delete=<?php echo $row['id']; ?>" data-confirm="Delete this member?">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>

<?php include 'includes/footer.php'; ?>
