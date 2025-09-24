<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="index.css? <?= time(); ?>">
    <link rel="stylesheet" href="signup.css? <?= time(); ?>">
</head>
<body>
    <form class="signup_container" action="login_signup.php" method="post" id="signup_form">
        <h1>Create an account</h1>
        <p>Be part of something creative.</p>
        <label for="">Email</label>
        <input type="email" name="email" placeholder="Email" required>
        <label for="" >Username</label>
        <input type="text" pattern="[A-Za-z0-9_-]+" minlength="3" maxlength="18" name="username" placeholder="Username" required>
        <label for="">Password</label>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" value="Create Account" name="register">
        <a href="login.php">Already have an account? Log in</a>
        <div class="signupwith_container">
            <button class="signupwith_icon"></button>
            <button class="signupwith_icon"></button>
            <button class="signupwith_icon"></button>
            <button class="signupwith_icon"></button>
        </div>
    </form>

    
</body>
</html>