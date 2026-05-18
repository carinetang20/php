<?php
session_start();

include "../admin/config.php";
include "../db.php";
include "../includes/sidebar.php";

$user_id = $_SESSION['user_id'];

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
    <title>Community Services</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        html{
            scroll-behavior: smooth;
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

        .hero-section{
            background: linear-gradient(135deg,#2563eb,#7c3aed);
            border-radius: 24px;
            padding: 45px;
            margin-bottom: 35px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.35);
        }

        .hero-section h1{
            font-weight: bold;
        }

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

        .service-card{
            background: #1e293b;
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 20px;
            padding: 25px;
            height: 100%;
            transition: 0.3s;
            position: relative;
            overflow: hidden;
        }

        .service-card:hover{
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.35);
        }

        .service-icon{
            width: 60px;
            height: 60px;
            background: rgba(59,130,246,0.15);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
        }

        .service-icon i{
            font-size: 1.5rem;
            color: #60a5fa;
        }

        .service-title{
            font-size: 1.2rem;
            font-weight: bold;
        }

        .service-description{
            color: #cbd5e1;
            font-size: 0.95rem;
            min-height: 70px;
        }

        .event-date{
            color: #94a3b8;
            font-size: 0.9rem;
        }

        .join-btn{
            border-radius: 12px;
            font-weight: 600;
            padding: 10px;
        }

        .section-title{
            font-weight: bold;
            margin-bottom: 20px;
        }

        .empty-box{
            background: #1e293b;
            border-radius: 20px;
            padding: 50px;
            text-align: center;
            color: #94a3b8;
        }

    </style>

</head>

<body class="d-flex flex-column min-vh-100">

<div class="container py-5 flex-grow-1">


    <div class="hero-section text-center">

        <h1>
            <i class="bi bi-people-fill me-2"></i>
            Community Services
        </h1>

        <p class="mt-3 mb-0">
            Discover and join community activities, volunteer programs,
            and local services around you.
        </p>

    </div>

    
    <form method="GET" class="mb-5">

        <div class="input-group search-box shadow">

            <span class="input-group-text bg-transparent border-0 text-white">
                <i class="bi bi-search"></i>
            </span>

            <input 
                type="text"
                class="form-control"
                name="search"
                placeholder="Search for services..."
                value="<?= $search ?>"
            >

            <button class="btn btn-primary px-4">
                Search
            </button>

        </div>

    </form>

    
    <h4 class="section-title">Available Services</h4>

   
    <div class="row g-4">

        <?php if($result->num_rows > 0): ?>

            <?php foreach($result as $row): ?>

            <div class="col-md-6 col-lg-4">

                <div class="service-card">

                    <div class="service-icon">
                        <i class="bi bi-calendar-event"></i>
                    </div>

                    <div class="service-title mb-2">
                        <?= $row['title'] ?>
                    </div>

                    <div class="service-description mb-3">
                        <?= $row['description'] ?>
                    </div>

                    <div class="event-date mb-4">
                        <i class="bi bi-clock me-1"></i>
                        <?= $row['event_date'] ?>
                    </div>

                    <a href="join.php?id=<?= $row['id'] ?>"
                       class="btn btn-success w-100 join-btn">
                        <i class="bi bi-check-circle me-1"></i>
                        Join Service
                    </a>

                </div>

            </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12">

                <div class="empty-box">
                    <i class="bi bi-inbox fs-1"></i>

                    <h4 class="mt-3">No Services Found</h4>

                    <p>
                        Try searching with another keyword.
                    </p>
                </div>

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