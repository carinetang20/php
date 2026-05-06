<?php
include 'config.php';
?>

<form method="GET">
    <input type="text" name="search" placeholder="Search program">
    <button type="submit">Search</button>
</form>
<a href="add.php">Add New Program</a>

<?php
$search = $_GET['search']??'';

$sql = "SELECT * FROM programs
        WHERE title LIKE '%$search%'
        OR location LIKE '%$search%'";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    echo $row['title'] . " - " . $row['location'];
    echo " <a href='edit.php?id=".$row['id']."'>Edit</a>";
    echo " <a href='delete.php?id=".$row['id']."'>Delete</a><br>";
}
?>