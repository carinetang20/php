<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "../includes/navbar.php";

if (!isset($_SESSION['user_id'])){
    header("Location:../auth/login.php");
    exit();
}
$user_id = $_SESSION['user_id'];






?>


