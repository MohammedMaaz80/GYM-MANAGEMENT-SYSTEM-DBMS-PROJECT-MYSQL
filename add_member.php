<?php
include 'config/db.php';

if(isset($_POST['save'])){
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $goal = mysqli_real_escape_string($conn, $_POST['goal']);
    $date = mysqli_real_escape_string($conn, $_POST['join_date']);

    $query = "INSERT INTO members(full_name,age,gender,phone,goal,join_date)
    VALUES('$name','$age','$gender','$phone','$goal','$date')";

    mysqli_query($conn,$query);
    header('Location: members.php');
}

$page_title = "Add Member";
include 'includes/header.php';
?>

<section class="page-hero">
    <div>
        <p class="eyebrow">New Profile</p>
        <h1>Add member</h1>
        <p class="page-subtitle">Create a clean member profile for attendance, payments, BMI, diet, and progress tracking.</p>
    </div>
</section>

<form method="POST">
    <input type="text" name="full_name" placeholder="Full Name" required>
    <input type="number" name="age" placeholder="Age" required>
    <select name="gender" required>
        <option value="">Select Gender</option>
        <option>Male</option>
        <option>Female</option>
        <option>Other</option>
    </select>
    <input type="text" name="phone" placeholder="Phone" required>
    <select name="goal" required>
        <option value="">Fitness Goal</option>
        <option>Weight Loss</option>
        <option>Muscle Gain</option>
        <option>Fitness Maintenance</option>
        <option>Strength Training</option>
    </select>
    <input type="date" name="join_date" required>
    <button type="submit" name="save">Save Member</button>
</form>

<?php include 'includes/footer.php'; ?>
