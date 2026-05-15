<?php
include "config.php";

if(isset($_POST['submit'])){

    $title = $_POST['title'];
    $desc = $_POST['description'];
    $location = $_POST['location'];
    $date = $_POST['date'];

    $conn->query("INSERT INTO programs(title,description,location,date)
                  VALUES('$title','$desc','$location','$date')");

    header("Location: community_services.php");
    exit();
}
?>

<form method="POST">
    <input type="text" name="title" placeholder="Title"><br>

    <textarea name="description"></textarea><br>

    <input type="text" name="location"><br>

    <input type="date" name="date"><br>

    <button name="submit">Add Program</button>
</form>