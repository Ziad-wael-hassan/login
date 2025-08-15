<?php
session_start();
include("connection.php");
include("fun.php");
$user_data = check_login($con);
if (!$user_data) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>
    <div class="container">
        <form class="form" id="main">
            <h1 class="form__title">Welcome, <?php echo htmlspecialchars($user_data['user_name']); ?>!</h1>
            <div class="form__message form__message-success" id="main-message">You are now logged in.</div>
            <p class="form--text">
                <a href="#" class="form--link">Forgot your password?</a>
            </p>
            <p class="form--text">
                <a href="#" id="show-create-account" class="form--link">Don't have an account? Create account</a>
            </p>
            <button class="form__button" onclick="window.location.href='logout.php'" type="button">Logout</button>
        </form>
    </div>
</body>
</html>
