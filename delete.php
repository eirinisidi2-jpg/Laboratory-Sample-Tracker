<?php
session_start();
require_once 'db/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])){

    $id=$_GET['id'];

    $sql="DELETE FROM samples WHERE id=:id";
    $stmt=$conn->prepare($sql);
    $stmt->bindParam(':id',$id);
    $stmt->execute();
    header("Location:/LABORATORY SAMPLE TRACKER/index.php");
    exit();
}
?>