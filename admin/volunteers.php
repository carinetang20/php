<?php
session_start();
include "../db.php";
include "admin_sidebar.php";
if (isset($_GET['approve'])){
    $id = $_GET['approve'];
    $conn->query("UPDATE requests SET status='approved' WHERE id=$id");
}
if (isset($_GET['reject'])){
    $id = $_GET['reject'];
    $conn->query("UPDATE requests SET status='rejected' WHERE id=$id");
}

$result= $conn->query("
    SELECT requests.id, users.name, services.title, requests.status
    FROM requests
    JOIN users ON requests.user_id = users.id
    JOIN services ON requests.service_id = services.id");
while ($row = $result->fetch_assoc()){
    echo $row['name']." - ".$row['title']." - ".$row['status'];
    echo " <a href='?approve=".$row['id']."'>Approve</a>";

}
?>
<!DOCTYPE html>
<html>
    <head>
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
.page-header{
    background:linear-gradient(135deg,#06b6d4,#3b82f6);
    padding:30px;
    border-radius:20px;
    margin-bottom:25px;
}


.card-box{
    background:#1e293b;
    border-radius:18px;
    padding:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
}


.table{
    color:white;
    margin:0;
}

.table thead{
    background:#334155;
}

.table tbody tr{
    transition:0.2s;
}

.table tbody tr:hover{
    background:rgba(255,255,255,0.05);
}


.badge-active{
    background:#22c55e;
}

.badge-pending{
    background:#f59e0b;
}


.btn-cyan{
    background:#06b6d4;
    color:white;
}

.btn-cyan:hover{
    background:#0891b2;
}

    </style>

    </head>
    <body>
        <div class="container py-4">

  
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h2><i class="bi bi-people-fill"></i> Volunteers</h2>
            <p class="mb-0">Manage all registered volunteers</p>
        </div>

        <a href="add_volunteer.php" class="btn btn-light">
            <i class="bi bi-plus-circle"></i>
            Add Volunteer
        </a>
    </div>

    
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card-box text-center">
                <h6>Total Volunteers</h6>
                <h2><?= $total ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-box text-center">
                <h6>Active</h6>
                <h2 class="text-success">--</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-box text-center">
                <h6>Pending</h6>
                <h2 class="text-warning">--</h2>
            </div>
        </div>

    </div>

    
    <div class="card-box">

      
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

                <?php while($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td><?= $row['phone'] ?></td>

                        <td>
                            <span class="badge badge-active">Active</span>
                        </td>

                        <td>
                            <a href="#" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye"></i>
                            </a>

                            <a href="#" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <a href="#" class="btn btn-sm btn-danger">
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

            setTimeout(() => {
                window.location.href = url;
            }, 500);
        }
        </script>
       
    </body>
</html>
<?php
include "../includes/footer.html";
?>
