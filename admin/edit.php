<?php
include 'config.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM programs WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $location = $_POST['location'];
    $date = $_POST['date'];

    $conn->query("UPDATE programs SET title='$title',description='$desc', location='$location',date='$date' WHERE id=$id");

}
?>

<form method="POST">
    <input type="text" name="title" value="<?= $row['title'] ?>"><br>
    <textarea name="description"><?=  $row['description'] ?></textarea><br>
    <input type="text" name="location" value="<?= $row['location'] ?>"><br>
    <button name="update">Update</button>

</form>