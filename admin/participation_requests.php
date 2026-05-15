<?php
session_start();
include "../db.php";
include "admin_sidebar.php";
if (isset($_GET['approve'])){
    $id = $_GET['approve'];
    $conn->query("UPDATE requests SET status='approved' WHERE id=$id");
}
if (isset($_GET['reject'])){
    $id = $_GET['reject'];
    $conn->query("UPDATE requests SET status='rejected' WHERE id=$id");
}

$result= $conn->query("
    SELECT requests.id, users.name, services.title, requests.status
    FROM requests
    JOIN users ON requests.user_id = users.id
    JOIN services ON requests.service_id = services.id");
while ($row = $result->fetch_assoc()){
    echo $row['name']." - ".$row['title']." - ".$row['status'];
    echo " <a href='?approve=".$row['id']."'>Approve</a>";

}
?>
<!DOCTYPE html>
<html>
    <head>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
    body{
        background:#0f172a;
        overflow-x:hidden;
    }

    </style>

    </head>
    <body>
        
    </body>
</html>