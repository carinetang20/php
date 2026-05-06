<?php
include 'config.php';

$id = $_GET['id'];
$conn->query("DELETE FROM programs WHERE id=$id");

header("Location:index.php");
?>