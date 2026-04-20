<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
$service_id = $_GET['id'];

$sql = "INSERT INTO requests (user_id, service_id) VALUES ('$user_id', 'service_id')";

if ($conn->query($sql)){
    echo "Request sent !";
}else {
    echo "Error!";
}
?>