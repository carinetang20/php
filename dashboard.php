<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);



include "db.php";
include "includes/navbar.php";

if (!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];



// total services
$totalServices = $conn->query("SELECT COUNT(*) as total FROM services")
    ->fetch_assoc()['total'];

// my requests
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalRequests = $stmt->get_result()->fetch_assoc()['total'];

// approved
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id=? AND status='approved'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalApproved = $stmt->get_result()->fetch_assoc()['total'];

// pending
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id=? AND status='pending'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalPending = $stmt->get_result()->fetch_assoc()['total'];

// rejected
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id=? AND status='rejected'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalRejected = $stmt->get_result()->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-dark text-white d-flex flex-column min-vh-100">

<div class="container flex-grow-1 mt-4">

    <h2 class="mb-4">Welcome to Community Connect!</h2>

    <!-- ROW 1 -->
    <div class="row text-center mb-4">

        <div class="col-md-4 mb-3">
            <div class="card bg-secondary text-white p-3 shadow">
                <i class="bi bi-grid fs-3"></i>
                <h5><?= $totalServices ?></h5>
                <small>Total Services</small>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-secondary text-white p-3 shadow">
                <i class="bi bi-list fs-3"></i>
                <h5><?= $totalRequests ?></h5>
                <small>My Requests</small>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-success text-white p-3 shadow">
                <i class="bi bi-check-circle fs-3"></i>
                <h5><?= $totalApproved ?></h5>
                <small>Approved</small>
            </div>
        </div>

    </div>

    <!-- ROW 2 -->
    <div class="row text-center">

        <div class="col-md-6 mb-3">
            <div class="card bg-warning text-dark p-3 shadow">
                <i class="bi bi-hourglass-split fs-3"></i>
                <h5><?= $totalPending ?></h5>
                <small>Pending</small>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card bg-danger text-white p-3 shadow">
                <i class="bi bi-x-circle fs-3"></i>
                <h5><?= $totalRejected ?></h5>
                <small>Rejected</small>
            </div>
        </div>

    </div>

</div>

<!-- FOOTER -->
<?php include "includes/footer.html"; ?>

</body>
</html>