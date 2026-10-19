<?php

$host = "localhost";
$port="3307";
$username = "root";
$password = "";
$dbname = "sampledb";
try{
    $conn =new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}


?>