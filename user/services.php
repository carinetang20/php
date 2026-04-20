<?php
include "db.php";
include "header.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

$search = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $stmt = $conn->prepare("SELECT * FROM services WHERE title LIKE ?");
    $stmt->execute(["%$search%"]);
} else {
    $stmt = $conn->query("SELECT * FROM services");
}
?>

<h3>Community Services</h3>

<form method="GET" class="mb-3">
<input class="form-control" name="search" placeholder="Search services...">
</form>

<div class="row">
<?php foreach($stmt as $row): ?>
<div class="col-md-4">
<div class="card p-3 mb-3 shadow">
<h5><?= $row['title'] ?></h5>
<p><?= $row['description'] ?></p>
<p><b><?= $row['event_date'] ?></b></p>

<a href="join.php?id=<?= $row['id'] ?>" class="btn btn-success">Join</a>
</div>
</div>
<?php endforeach; ?>
</div>

<?php include "footer.php"; ?>