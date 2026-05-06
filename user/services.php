<?php
session_start();
include "../config.php"; 
include "../db.php";
include "../includes/navbar.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$search = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $stmt = $conn->prepare("SELECT * FROM services WHERE title LIKE ?");
    $likeSearch = "%$search%";
    $stmt->bind_param("s",$likeSearch);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM services");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Community Services</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #0f172a; /* modern dark blue */
        }

        .page-title {
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .search-box {
            border-radius: 12px;
            overflow: hidden;
        }

        .card {
            border-radius: 16px;
            border: none;
            transition: all 0.25s ease;
            background: #1e293b;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
        }

        .card h5 {
            font-weight: 600;
        }

        .btn-success {
            border-radius: 10px;
            font-weight: 500;
        }

        .container {
            max-width: 1100px;
        }
    </style>
</head>

<body class="text-white d-flex flex-column min-vh-100">

<div class="container mt-5">

    <!-- TITLE -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">
            <i class="bi bi-grid me-2"></i> Community Services
        </h2>
    </div>

    <!-- SEARCH -->
    <form method="GET" class="mb-4">
        <div class="input-group search-box shadow-sm">
            <span class="input-group-text bg-dark text-white border-0">
                <i class="bi bi-search"></i>
            </span>

            <input 
                type="text" 
                class="form-control bg-dark text-white border-0" 
                name="search" 
                placeholder="Search services..."
                value="<?= $search ?>"
            >

            <button class="btn btn-primary px-4">
                Search
            </button>
        </div>
    </form>

    <!-- CARDS -->
    <div class="row g-4">
        <?php foreach($result as $row): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card p-4 shadow-sm h-100">

                <h5 class="mb-2"><?= $row['title'] ?></h5>

                <p class="text-secondary small">
                    <?= $row['description'] ?>
                </p>

                <p class="mb-3">
                    <i class="bi bi-calendar-event me-1"></i>
                    <b><?= $row['event_date'] ?></b>
                </p>

                <div class="mt-auto">
                    <a href="join.php?id=<?= $row['id'] ?>" 
                       class="btn btn-success w-100">
                        Join Service
                    </a>
                </div>

            </div>
        </div>
        <?php endforeach; ?>
    </div>

</div>

</body>
</html>
<?php include "../includes/footer.html"; ?>