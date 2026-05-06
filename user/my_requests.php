<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "../includes/navbar.php";



if (!isset($_SESSION['user_id'])){
    header("Location:../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
SELECT services.title, requests.status
FROM requests
JOIN services ON services.id = requests.service_id
WHERE user_id=?
");

$stmt->bind_param("i",$user_id); // i = integer
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Requests</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #0f172a;
        }

        .page-title {
            font-weight: 600;
        }

        .card {
            border-radius: 16px;
            background: #1e293b;
            border: none;
        }

        .table {
            border-radius: 12px;
            overflow: hidden;
        }

        .table thead {
            background: #1e293b;
        }

        .table tbody tr {
            background: #1e293b;
            transition: 0.2s;
        }

        .table tbody tr:hover {
            background: #334155;
        }

        .badge {
            padding: 6px 12px;
            font-size: 0.8rem;
            border-radius: 8px;
        }
    </style>
</head>

<body class="text-white d-flex flex-column min-vh-100">

<div class="container mt-5">

    <!-- TITLE -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">
            <i class="bi bi-list me-2"></i> My Requests
        </h2>

        <!-- Back button -->
        <a href="../dashboard.php" class="btn btn-outline-light btn-sm">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <!-- CARD WRAPPER -->
    <div class="card p-4 shadow">

        <div class="table-responsive">
            <table class="table text-white align-middle mb-0">

                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                <?php while($row = $result->fetch_assoc()):?>
                    <tr>
                        <td><?= $row['title'] ?></td>
                        <td>
                            <?php
                            $status = $row['status'];

                            if($status=="pending"){
                                echo "<span class='badge bg-warning text-dark'>Pending</span>";
                            }
                            if($status=="approved"){
                                echo "<span class='badge bg-success'>Approved</span>";
                            }
                            if($status=="rejected"){
                                echo "<span class='badge bg-danger'>Rejected</span>";
                            }
                            ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>

            </table>
        </div>

    </div>

</div>

</body>
</html>
<?php include "../includes/footer.html"; ?>