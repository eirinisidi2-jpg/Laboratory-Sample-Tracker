<?php
session_start();

require_once "db/config.php";
include_once "includes/header.php";

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if($_POST){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");//συντομογραφία αντι για $sql
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $user = $stmt->fetch();
    if($user && password_verify($password, $user['password'])){
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_id'] = $user['user_id'];
        
        header("Location:/Laboratory Sample Tracker/dashboard/profile.php");
        exit();
    }else{
        $error = "Invalid username or password";
        header("Location: login.php?error=" . urlencode($error));
    }
}
?>

<main class="main-content">
    <h2 class="text-center">Login</h2>
    <div class="container-form">
        <?php if(!isset($_SESSION['username'])){ ?>
        <form action="login.php" method="POST" class="d-flex flex-column align-center">

                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            
        
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            
            <input type="submit" value="Login" class="m-1">
        </form>
    </div>
    <?php } else { 
        echo '<p>Welcome, ' . $_SESSION['username'] . '!</p>';
    } ?>
</main>

<?php include_once "includes/footer.php"; ?>