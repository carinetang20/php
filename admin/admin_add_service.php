<?php
include "db.php";

if (isset($_POST['add'])){
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $date = $_POST['date'];
    $loc = $_POST['location'];

    $sql = "INSERT INTO services (title,description, event_date, location) VALUES ('$title','$desc','$date','$loc')";

    if ($conn->query($sql)){
        echo "Service added!";
    }
}
?>

<form method="POST">
    Title: <input type="title"><br>
    Description: <textarea name="description"></textarea><br>
    Date: <input type="date" name="date"><br>
    Location: <input name="location"><br>
    <button name="add">Add</button>
</form>
