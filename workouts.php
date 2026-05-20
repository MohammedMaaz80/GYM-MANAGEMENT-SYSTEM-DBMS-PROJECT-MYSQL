<?php
$page_title = "Workout Schedule";
include 'includes/header.php';
$days = [
    ['day'=>'Monday','title'=>'Push Strength','type'=>'Chest, Shoulder, Triceps','level'=>'Heavy'],
    ['day'=>'Tuesday','title'=>'Cardio Burn','type'=>'Treadmill, Cycling, HIIT','level'=>'Fat Loss'],
    ['day'=>'Wednesday','title'=>'Pull Power','type'=>'Back, Biceps, Core','level'=>'Strength'],
    ['day'=>'Thursday','title'=>'Mobility Flow','type'=>'Yoga, Stretching','level'=>'Recovery'],
    ['day'=>'Friday','title'=>'Leg Day','type'=>'Squats, Lunges, Calves','level'=>'Heavy'],
    ['day'=>'Saturday','title'=>'Full Body','type'=>'Functional circuit','level'=>'Endurance'],
];
?>

<section class="page-hero">
    <div>
        <p class="eyebrow">Workout Schedule</p>
        <h1>Weekly workout planner</h1>
        <p class="page-subtitle">Drag-and-drop inspired layout with exercise cards and workout category labels.</p>
    </div>
</section>

<section class="schedule-grid">
<?php foreach($days as $item){ ?>
    <article class="module-card">
        <span class="badge"><?php echo $item['day']; ?></span>
        <h3><?php echo $item['title']; ?></h3>
        <p><?php echo $item['type']; ?></p>
        <span class="badge success"><?php echo $item['level']; ?></span>
    </article>
<?php } ?>
</section>

<?php include 'includes/footer.php'; ?>
