<?php
session_start();
include "../db.php";
include "../includes/theme.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);
?>
<link rel="stylesheet" href="../includes/theme.css">

<?php
include "../includes/footer.html";
?>
