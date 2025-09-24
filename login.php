<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="index.css? <?= time(); ?>">
    <link rel="stylesheet" href="login.css? <?= time(); ?>">
</head>
<body>
    <form class="login_container" action="login_signup.php" method="post" id="login_form">
        <h1>Back so soon?</h1>
        <p>So glad you’re here again</p>
        <p></p>
        <label for="">Email</label>
        <input type="email" name="email" placeholder="Email" required>
        <label for="">Password</label>
        <input type="password" name="password" placeholder="Password" required>
        <a href="">Forgot your password?</a>
        <input type="submit" name="login" value="Login">
        <a href="signup.php">Don't have an account? Register</a>
        <div class="loginwith_container">
            <button class="loginwith_icon"></button>
            <button class="loginwith_icon"></button>
            <button class="loginwith_icon"></button>
            <button class="loginwith_icon"></button>
        </div>
    </form>
</body>
</html>