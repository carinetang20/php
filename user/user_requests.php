<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "user_sidebar.php";
include "../includes/theme.php";

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
SELECT services.title, requests.status
FROM requests
JOIN services ON services.id = requests.service_id
WHERE user_id=?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Requests</title>

<link rel="stylesheet" href="../includes/theme.css">
<style>

body{
    min-height:100vh;
    overflow-x:hidden;
    overflow-y:auto; 

    position:relative;

    animation:pageIn 0.8s ease;

    transition:
        transform 0.75s cubic-bezier(0.22, 1, 0.36, 1),
        opacity 0.75s ease;
}

@keyframes pageIn{
    from{
        opacity:0;
        transform:translateY(25px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}
@keyframes pageFade{
    from{
        opacity:0;
        transform:translateY(12px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.bg-glow{
    position: fixed;
    inset: -120px;
    z-index: -1;
    pointer-events:none;

    background:
        radial-gradient(circle at 20% 20%, rgba(34,197,94,0.25), transparent 40%),
        radial-gradient(circle at 80% 30%, rgba(20,184,166,0.20), transparent 45%),
        radial-gradient(circle at 50% 80%, rgba(34,197,94,0.15), transparent 50%);

    filter: blur(100px);
    opacity: 0.9;
}

.hero-section{
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(18px);

    border: 1px solid rgba(34,197,94,0.25);

    border-radius: 28px;
    padding: 45px;
    margin-bottom: 30px;

    box-shadow: 0 20px 50px rgba(0,0,0,0.35);

    position: relative;
    overflow:hidden;
}

.hero-section::before{
    content:"";
    position:absolute;
    top:-60%;
    left:-50%;
    width:200%;
    height:200%;

    background: linear-gradient(
        45deg,
        transparent,
        rgba(34,197,94,0.10),
        transparent
    );

    transform: rotate(25deg);
    animation: shine 6s linear infinite;
}

@keyframes shine{
    0%{transform: translateX(-50%) rotate(25deg);}
    100%{transform: translateX(50%) rotate(25deg);}
}

.hero-section h1{
    font-weight:800;
}

.hero-section p{
    color:black;
}

.request-card{
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(18px);

    border: 1px solid rgba(34,197,94,0.25);
    border-radius: 22px;

    padding: 20px;

    box-shadow: 0 12px 30px rgba(0,0,0,0.35);

    transition: 0.3s ease;
    position: relative;
    overflow: hidden;
}

.request-card:hover{
    transform: translateY(-5px);
    background: rgba(255,255,255,0.09);
    box-shadow: 0 18px 45px rgba(0,0,0,0.45);
}

.request-card::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:3px;
    background: linear-gradient(90deg,#22c55e,#14b8a6,#3b82f6);
    opacity:0.8;
}
.status-badge{
    padding:8px 14px;
    border-radius:999px;
    font-size:0.85rem;
    font-weight:600;
    display:inline-flex;
    align-items:center;
    gap:6px;
    backdrop-filter: blur(10px);
}

.badge-pending{
    background: rgba(245,158,11,0.15);
    color:white;
    border:1px solid rgba(245,158,11,0.25);
}

.badge-approved{
    background: rgba(34,197,94,0.15);
    color:white;
    border:1px solid rgba(34,197,94,0.25);
}

.badge-rejected{
    background: rgba(239,68,68,0.15);
    color:white;
    border:1px solid rgba(239,68,68,0.25);
}

.empty-box{
    text-align:center;
    padding:70px 20px;
    color:white;
}

.empty-box i{
    font-size:4rem;
    opacity:0.7;
}
.container{
    position:relative;
    z-index:2;
}
</style>
</head>

<body class="d-flex flex-column min-vh-100">

<div class="bg-glow"></div>

<div class="container py-5 flex-grow-1">

    <div class="hero-section d-flex justify-content-between align-items-center flex-wrap">

        <div>
            <h1>
                <i class="bi bi-list-check me-2"></i>
                My Requests
            </h1>

            <p class="mb-0 mt-2">
                Track your community service applications in real time.
            </p>
        </div>

    </div>

    <div class="requests-card">

<?php if($result->num_rows > 0): ?>

<div class="row g-3">

<?php while($row = $result->fetch_assoc()): ?>

<?php
$status = $row['status'];

if($status == "pending"){
    $badge = "badge-pending";
    $icon = "bi-hourglass-split";
    $text = "Pending";
}

if($status == "approved"){
    $badge = "badge-approved";
    $icon = "bi-check-circle";
    $text = "Approved";
}

if($status == "rejected"){
    $badge = "badge-rejected";
    $icon = "bi-x-circle";
    $text = "Rejected";
}
?>

<div class="col-md-6 col-lg-4">

    <div class="request-card h-100">

        <div class="d-flex justify-content-between align-items-start">

            <div>
                <h5 class="mb-2 fw-bold">
                    <?= $row['title'] ?>
                </h5>

                <p class="mb-0" style="font-size:0.9rem;">
                    Service Request
                </p>
            </div>

            <span class="status-badge <?= $badge ?>">
                <i class="bi <?= $icon ?>"></i>
                <?= $text ?>
            </span>

        </div>

    </div>

</div>

<?php endwhile; ?>

</div>

<?php else: ?>

<div class="empty-box">
    <i class="bi bi-inbox"></i>
    <h3 class="mt-3">No Requests Yet</h3>
    <p>Start by joining a community service program.</p>
</div>

<?php endif; ?>

</div>

</div>
<script src="../includes/theme-toggle.js"></script>
<?php include "../includes/footer.html"; ?>

</body>
</html>