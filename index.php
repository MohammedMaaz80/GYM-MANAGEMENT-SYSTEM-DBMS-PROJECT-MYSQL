<?php
session_start();
include 'config/db.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result)>0){
        $_SESSION['admin'] = $username;
        header('Location: dashboard.php');
    }else{
        $error = "Invalid Login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartFit Gym Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">
<div class="login-shell">
    <section class="login-hero">
        <div class="brand-mark">SF</div>
        <h1>Premium gym management for smarter fitness teams.</h1>
        <p>Manage members, plans, revenue, attendance, BMI, workouts, diet, trainers, notifications, and progress from one modern DBMS dashboard.</p>
        <div class="hero-metrics">
            <div><strong>10</strong><span>Modules</span></div>
            <div><strong>24/7</strong><span>Admin ready</span></div>
            <div><strong>AI</strong><span>Smart insights</span></div>
        </div>
    </section>

    <section class="login-box">
        <div class="brand-mark">SF</div>
        <h2>Admin login</h2>
        <p>Login with your admin email and password to open the SmartFit command center.</p>
        <?php if(isset($error)){ ?><p class="badge danger"><?php echo $error; ?></p><?php } ?>
        <form method="POST">
            <input type="email" name="email_display" placeholder="Admin Email" value="admin@smartfit.com" required>
            <input type="hidden" name="username" value="admin">
            <div class="password-field">
                <input type="password" name="password" placeholder="Password" required data-password-input>
                <button type="button" class="password-toggle" data-password-toggle>Show</button>
            </div>
            <div class="form-row">
                <label class="checkbox-row"><input type="checkbox" name="remember"> Remember me</label>
                <a href="#" data-toast="Forgot password concept for DBMS demo">Forgot password?</a>
            </div>
            <button class="login-btn" type="submit" name="login">Login to Dashboard</button>
        </form>
        <p>Default Email: admin@smartfit.com | Password: admin123</p>
    </section>
</div>
<script src="js/app.js"></script>
</body>
</html>
