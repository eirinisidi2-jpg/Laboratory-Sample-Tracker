<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/LABORATORY SAMPLE TRACKER/css/project.css?v=5">
    <link rel="stylesheet" href="/LABORATORY SAMPLE TRACKER/css/style.css?v=2">  
</head>
<body>
    <div class="parallax">
        <div class="bgblack">
            <header>
                <h1> Laboratory Sample Tracker</h1>
                <div class="hamburger-nav">
                    <div class="line"></div>
                    <div class="line"></div>
                    <div class="line"></div>
                </div>
                <div class="col">
                    <nav>
                        <?php if(!isset($_SESSION['user_id'])){ ?>
                        <a href="/Laboratory Sample Tracker/login.php">Login</a>
                        <?php } else { ?>
                        <a href="/Laboratory Sample Tracker/index.php">Home</a>
                        <a href="/Laboratory Sample Tracker/dashboard/profile.php">Profile</a>
                        <a href="/Laboratory Sample Tracker/logout.php">Logout</a>
                        <?php } ?>
                        <a href="/Laboratory Sample Tracker/makepassword.php">Make Password</a>
                    </nav> 
                </div>
            </header>