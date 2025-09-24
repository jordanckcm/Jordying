<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <link rel="stylesheet" href="index.css?<?= time(); ?>">
    <link rel="stylesheet" href="home.css?<?= time(); ?>">
</head>
<body>
    <?php
        session_start();

        if (!isset($_SESSION['name'])) {
            header("Location: login.php");
            exit();
        }

        $name = $_SESSION['name'];
    ?>

    <div class="welcome_container">
        <div class="welcome_content">
            <form action="index.php" method="post">
                <h1>Welcome, <?= htmlspecialchars($name); ?>. </h1>
                <div class="profilecontainer"></div>
                <button type="submit" name="logout">Logout</button>
            </form>
        </div>
    </div>
</body>
</html>
