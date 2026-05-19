<?php
session_start();
include "../db.php";
include "admin_sidebar.php";

$search = "";
$likeSearch = "%";

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = trim($_GET['search']);
    $likeSearch = "%$search%";

    $stmt = $conn->prepare("
        SELECT * FROM services 
        WHERE title LIKE ? OR description LIKE ?
        ORDER BY event_date ASC
    ");
    $stmt->bind_param("ss", $likeSearch, $likeSearch);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM services ORDER BY event_date ASC");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Community Services</title>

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
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 18px;
    padding: 25px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.35);
}


.search-box{
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 16px;
    overflow: hidden;
}

.search-box input{
    background: transparent;
    border: none;
    color: white;
}

.search-box input:focus{
    box-shadow: none;
    background: transparent;
    color: white;
}

.search-box input::placeholder{
    color: #94a3b8;
}


.btn-glass{
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.15);
    color: white;
    border-radius: 14px;
    transition: 0.25s ease;
    box-shadow: 0 8px 20px rgba(0,0,0,0.25);
}

.btn-glass:hover{
    background: rgba(255,255,255,0.15);
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.35);
    color: white;
}

.btn-glass:active{
    transform: scale(0.97);
}

.btn-danger{
    background: rgba(239,68,68,0.15);
    border: 1px solid rgba(239,68,68,0.35);
    color: #f87171;
    backdrop-filter: blur(12px);
    border-radius: 12px;
    transition: 0.25s ease;
    box-shadow: 0 4px 15px rgba(239,68,68,0.15);

}
.btn-danger:hover{
    background:rgba(230, 93, 93, 0.15);
    color: red;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(239,68,68,0.15);

}
.btn-warning{
    background: rgba(59,130,246,0.15);
    border: 1px solid rgba(59,130,246,0.35);
    color: #60a5fa;
    backdrop-filter: blur(12px);
    border-radius: 12px;
    transition: all 0.25s ease;
    box-shadow: 0 4px 15px rgba(59,130,246,0.12);
}

.btn-warning:hover{
    background: rgba(59,130,246,0.28);
    border-color: rgba(96,165,250,0.55);
    color: white;
    transform: translateY(-2px) scale(1.03);
    box-shadow: 0 8px 20px rgba(59,130,246,0.28);
}

.btn-glass-primary{
    background: rgba(59,130,246,0.25);
    border: 1px solid rgba(59,130,246,0.35);
}

.btn-glass-primary:hover{
    background: rgba(59,130,246,0.35);
}

.table{
    color: white;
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


.fade-out{
    opacity: 0;
    transform: translateY(-10px);
    transition: 0.4s ease;
}
</style>
</head>

<body>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">

       
        <form method="GET" class="w-75">
            <div class="input-group search-box shadow-sm">

                <span class="input-group-text bg-transparent border-0 text-white">
                    <i class="bi bi-search"></i>
                </span>

                <input type="text"
                       class="form-control"
                       name="search"
                       id="searchInput"
                       placeholder="Search services..."
                       value="<?= htmlspecialchars($search) ?>">

                <button type="button"
                        class="btn btn-glass btn-sm"
                        onclick="clearSearch()">
                    <i class="bi bi-x-lg"></i>
                </button>

                <button class="btn btn-glass btn-glass-primary px-4">
                    <i class="bi bi-search"></i> Search
                </button>

            </div>
        </form>

       
        <a href="add_services.php"
           class="btn btn-glass px-4 ms-3">
            <i class="bi bi-plus-circle"></i> Add Service
        </a>

    </div>

    <div class="glass">

        <h4 class="mb-3">
            <i class="bi bi-kanban"></i> Program List
        </h4>

        <div class="table-responsive">
        <table class="table table-borderless align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Location</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php while($row = $result->fetch_assoc()){ ?>

                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td><?= htmlspecialchars($row['location']) ?></td>
                    <td><?= $row['date'] ?></td>

                    <td>
                        <a href="#"
                           onclick="changePage('edit_program.php?id=<?= $row['id'] ?>')"
                           class="btn btn-glass btn-warning btn-sm">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        <a href="#"
                           onclick="if(confirm('Delete this program?')) changePage('community_services.php?delete=<?= $row['id'] ?>')"
                           class="btn btn-glass btn-danger btn-sm">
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

function clearSearch(){
    document.getElementById("searchInput").value = "";
}
</script>

<?php include "../includes/footer.html"; ?>

</body>
</html>