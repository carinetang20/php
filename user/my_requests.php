<?php
include "db.php";
include "header.php";

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
SELECT services.title, requests.status
FROM requests
JOIN services ON services.id = requests.service_id
WHERE user_id=?
");
$stmt->execute([$user_id]);
?>

<h3>My Requests</h3>

<table class="table table-bordered">
<tr>
<th>Service</th>
<th>Status</th>
</tr>

<?php foreach($stmt as $row): ?>
<tr>
<td><?= $row['title'] ?></td>
<td>
<?php
$status = $row['status'];
if($status=="pending") echo "<span class='badge bg-warning'>Pending</span>";
if($status=="approved") echo "<span class='badge bg-success'>Approved</span>";
if($status=="rejected") echo "<span class='badge bg-danger'>Rejected</span>";
?>
</td>
</tr>
<?php endforeach; ?>

</table>

<?php include "footer.php"; ?>