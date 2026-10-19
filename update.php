<?php
session_start();
require_once 'db/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location:login.php");
    exit();
}

if(isset($_POST['submit_update'])){

    $id = $_POST['id'];
    $patient_name = $_POST['patient_name'];
    $sample_type = $_POST['sample_type'];
    $collection_date = $_POST['collection_date'];
    $status = $_POST['status'];

    $sql="UPDATE samples SET
                patient_name = :patient_name, 
                sample_type = :sample_type, 
                collection_date = :collection_date, 
                status = :status
            WHERE id = :id";
    $stmt=$conn->prepare($sql);

    try{
        $stmt->execute([
            ':patient_name'     => $patient_name,
            ':sample_type'      => $sample_type,
            ':collection_date'  => $collection_date,
            ':status'           => $status,
            ':id'               => $id
        ]);//συντομογραφία bindParam
        header("Location: index.php?success=1");
        exit();
    }catch(PDOException $e) {
        die("Σφάλμα κατά την ενημέρωση: " . $e->getMessage());
    }

} else {
    // Αν κάποιος προσπαθήσει να μπει στο αρχείο απευθείας χωρίς να πατήσει το κουμπί
    header("Location: index.php");
    exit();
}
?>


