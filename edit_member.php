<?php
include 'config/db.php';

$id = mysqli_real_escape_string($conn, $_GET['id']);
$member = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM members WHERE id='$id'"));

if(!$member){
    header('Location: members.php');
}

if(isset($_POST['update'])){
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $goal = mysqli_real_escape_string($conn, $_POST['goal']);
    $date = mysqli_real_escape_string($conn, $_POST['join_date']);

    mysqli_query($conn,"UPDATE members SET full_name='$name', age='$age', gender='$gender', phone='$phone', goal='$goal', join_date='$date' WHERE id='$id'");
    header('Location: members.php');
}

$page_title = "Edit Member";
include 'includes/header.php';
?>

<section class="page-hero">
    <div>
        <p class="eyebrow">Member Profile</p>
        <h1>Edit member</h1>
        <p class="page-subtitle">Update profile details while keeping the member connected to the DBMS workflow.</p>
    </div>
</section>

<form method="POST">
    <input type="text" name="full_name" value="<?php echo $member['full_name']; ?>" placeholder="Full Name" required>
    <input type="number" name="age" value="<?php echo $member['age']; ?>" placeholder="Age" required>
    <input type="text" name="gender" value="<?php echo $member['gender']; ?>" placeholder="Gender" required>
    <input type="text" name="phone" value="<?php echo $member['phone']; ?>" placeholder="Phone" required>
    <input type="text" name="goal" value="<?php echo $member['goal']; ?>" placeholder="Goal" required>
    <input type="date" name="join_date" value="<?php echo $member['join_date']; ?>" required>
    <button type="submit" name="update">Update Member</button>
    <a class="btn secondary" href="members.php">Cancel</a>
</form>

<?php include 'includes/footer.php'; ?>
