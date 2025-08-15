<?php
session_start();
include("connection.php");
include("fun.php");
$error = "";
$success = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $user_id = $_POST['user_id'];
    $user_name = $_POST['user_name'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    if ($password !== $confirm) {
        $error = "Passwords do not match!";
    } else {
        // Check if user_id already exists
        $query = "SELECT * FROM users WHERE user_id = '$user_id' LIMIT 1";
        $result = mysqli_query($con, $query);
        if ($result && mysqli_num_rows($result) > 0) {
            $error = "User ID already exists!";
        } else {
            $date = date("Y-m-d H:i:s");
            $insert = "INSERT INTO users (user_id, user_name, password, date) VALUES ('$user_id', '$user_name', '$password', '$date')";
            if (mysqli_query($con, $insert)) {
                $success = "Account created successfully! You can now <a href='login.php'>login</a>.";
            } else {
                $error = "Signup failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="main.css">
    <style>
        .form__message-success { color: var(--color-success); }
    </style>
</head>
<body>
    <div class="container">
        <form class="form" method="post" action="">
            <h1 class="form__title">Create Account</h1>
            <div class="form__message" style="color:red;"><?php echo $error; ?></div>
            <div class="form__message form__message-success"><?php echo $success; ?></div>
            <div class="form__input-group">
                <input type="text" class="form__input" name="user_id" placeholder="User ID" required>
                <input type="text" class="form__input" name="user_name" placeholder="Username" required>
                <div class="form__input-error-message"></div>
            </div>
            <div class="form__input-group">
                <input type="password" class="form__input" name="password" placeholder="Password" required>
                <input type="password" class="form__input" name="confirm_password" placeholder="Confirm Password" required>
                <div class="form__input-error-message"></div>
            </div>
            <button class="form__button" type="submit">Sign Up</button>
            <p class="form--text">
                <a href="login.php" class="form--link">Already have an account? Sign in</a>
            </p>
            <p class="form--text">
                <a href="forgot.php" class="form--link">Forgot your password?</a>
            </p>
        </form>
    </div>
</body>
</html>