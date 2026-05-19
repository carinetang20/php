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
    background: radial-gradient(circle at top left, #0f172a, #020617);
    color: white;
    font-family: 'Segoe UI', sans-serif;
    opacity:0;
    transform: translateY(15px);
    animation: pageIn 0.7s ease forwards;
}
@keyframes pageIn{
    to{
        opacity:1;
        transform: translateY(0);
    }
}


.glass{
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 20px;
    padding: 22px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.35);
}


.page-header{
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 20px;
    padding: 28px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.35);
}


.stat-card{
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 18px;
    padding: 18px;
    text-align: center;
    transition: 0.3s;
}

.stat-card:hover{
    transform: translateY(-4px);
    background: rgba(255,255,255,0.09);
}


i.bi{
    color: rgba(255,255,255,0.95);
    text-shadow: 0 0 10px rgba(255,255,255,0.15);
}


.table{
    color: white;
    margin: 0;
}

.table thead{
    background: rgba(255,255,255,0.08);
}

.table tbody tr{
    transition: 0.2s;
}

.table tbody tr:hover{
    background: rgba(255,255,255,0.05);
    transform: scale(1.01);
}


.badge-active{
    background: rgba(34,197,94,0.2);
    color: #4ade80;
    border: 1px solid rgba(34,197,94,0.4);
    padding: 6px 10px;
    border-radius: 12px;
}

.badge-pending{
    background: rgba(245,158,11,0.2);
    color: #fbbf24;
    border: 1px solid rgba(245,158,11,0.4);
    padding: 6px 10px;
    border-radius: 12px;
}


.btn-glass{
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.15);
    color: white;
    border-radius: 12px;
    transition: 0.25s ease;
}

.btn-glass:hover{
    background: rgba(255,255,255,0.15);
    transform: translateY(-2px);
    color: white;
}


.form-control, .form-select{
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.12);
    color: white;
}

.form-control:focus{
    background: rgba(255,255,255,0.08);
    border-color: rgba(59,130,246,0.5);
    box-shadow: none;
    color: white;
}


.fade-out{
    opacity: 0;
    transform: translateY(-10px);
    transition: 0.4s ease;
}
</style>
</head>

<body>

<div class="container py-4">

    
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h2><i class="bi bi-people-fill"></i> Volunteers</h2>
            <p class="mb-0 text-white-50">Manage all registered volunteers</p>
        </div>

        <a href="add_volunteer.php" class="btn btn-glass">
            <i class="bi bi-plus-circle"></i> Add Volunteer
        </a>
    </div>

  
    <div class="row g-3 my-4">

        <div class="col-md-4">
            <div class="stat-card">
                <h6>Total Volunteers</h6>
                <h2><?= $total ?? 0 ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <h6>Active</h6>
                <h2 style="color:#4ade80;">--</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <h6>Pending</h6>
                <h2 style="color:#fbbf24;">--</h2>
            </div>
        </div>

    </div>

 
    <div class="glass"> 
        <div class="d-flex justify-content-between mb-3 flex-wrap gap-2">

            <input type="text" id="search" class="form-control w-50"
                   placeholder="Search volunteers...">

            <select class="form-select w-auto">
                <option>All Status</option>
                <option>Active</option>
                <option>Pending</option>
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
                            <span class="badge-active">
                                <?= ucfirst($row['status']) ?>
                            </span>
                        </td>

                        <td>
                            <a href="#" class="btn btn-sm btn-glass">
                                <i class="bi bi-eye"></i>
                            </a>

                            <a href="#" class="btn btn-sm btn-glass">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <a href="#" class="btn btn-sm btn-glass">
                                <i class="bi bi-trash"></i>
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
    setTimeout(() => window.location.href = url, 400);
}
</script>

</body>
</html>