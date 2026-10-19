<?php
session_start();

require_once "db/config.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $patient_name = $_POST["patient_name"];
    $sample_type = $_POST["sample_type"];
    $collection_date = $_POST["collection_date"];
    $status = $_POST["status"];

    $sql='INSERT INTO samples (patient_name, sample_type, collection_date, status, user_id) VALUES (:patient_name, :sample_type, :collection_date, :status, :user_id)';
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':patient_name' => $patient_name,
        ':sample_type' => $sample_type,
        ':collection_date' => $collection_date,
        ':status' => $status,
        ':user_id'=> $_SESSION['user_id']// connection bewteen tables
    ]);
    header("Location: index.php");
    exit();
}
?>