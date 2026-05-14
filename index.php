<?php
session_start();
include "db.php";
header("Location:auth/login.php");
exit();
?>