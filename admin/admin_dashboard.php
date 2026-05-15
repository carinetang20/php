<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "admin_sidebar.php";

if (!isset($_SESSION['user_id'])){
    header("Location:../auth/login.php");
}
$user_id = $_SESSION['user_id'];



?>
<!DOCTYPE html>
<html>
    <head>
        <style>
        </style>

    </head>
    <body>
        
    <?php
        include "../includes/footer.html";
    ?>
    </body>
</html>



