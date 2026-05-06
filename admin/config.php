<?php
$conn = new mysqli("localhost","root","","communityconnect");

if ($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);

}
?>