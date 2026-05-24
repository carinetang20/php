<?php
session_start();
include "../db.php";
include "admin_sidebar.php";

if (isset($_GET['approve'])) {
    $id = (int) $_GET['approve'];
    $conn->query("UPDATE requests SET status='approved' WHERE id=$id");
}

if (isset($_GET['reject'])) {
    $id = (int) $_GET['reject'];
    $conn->query("UPDATE requests SET status='rejected' WHERE id=$id");
}


$result = $conn->query("
    SELECT requests.id, users.name, users.email, users.phone, requests.status
    FROM requests
    JOIN users ON requests.user_id = users.id
");

$total = $result->num_rows;

$approved = 0;
$pending = 0;

$temp = $conn->query("SELECT status FROM requests");

while($s = $temp->fetch_assoc()){

    if($s['status'] == 'approved'){
        $approved++;
    }

    if($s['status'] == 'pending'){
        $pending++;
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Volunteers</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>


body{

    background:
        radial-gradient(circle at top left, rgba(34,197,94,0.18), transparent 35%),
        radial-gradient(circle at bottom right, rgba(20,184,166,0.16), transparent 35%),
        #020617;

    color:white;

    font-family:'Segoe UI',sans-serif;

    min-height:100vh;

    opacity:0;
    transform:translateY(15px);

    animation:pageIn .7s ease forwards;
}

@keyframes pageIn{
    to{
        opacity:1;
        transform:translateY(0);
    }
}


.main-content{
    padding:30px;
}


.page-header{

    background:rgba(255,255,255,0.05);

    backdrop-filter:blur(20px);

    border:1px solid rgba(34,197,94,0.15);

    border-radius:26px;

    padding:30px;

    box-shadow:0 20px 50px rgba(0,0,0,0.35);

    position:relative;
    overflow:hidden;

    margin-bottom:25px;
}

.page-header::before{

    content:"";

    position:absolute;

    width:240px;
    height:240px;

    background:rgba(34,197,94,0.12);

    top:-100px;
    right:-100px;

    border-radius:50%;

    filter:blur(80px);
}

.page-header h2{
    font-weight:800;
    margin-bottom:8px;
}

.page-header p{
    color:#cbd5e1;
}


.stat-card{

    background:rgba(255,255,255,0.05);

    backdrop-filter:blur(18px);

    border:1px solid rgba(34,197,94,0.12);

    border-radius:22px;

    padding:24px;

    text-align:center;

    transition:0.3s ease;

    box-shadow:0 12px 35px rgba(0,0,0,0.35);
}

.stat-card:hover{
    transform:translateY(-5px);
    border-color:rgba(34,197,94,0.30);
}

.stat-card h6{
    color:#cbd5e1;
    margin-bottom:10px;
}

.stat-card h2{
    font-size:34px;
    font-weight:800;
}


.glass{

    background:rgba(255,255,255,0.05);

    backdrop-filter:blur(20px);

    border:1px solid rgba(34,197,94,0.12);

    border-radius:28px;

    padding:24px;

    box-shadow:0 20px 60px rgba(0,0,0,0.35);
}

.form-control,
.form-select{

    background:rgba(255,255,255,0.05) !important;

    border:1px solid rgba(34,197,94,0.15) !important;

    color:white !important;

    border-radius:16px;

    padding:12px 16px;
}

.form-control::placeholder{
    color:#94a3b8;
}

.form-control:focus,
.form-select:focus{

    box-shadow:none;

    border-color:rgba(34,197,94,0.4) !important;
}


.table{
    color:white;
    margin:0;
}

.table thead{

    background:rgba(34,197,94,0.10);
}

.table thead th{

    border:none !important;

    padding:18px;

    color:#86efac;
}

.table tbody tr{

    transition:0.25s ease;
}

.table tbody tr:hover{

    background:rgba(255,255,255,0.04);

    transform:scale(1.01);
}

.table td{

    border-color:rgba(255,255,255,0.05);

    padding:18px;
}

.badge-approved{

    background:rgba(34,197,94,0.15);

    color:#86efac;

    border:1px solid rgba(34,197,94,0.30);

    padding:8px 14px;

    border-radius:50px;

    font-size:13px;
}

.badge-pending{

    background:rgba(245,158,11,0.15);

    color:#fbbf24;

    border:1px solid rgba(245,158,11,0.30);

    padding:8px 14px;

    border-radius:50px;

    font-size:13px;
}

.badge-rejected{

    background:rgba(239,68,68,0.15);

    color:#fca5a5;

    border:1px solid rgba(239,68,68,0.30);

    padding:8px 14px;

    border-radius:50px;

    font-size:13px;
}


.btn-glass{

    background:rgba(255,255,255,0.06);

    border:1px solid rgba(34,197,94,0.15);

    color:white;

    border-radius:14px;

    transition:0.25s ease;

    padding:8px 12px;
}

.btn-glass:hover{

    background:rgba(34,197,94,0.12);

    transform:translateY(-2px);

    color:white;
}


.bi{
    color:#4ade80;
}


.fade-out{
    opacity:0;
    transform:translateY(-10px);
    transition:0.4s ease;
}

</style>
</head>

<body>

<div class="main-content">

 
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap">

        <div>

            <h2>
                <i class="bi bi-people-fill me-2"></i>
                Volunteers
            </h2>

            <p class="mb-0">
                Manage all volunteer requests and approvals.
            </p>

        </div>

    </div>

   
    <div class="row g-4 mb-4">

        <div class="col-md-4">

            <div class="stat-card">

                <h6>
                    <i class="bi bi-person-lines-fill me-2"></i>
                    Total Volunteers
                </h6>

                <h2 style="color:#4ade80;">
                    <?= $total ?>
                </h2>

            </div>

        </div>

        <div class="col-md-4">

            <div class="stat-card">

                <h6>
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Approved
                </h6>

                <h2 style="color:#86efac;">
                    <?= $approved ?>
                </h2>

            </div>

        </div>

        <div class="col-md-4">

            <div class="stat-card">

                <h6>
                    <i class="bi bi-clock-fill me-2"></i>
                    Pending
                </h6>

                <h2 style="color:#fbbf24;">
                    <?= $pending ?>
                </h2>

            </div>

        </div>

    </div>

    <div class="glass">

       
        <div class="d-flex justify-content-between mb-4 flex-wrap gap-3">

            <input type="text"
                   id="search"
                   class="form-control w-50"
                   placeholder="Search volunteers...">

            <select class="form-select w-auto">

                <option>All Status</option>
                <option>Approved</option>
                <option>Pending</option>
                <option>Rejected</option>

            </select>

        </div>

       
        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                <?php while($row = $result->fetch_assoc()) { ?>

                    <tr>

                        <td><?= htmlspecialchars($row['name']) ?></td>

                        <td><?= htmlspecialchars($row['email']) ?></td>

                        <td><?= htmlspecialchars($row['phone']) ?></td>

                        <td>

                            <?php if($row['status'] == 'approved'){ ?>

                                <span class="badge-approved">
                                    Approved
                                </span>

                            <?php } elseif($row['status'] == 'pending'){ ?>

                                <span class="badge-pending">
                                    Pending
                                </span>

                            <?php } else { ?>

                                <span class="badge-rejected">
                                    Rejected
                                </span>

                            <?php } ?>

                        </td>

                        <td class="d-flex gap-2">

                            <a href="?approve=<?= $row['id'] ?>"
                               class="btn btn-sm btn-glass">

                                <i class="bi bi-check-lg"></i>

                            </a>

                            <a href="?reject=<?= $row['id'] ?>"
                               class="btn btn-sm btn-glass">

                                <i class="bi bi-x-lg"></i>

                            </a>

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>

function changePage(url){

    document.body.classList.add("fade-out");

    setTimeout(() => {
        window.location.href = url;
    }, 400);
}

</script>

</body>
</html>