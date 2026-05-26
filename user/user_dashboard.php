<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "user_sidebar.php";
include "../includes/theme.php";

if (!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'] ?? 'User';

$search = "";
$likeSearch = "%";

if(isset($_GET['search']) && !empty(trim($_GET['search']))){
    $search = trim($_GET['search']);
    $likeSearch = "%$search%";

    $stmt = $conn->prepare("SELECT * FROM services WHERE title LIKE ? OR description LIKE ?");
    $stmt->bind_param("ss", $likeSearch,$likeSearch);
    $stmt->execute();

    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM services ORDER BY event_date ASC");
}

// Requests
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalRequests = $stmt->get_result()->fetch_assoc()['total'];

// Approved
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id=? AND status='approved'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalApproved = $stmt->get_result()->fetch_assoc()['total'];

// Pending
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id=? AND status='pending'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalPending = $stmt->get_result()->fetch_assoc()['total'];

// Rejected
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id=? AND status='rejected'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalRejected = $stmt->get_result()->fetch_assoc()['total'];

$total = max($totalRequests, 1);

$approvedPercent = ($totalApproved / $total) * 100;
$pendingPercent = ($totalPending / $total) * 100;
$rejectedPercent = ($totalRejected / $total) * 100;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="../includes/theme.css">

<link rel="stylesheet" href="../includes/dashboard.css">

</head>
<?php
$user_id = $_SESSION['user_id'] ?? 0;
$theme = getTheme($conn, $user_id);
?>

<body class="<?= htmlspecialchars(trim(bodyTheme($theme))) ?>"><div class="container py-5">

    <div class="dashboard-top">

        <a href="user_notifications.php" class="notification-btn">
            <i class="bi bi-bell-fill"></i>

            <span class="notification-dot"></span>
        </a>

    </div>

   <div class="dashboard-header">

    <div class="row align-items-center">

        <div class="col-lg-7 text-lg-start text-center">

            <span class="hero-badge">
                <i class="bi bi-stars me-2"></i>
                Community Service 
            </span>

            <h1 class="hero-title mt-3">
                Welcome back,
                <?= htmlspecialchars($user_name) ?>!
            </h1>

            <p class="hero-text mt-4">

                Community Connect is a digital platform designed to help users from all around the world to join community services and stay connected with local programs in a faster and more convenient way.

            </p>

            <div class="hero-buttons mt-4">

                

                <a href="user_feedback.php" class="btn-glass px-4">
                    <i class="bi bi-chat-dots-fill me-2"></i>
                    Give Feedback
                </a>

            </div>

        </div>


      
        <div class="col-lg-5 text-center mt-4 mt-lg-0">

            <div class="image-glow-wrapper">

                <div class="glow-circle"></div>

                <img src="../images/dashboard.png"
                     class="dashboard-img"
                     alt="Dashboard Image">

            </div>

        </div>

    </div>

</div>
<form method="GET" class="mb-5">
        <div class="input-group search-box shadow-lg">

            <span class="input-group-text bg-transparent border-0 text-success">
                <i class="bi bi-search"></i>
            </span>

            <input type="text"
                   class="form-control"
                   name="search"
                   placeholder="Search services..."
                   value="<?= $search ?>">

            <button class="searchbtn px-4">
                Search
            </button>
        </div>
    </form>

    <h4 class="mb-4">
        <i class="bi bi-speedometer2 me-2"></i>
        Dashboard Overview
    </h4>

    <div class="stat-card text-center mb-4">

        <h5 class="mb-3">
            <i class="bi bi-pie-chart-fill me-2"></i>
            Request Analytics
        </h5>

        <div class="circle-chart mx-auto mb-3">

            <div class="circle-inner">
                <div class="card-title counter" data-target="<?= $totalRequests ?>">0</div>

                <small>
                    <i class="bi bi-clipboard-data me-1"></i>
                    Total
                </small>
            </div>

        </div>

        <div class="d-flex justify-content-center gap-2 flex-wrap">

            <span class="badge bg-success">
                <i class="bi bi-check-circle me-1"></i>
                Approved <?= round($approvedPercent) ?>%
            </span>

            <span class="badge bg-warning text-dark">
                <i class="bi bi-hourglass-split me-1"></i>
                Pending <?= round($pendingPercent) ?>%
            </span>

            <span class="badge bg-danger">
                <i class="bi bi-x-circle me-1"></i>
                Rejected <?= round($rejectedPercent) ?>%
            </span>

        </div>

    </div>

    <div class="row g-4">

        <div class="col-md-6">

            <div class="stat-card"
                onclick="window.location.href='user_requests.php'">

                <h6>
                    <i class="bi bi-list-task text-success me-2"></i>
                    My Requests
                </h6>

                <div class="card-title counter" data-target="<?= $totalRequests ?>">0</div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="stat-card"
                onclick="window.location.href='approved.php'">

                <h6>
                    <i class="bi bi-check-circle me-2 text-success"></i>
                    Approved
                </h6>

                <div class="card-title counter" data-target="<?= $totalApproved ?>">0</div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="stat-card"
                 onclick="window.location.href='pending.php'">

                <h6>
                    <i class="bi bi-hourglass-split me-2 text-success"></i>
                    Pending
                </h6>

                <div class="card-title counter" data-target="<?= $totalPending ?>">0</div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="stat-card"
                onclick="window.location.href='rejected.php'">

                <h6>
                    <i class="bi bi-x-circle me-2 text-success"></i>
                    Rejected
                </h6>

                <div class="card-title counter" data-target="<?= $totalRejected ?>">0</div>

            </div>

        </div>

    </div>

</div>

<script>

function animateCounters(){

    document.querySelectorAll(".counter").forEach(counter => {

        let target = +counter.dataset.target;
        let current = 0;
        let step = target / 60;

        let timer = setInterval(() => {

            current += step;

            if(current >= target){

                counter.innerText = target;
                clearInterval(timer);

            } else {

                counter.innerText = Math.floor(current);
            }

        }, 16);

    });

}

function revealCards(){

    document.querySelectorAll(".stat-card").forEach((card, i) => {

        setTimeout(() => {

            card.classList.add("show");

        }, i * 120);

    });

}

window.addEventListener("load", () => {

    animateCounters();
    revealCards();

});

</script>
<script src="../includes/theme-toggle.js"></script>

<?php include "../includes/footer.html"; ?>

</body>
</html>