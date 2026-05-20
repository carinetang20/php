<?php
session_start();
include "../db.php";

$result = mysqli_query($conn,
"SELECT * FROM notifications ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notifications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-white">

<div class="container py-5">

<h2 class="mb-4">Notifications</h2>

<?php while($row = mysqli_fetch_assoc($result)): ?>

<div class="card bg-secondary text-white mb-3 p-3">
    <h5><?= $row['title'] ?></h5>
    <p><?= $row['message'] ?></p>
    <small><?= $row['created_at'] ?></small>
</div>

<?php endwhile; ?>

</div>

</body>
</html>