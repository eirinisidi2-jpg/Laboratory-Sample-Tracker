<?php

require_once "db/config.php";

$sql = 'SELECT samples.*, users.username 
        FROM samples 
        INNER JOIN users ON samples.user_id = users.user_id';
$stmt = $conn->prepare($sql);
$stmt->execute();
$samples = $stmt->fetchAll();


if (isset($_GET['sampleId'])) {

    $sampleId = $_GET['sampleId'];

    
    $sql = 'SELECT samples.*,users.username
            FROM samples
            INNER JOIN users ON samples.user_id=user.user_id';
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $sampleId);
    $stmt->execute();
    $sample = $stmt->fetch();
}
?>