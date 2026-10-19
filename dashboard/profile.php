<?php 
session_start();
include_once "../includes/header.php"; ?>

<h2>Welcome <?php echo $_SESSION['username']; ?>!</h2>





<?php include_once "../includes/footer.php"; ?>