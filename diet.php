<?php
include 'config/db.php';

if(isset($_POST['assign_diet'])){
    $member_id = mysqli_real_escape_string($conn, $_POST['member_id']);
    $diet_plan_id = mysqli_real_escape_string($conn, $_POST['diet_plan_id']);
    mysqli_query($conn,"INSERT INTO diet_assignments(member_id,diet_plan_id,assigned_date) VALUES('$member_id','$diet_plan_id',CURDATE())");
    header('Location: diet.php');
}

$page_title = "Diet Plan Assignment";
$members = mysqli_query($conn,"SELECT id,full_name,goal FROM members ORDER BY full_name");
$plans = mysqli_query($conn,"SELECT * FROM diet_plans ORDER BY calories");
$plan_options = mysqli_query($conn,"SELECT * FROM diet_plans ORDER BY plan_name");
$assignments = mysqli_query($conn,"SELECT da.*, m.full_name, m.goal, d.plan_name, d.category, d.calories, d.protein, d.carbs, d.fats, d.meal_schedule FROM diet_assignments da LEFT JOIN members m ON da.member_id=m.id LEFT JOIN diet_plans d ON da.diet_plan_id=d.id ORDER BY da.id DESC");
include 'includes/header.php';
?>

<section class="page-hero">
    <div>
        <p class="eyebrow">Diet Plan Assignment</p>
        <h1>Nutrition plans for every goal</h1>
        <p class="page-subtitle">Assign weight loss, muscle gain, and maintenance diet plans to each member with calories and macro tracking.</p>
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
        <select name="diet_plan_id" required>
            <option value="">Select Diet Plan</option>
            <?php while($plan=mysqli_fetch_assoc($plan_options)){ ?>
                <option value="<?php echo $plan['id']; ?>"><?php echo $plan['plan_name']; ?> | <?php echo $plan['category']; ?> | <?php echo $plan['calories']; ?> cal</option>
            <?php } ?>
        </select>
        <button type="submit" name="assign_diet">Assign Diet Plan</button>
    </form>

    <div class="panel">
        <div class="panel-header"><h2 class="panel-title">Nutrition AI</h2><span class="badge">Smart</span></div>
        <p class="page-subtitle">Weight loss members should stay near a calorie deficit. Muscle gain members should increase protein and carbs around workouts.</p>
        <p>Protein</p><div class="progress-line"><span style="width:72%"></span></div>
        <p>Carbs</p><div class="progress-line"><span style="width:58%"></span></div>
        <p>Fats</p><div class="progress-line"><span style="width:46%"></span></div>
    </div>
</section>

<section class="meal-grid" style="margin-top:18px;">
<?php while($plan=mysqli_fetch_assoc($plans)){ ?>
    <article class="module-card" data-search-row>
        <span class="badge <?php echo $plan['category'] == 'Muscle Gain' ? 'success' : ($plan['category'] == 'Weight Loss' ? 'warn' : ''); ?>"><?php echo $plan['category']; ?></span>
        <h3><?php echo $plan['plan_name']; ?></h3>
        <p><?php echo $plan['calories']; ?> calories | Protein <?php echo $plan['protein']; ?>g | Carbs <?php echo $plan['carbs']; ?>g | Fats <?php echo $plan['fats']; ?>g</p>
        <p><?php echo $plan['meal_schedule']; ?></p>
    </article>
<?php } ?>
</section>

<div class="table-wrap" style="margin-top:18px;">
<table>
<tr><th>Member ID</th><th>Member</th><th>Goal</th><th>Assigned Diet</th><th>Calories</th><th>Macros</th><th>Date</th></tr>
<?php while($assignment=mysqli_fetch_assoc($assignments)){ ?>
<tr data-search-row>
<td>#<?php echo $assignment['member_id']; ?></td>
<td><?php echo $assignment['full_name']; ?></td>
<td><?php echo $assignment['goal']; ?></td>
<td><span class="badge success"><?php echo $assignment['plan_name']; ?></span></td>
<td><?php echo $assignment['calories']; ?></td>
<td>P<?php echo $assignment['protein']; ?> / C<?php echo $assignment['carbs']; ?> / F<?php echo $assignment['fats']; ?></td>
<td><?php echo $assignment['assigned_date']; ?></td>
</tr>
<?php } ?>
</table>
</div>

<?php include 'includes/footer.php'; ?>
