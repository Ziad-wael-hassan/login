<?php
session_start();
include("connection.php");
include("fun.php");
$error = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $user_id = $_POST['user_id'];
    $password = $_POST['password'];
    if (login($con, $user_id, $password)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Wrong user ID or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>
    <div class="container">
        <form class="form" method="post" action="">
            <h1 class="form__title">Login</h1>
            <div class="form__message" style="color:red;"><?php echo $error; ?></div>
            <div class="form__input-group">
                <input type="text" class="form__input" name="user_id" placeholder="User ID" required>
                <div class="form__input-error-message"></div>
            </div>
            <div class="form__input-group">
                <input type="password" class="form__input" name="password" placeholder="Password" required>
                <div class="form__input-error-message"></div>
            </div>
            <button class="form__button" type="submit">Login</button>
            <p class="form--text">
                <a href="#" class="form--link">Forgot your password?</a>
            </p>
            <p class="form--text">
                <a href="signup.php" class="form--link">Don't have an account? Create account</a>
            </p>
        </form>
    </div>
</body>
</html>