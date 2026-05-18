<?php
session_start();
include "../db.php";
include "admin_sidebar.php";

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
?>
<!DOCTYPE html>
<html>
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Service</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
    .search-box{

            border-radius: 16px;
            overflow: hidden;
            background: #1e293b;
        }

        .search-box input{
            background: transparent;
            border: none;
            color: white;
        }

        .search-box input:focus{
            background: transparent;
            color: white;
            box-shadow: none;
        }

        .search-box input::placeholder{
            color: #94a3b8;
        } 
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
        .container-box{
            background:#1e293b;
            padding:30px;
            border-radius:15px;
            margin-top:30px;
        }

        .table{
            color:white;
        }

        .table th{
            background:#334155;
        }

        .form-control{
            background:#1e293b;
            color:white;
            border:1px solid #475569;
        }

        .form-control:focus{
            background:#1e293b;
            color:white;
            box-shadow:none;
            border:1px solid #38bdf8;
        }

    </style>

</head>

<body> 

   <div class="d-flex justify-content-between align-items-center mt-3 px-3">
    
    <form method="GET" class="w-100 me-3">
        <div class="input-group search-box shadow">

            <span class="input-group-text bg-transparent border-0 text-white">
                <i class="bi bi-search"></i>
            </span>

            <input 
                type="text"
                class="form-control"
                id="searchInput"
                name="search"
                placeholder="Search for services..."
                value="<?= $search ?>"
            >
            <button
                type="button"
                class="btn btn-outline-secondary"
                onclick="clearSearch()">
                <i class="bi bi-x-lg"></i>
            </button>

            <button class="btn btn-primary px-4">
                Search
            </button>

        </div>
    </form>

   
    <a href="add_services.php" 
       class="btn btn-outline-light flex-shrink-0">
        <i class="bi bi-plus-circle"></i>
        Add Service
    </a>

</div> 
    <div class="container-box mt-4">

        <h3>
            <i class="bi bi-kanban-fill"></i>
            Program List
        </h3>

        <table class="table table-bordered table-hover mt-3">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Location</th>
                    <th>Date</th>
                    <th width="150">Action</th>
                </tr>

            </thead>

            <tbody>

            <?php while($row = $result->fetch_assoc()){ ?>

                <tr>

                    <td><?= $row['id'] ?></td>
                    <td><?= $row['title'] ?></td>
                    <td><?= $row['description'] ?></td>
                    <td><?= $row['location'] ?></td>
                    <td><?= $row['date'] ?></td>
                    <td>

                        <a href= "#"
                        onClick="changePage('edit_program.php?id=<?= $row['id'] ?>')"
                        class="btn btn-warning btn-sm">

                           <i class="bi bi-pencil-square"></i>
                        </a>

                        <a href="#"
                        onClick="if(confirm('Delete this program?')){changePage('community_services.php?delete<?= $row['id'] ?>');}"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete this program?')">

                           <i class="bi bi-trash-fill"></i>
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
<script>
function clearSearch(){
    document.getElementById("searchInput").value = "";
}
</script>
<?php include "../includes/footer.html"?>
</body>
</html>


