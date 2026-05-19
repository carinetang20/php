<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "../includes/header.php";

include "sidebar.php";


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

<head>
    <link rel="stylesheet" href="../includes/sidebar.css">
<style>

html{
    scroll-behavior: smooth;
}

body{
    background:#0f172a;
    color:white;
    overflow-x:hidden;
    animation:pageFade 0.7s ease;
    min-height:100vh;
}
.bg-glow{
    position: fixed;
    inset: -120px;
    overflow: hidden;
    pointer-events: none;
    z-index: -1;

    background:
        radial-gradient(circle at 15% 20%, rgba(59,130,246,0.30), transparent 35%),
        radial-gradient(circle at 80% 30%, rgba(168,85,247,0.25), transparent 35%),
        radial-gradient(circle at 50% 80%, rgba(34,197,94,0.22), transparent 35%);

    filter: blur(100px);
    opacity: 0.9;

    animation: floatGlow 10s ease-in-out infinite alternate;
}

@keyframes floatGlow{
    from{
        transform: translateY(0px);
    }
    to{
        transform: translateY(-20px);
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



body.fade-out{
    opacity: 0;
    transition: 0.5s ease;
    transform: translateY(-20px);
    filter: blur(10px);
}


.hero-section{
    background: rgba(37, 99, 235, 0.15);
    backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 26px;
    padding: 40px;
    margin-bottom: 30px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.35);
    position: relative;
    overflow: hidden;
}

.hero-section::before{
    content:"";
    position:absolute;
    top:-50%;
    left:-50%;
    width:200%;
    height:200%;
    background: linear-gradient(45deg, transparent, rgba(255,255,255,0.08), transparent);
    transform: rotate(25deg);
    animation: shine 6s infinite linear;
}

@keyframes shine{
    0%{transform: translateX(-50%) rotate(25deg);}
    100%{transform: translateX(50%) rotate(25deg);}
}

.hero-section h1{
    font-weight: 800;
}


.requests-card{
    background: rgba(30, 41, 59, 0.7);
    backdrop-filter: blur(14px);
    border-radius: 22px;
    padding: 25px;
    border: 1px solid rgba(255,255,255,0.08);
    box-shadow: 0 12px 30px rgba(0,0,0,0.35);
}


.table{
    color: white;
    margin-bottom: 0;
}

.table thead{
    background: rgba(51, 65, 85, 0.7);
}

.table thead th{
    border: none;
    padding: 16px;
}

.table tbody tr{
    transition: 0.25s ease;
}

.table tbody tr:hover{
    background: rgba(255,255,255,0.05);
    transform: scale(1.01);
}

.table td{
    border-color: rgba(255,255,255,0.06);
    padding: 16px;
}


.status-badge{
    padding: 8px 14px;
    border-radius: 999px;
    font-size: 0.85rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    backdrop-filter: blur(10px);
}

.badge-pending{
    background: rgba(245,158,11,0.15);
    color: #fbbf24;
    border: 1px solid rgba(245,158,11,0.25);
}

.badge-approved{
    background: rgba(34,197,94,0.15);
    color: #4ade80;
    border: 1px solid rgba(34,197,94,0.25);
}

.badge-rejected{
    background: rgba(239,68,68,0.15);
    color: #f87171;
    border: 1px solid rgba(239,68,68,0.25);
}


.back-btn{
    border-radius: 14px;
    padding: 10px 18px;
    font-weight: 600;
    transition: 0.25s ease;
}

.back-btn:hover{
    transform: translateY(-2px);
}


.empty-box{
    text-align: center;
    padding: 70px 20px;
    color: #94a3b8;
}

.empty-box i{
    font-size: 4rem;
    opacity: 0.7;
}

</style>
</head>

<body class="d-flex flex-column min-vh-100">

<div class="container py-5 flex-grow-1">


<div class="hero-section d-flex justify-content-between align-items-center flex-wrap">

    <div>
        <h1>
            <i class="bi bi-list-check me-2"></i>
            My Requests
        </h1>
        <p class="mb-0 mt-2 text-secondary">
            Track your community service applications in real time.
        </p>
    </div>

    <div class="mt-3 mt-md-0">
        <a href="#" onclick="changePage('dashboard.php')" class="btn btn-light back-btn">
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>
    </div>

</div>


<div class="requests-card">

<?php if($result->num_rows > 0): ?>

<div class="table-responsive">

<table class="table align-middle">

<thead>
<tr>
    <th>Service Name</th>
    <th>Status</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()): ?>

<tr>

    <td class="fw-semibold">
        <?= $row['title'] ?>
    </td>

    <td>

        <?php
        $status = $row['status'];

        if($status == "pending"){
            echo "<span class='status-badge badge-pending'>
                <i class='bi bi-hourglass-split'></i> Pending
            </span>";
        }

        if($status == "approved"){
            echo "<span class='status-badge badge-approved'>
                <i class='bi bi-check-circle'></i> Approved
            </span>";
        }

        if($status == "rejected"){
            echo "<span class='status-badge badge-rejected'>
                <i class='bi bi-x-circle'></i> Rejected
            </span>";
        }
        ?>

    </td>

</tr>

<?php endwhile; ?>

</tbody>
</table>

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

<script>
function changePage(url){
    document.body.classList.add("fade-out");

    setTimeout(() => {
        window.location.href = url;
    }, 500);
}
</script>

<?php include "../includes/footer.html"; ?>

</body>
</html>