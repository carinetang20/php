<?php
if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    $conn->query("DELETE FROM programs WHERE id=$id");

    header("Location: community_services.php");
    exit();
}
?>