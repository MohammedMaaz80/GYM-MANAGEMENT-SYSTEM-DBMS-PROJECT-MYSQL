<?php
$result = "";
$badge = "badge";

if(isset($_POST['calculate'])){
    $weight = $_POST['weight'];
    $height = $_POST['height'];
    $goal = $_POST['goal'];
    $bmi = $weight / (($height/100) * ($height/100));

    if($bmi > 25){
        $suggestion = "AI suggestion: add cardio, calorie tracking, and fat-loss circuits.";
        $badge = "badge warn";
    }
    elseif($goal == "Muscle Gain"){
        $suggestion = "AI suggestion: strength training, progressive overload, and high-protein diet.";
        $badge = "badge success";
    }
    else{
        $suggestion = "AI suggestion: balanced workouts with 3 active recovery days weekly.";
        $badge = "badge";
    }

    $result = "BMI " . round($bmi,2) . " - " . $suggestion;
}

$page_title = "BMI Records";
include 'includes/header.php';
?>

<section class="page-hero">
    <div>
        <p class="eyebrow">BMI Records</p>
        <h1>Health insights</h1>
        <p class="page-subtitle">Calculate BMI, show health status, and give lightweight AI-inspired recommendations for workouts and diet.</p>
    </div>
</section>

<section class="split-grid">
    <form method="POST">
        <input type="number" step="0.1" name="weight" placeholder="Weight in KG" required>
        <input type="number" step="0.1" name="height" placeholder="Height in CM" required>
        <select name="goal">
            <option>Weight Loss</option>
            <option>Muscle Gain</option>
            <option>Fitness Maintenance</option>
        </select>
        <button type="submit" name="calculate">Calculate BMI</button>
    </form>

    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title">BMI Insight</h2>
            <span class="<?php echo $badge; ?>">Smart</span>
        </div>
        <h3><?php echo $result ? $result : "Enter body details to generate a health insight."; ?></h3>
        <div class="progress-line"><span style="width:64%"></span></div>
        <p class="page-subtitle">Progress graph concept: connect this with a BMI records table for full DBMS tracking.</p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
