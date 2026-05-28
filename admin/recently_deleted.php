<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "../includes/theme.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$deletedServices = mysqli_query($conn,
"SELECT * FROM deleted_services
ORDER BY deleted_at DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Recently Deleted Services</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="../includes/theme.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    min-height:100vh;

    overflow-x:hidden;
}

@keyframes pageIn{
    from{
        opacity:0;
        transform:translateY(20px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.back-wrapper{
    padding:30px 40px 0;
}

.back-btn{
    width:48px;
    height:48px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:50%;

    text-decoration:none;

    background:rgba(255,255,255,0.08);

    border:1px solid rgba(255,255,255,0.1);

    backdrop-filter:blur(10px);

    color:white;

    font-size:20px;

    transition:0.3s;
}

.back-btn:hover{
    transform:translateX(-3px) scale(1.05);

    background:rgba(34,197,94,0.2);

    box-shadow:0 0 20px rgba(34,197,94,0.35);
}

.main-container{
    width:100%;

    display:flex;
    justify-content:center;

    padding:20px 25px 60px;

    animation:pageIn 0.5s ease;
}

.deleted-card{
    width:100%;
    max-width:1200px;

    background:rgba(255,255,255,0.06);

    border:1px solid rgba(255,255,255,0.1);

    backdrop-filter:blur(18px);

    border-radius:28px;

    padding:35px;

    position:relative;
    overflow:hidden;

    box-shadow:0 15px 40px rgba(0,0,0,0.35);
}

.deleted-card::before{
    content:"";

    position:absolute;

    width:260px;
    height:260px;

    background:rgba(34,197,94,0.15);

    border-radius:50%;

    top:-120px;
    right:-120px;

    filter:blur(70px);
}

.deleted-card::after{
    content:"";

    position:absolute;

    width:220px;
    height:220px;

    background:rgba(59,130,246,0.15);

    border-radius:50%;

    bottom:-100px;
    left:-100px;

    filter:blur(70px);
}

.content{
    position:relative;
    z-index:2;
}

.page-title{
    font-size:32px;
    font-weight:700;

    margin-bottom:25px;
}

.table-wrapper{
    overflow-x:auto;
}

.custom-table{
    width:100%;
    border-collapse:collapse;
}

.custom-table th{
    background:rgba(34,197,94,0.18);

    padding:16px;

    text-align:left;

    font-size:15px;

    border-bottom:1px solid rgba(255,255,255,0.08);
}

.custom-table td{
    padding:16px;

    border-bottom:1px solid rgba(255,255,255,0.06);
}

.custom-table tr:hover{
    background:rgba(255,255,255,0.05);
    transition:0.2s;
}

.service-name{
    font-weight:600;
}

.price{
    color:#22c55e;
    font-weight:700;
}

.badge-delete{
    background:#ef4444;

    color:white;

    padding:6px 14px;

    border-radius:30px;

    font-size:13px;

    font-weight:600;
}

.empty-box{
    text-align:center;

    padding:50px 20px;

    border-radius:18px;

    background:rgba(255,255,255,0.05);

    margin-top:15px;
}

.dark-theme .custom-table{
    color:white;
}

.light-theme .custom-table{
    color:black;
}

.light-theme .deleted-card{
    background:rgba(255,255,255,0.65);
}

.light-theme .back-btn{
    color:black;
}

</style>
</head>

<body class="<?= $theme ?>">

<div class="back-wrapper">

    <a href="admin_dashboard.php" class="back-btn">
        <i class="bi bi-arrow-left"></i>
    </a>

</div>

<div class="main-container">

    <div class="deleted-card">

        <div class="content">

            <h1 class="page-title">
                 Recently Deleted Services
            </h1>

            <?php if(mysqli_num_rows($deletedServices) > 0){ ?>

            <div class="table-wrapper">

                <table class="custom-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Service Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Deleted At</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php while($service = mysqli_fetch_assoc($deletedServices)){ ?>

                        <tr>

                            <td>
                                <?= $service['id'] ?>
                            </td>

                            <td class="service-name">
                                <?= htmlspecialchars($service['service_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($service['category']) ?>
                            </td>

                            <td class="price">
                                RM <?= number_format($service['price'],2) ?>
                            </td>

                            <td>
                                <span class="badge-delete">
                                    Deleted
                                </span>
                            </td>

                            <td>
                                <?= $service['deleted_at'] ?>
                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

            <?php } else { ?>

            <div class="empty-box">

                <i class="bi bi-trash3 fs-1 mb-3"></i>

                <h4>No Deleted Services</h4>

                <p class="mt-2">
                    Recently deleted services will appear here.
                </p>

            </div>

            <?php } ?>

        </div>

    </div>

</div>

<script src="../includes/theme-toggle.js"></script>

<?php include "../includes/footer.html"; ?>

</body>
</html>