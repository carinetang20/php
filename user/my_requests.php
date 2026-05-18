<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "../includes/sidebar.php";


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

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        
        body{
            background: #0f172a;
            color: white;
            opacity: 0;
            transform: translateY(20px) scale(0.98);
            filter: blur(8px);
            animation: pageIn 0.6s ease forwards;
        }
        body.fade-out{
            opacity: 0;
            transition: opacity 0.5s ease;
            transform: translateY(-20px) scale(1.02);
            filter: blur(8px);
            transition: 0.5s ease;
        }

        @keyframes pageIn{
        to{
            opacity: 1;
            transform: translateY(0) scale(1);
            filter: blur(0);
        }
}

        .hero-section{
            background: linear-gradient(135deg,#2563eb,#7c3aed);
            border-radius: 24px;
            padding: 40px;
            margin-bottom: 35px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.35);
        }

        .hero-section h1{
            font-weight: bold;
        }

        .requests-card{
            background: #1e293b;
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255,255,255,0.05);
            box-shadow: 0 10px 25px rgba(0,0,0,0.25);
        }

        .table{
            color: white;
            margin-bottom: 0;
        }

        .table thead{
            background: #334155;
        }

        .table thead th{
            border: none;
            padding: 18px;
            font-size: 0.95rem;
        }

        .table tbody tr{
            transition: 0.2s;
        }

        .table tbody tr:hover{
            background: rgba(255,255,255,0.03);
        }

        .table td{
            border-color: rgba(255,255,255,0.05);
            padding: 18px;
            vertical-align: middle;
        }

        .service-name{
            font-weight: 600;
        }

        .status-badge{
            padding: 8px 14px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .badge-pending{
            background: rgba(245,158,11,0.15);
            color: #fbbf24;
        }

        .badge-approved{
            background: rgba(34,197,94,0.15);
            color: #4ade80;
        }

        .badge-rejected{
            background: rgba(239,68,68,0.15);
            color: #f87171;
        }

        .back-btn{
            border-radius: 12px;
            padding: 10px 18px;
            font-weight: 600;
        }

        .empty-box{
            text-align: center;
            padding: 60px 20px;
            color: #94a3b8;
        }

        .empty-box i{
            font-size: 4rem;
        }

    </style>

</head>

<body class="d-flex flex-column min-vh-100">

<div class="container py-5 flex-grow-1">

    <!-- HERO -->
    <div class="hero-section d-flex justify-content-between align-items-center flex-wrap">

        <div>
            <h1>
                <i class="bi bi-list-check me-2"></i>
                My Requests
            </h1>

            <p class="mb-0 mt-2">
                Track all your submitted community service requests here.
            </p>
        </div>

        <div class="mt-3 mt-md-0">
           <a href="#" onclick="changePage('dashboard.php')" class="btn btn-light back-btn">
            <i class="bi bi-arrow-left"></i>
            Back to Dashboard
            </a>
        </div>

    </div>

    <!-- requests table -->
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

                        <td class="service-name">
                            <?= $row['title'] ?>
                        </td>

                        <td>

                            <?php
                            $status = $row['status'];

                            if($status == "pending"){
                                echo "<span class='status-badge badge-pending'>
                                <i class='bi bi-hourglass-split me-1'></i> Pending
                                </span>";
                            }

                            if($status == "approved"){
                                echo "<span class='status-badge badge-approved'>
                                <i class='bi bi-check-circle me-1'></i> Approved
                                </span>";
                            }

                            if($status == "rejected"){
                                echo "<span class='status-badge badge-rejected'>
                                <i class='bi bi-x-circle me-1'></i> Rejected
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

            <h3 class="mt-4">No Requests Yet</h3>

            <p>
                You have not joined any community services yet.
            </p>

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