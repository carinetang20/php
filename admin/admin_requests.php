<?php
include "db.php";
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