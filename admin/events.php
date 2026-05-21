<?php
session_start();
include "../db.php";
include "admin_sidebar.php";

$query = "SELECT * FROM events ORDER BY event_date ASC";
$result = mysqli_query($conn, $query);

$total = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Events</title>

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

.header{
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,0.10);
    padding: 28px;
    border-radius: 20px;
    margin-bottom: 25px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.35);
}


.stat-card{
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,0.10);
    padding: 20px;
    border-radius: 18px;
    text-align: center;
    transition: 0.3s;
}

.stat-card:hover{
    transform: translateY(-5px);
    background: rgba(255,255,255,0.09);
}


.event-card{
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 18px;
    padding: 20px;
    transition: 0.3s;
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
}

.event-card:hover{
    transform: translateY(-6px);
    background: rgba(255,255,255,0.09);
}


i.bi{
    color: rgba(255,255,255,0.95);
    text-shadow: 0 0 10px rgba(255,255,255,0.15);
}


.badge-upcoming,
.badge-ongoing,
.badge-completed{
    padding: 6px 10px;
    border-radius: 12px;
    font-size: 12px;
    border: 1px solid rgba(255,255,255,0.15);
}

.badge-upcoming{
    background: rgba(245,158,11,0.15);
    color: #fbbf24;
}

.badge-ongoing{
    background: rgba(34,197,94,0.15);
    color: #4ade80;
}

.badge-completed{
    background: rgba(100,116,139,0.2);
    color: #cbd5e1;
}


.search-box, .form-select{
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.10);
    color: white;
    backdrop-filter: blur(14px);
}

.search-box:focus{
    box-shadow: none;
    border-color: rgba(6,182,212,0.6);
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


.fade-out{
    opacity: 0;
    transform: translateY(-10px);
    transition: 0.4s ease;
}
</style>
</head>

<body>

<div class="container py-4">

   
    <div class="header d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h2><i class="bi bi-calendar-event-fill"></i> Upcoming Events</h2>
            <p class="mb-0 text-white-50">Manage and monitor all community events</p>
        </div>
        <a href="add_events.php" class="btn btn-glass">
                        <i class="bi bi-calendar-plus"></i> Add Event
                    </a> 
    </div>

    
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <h6>Total Events</h6>
                <h2><?= $total ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <h6>Upcoming</h6>
                <h2 style="color:#fbbf24;">--</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <h6>Completed</h6>
                <h2 style="color:#4ade80;">--</h2>
            </div>
        </div>

    </div>

   
    <div class="mb-4 d-flex gap-2 flex-wrap">

        <input type="text" class="form-control search-box w-50"
               placeholder="Search events...">

        <select class="form-select w-auto">
            <option>All Status</option>
            <option>Upcoming</option>
            <option>Ongoing</option>
            <option>Completed</option>
        </select>

    </div>

  
    <div class="row g-4">

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <div class="col-md-4">

            <div class="event-card">

                <h5><?= htmlspecialchars($row['title']) ?></h5>

                <p class="text-white-50">
                    <i class="bi bi-geo-alt"></i>
                    <?= htmlspecialchars($row['location']) ?>
                </p>

                <p class="text-white-50">
                    <i class="bi bi-calendar"></i>
                    <?= $row['event_date'] ?>
                </p>

                <?php if($row['status'] == "upcoming"){ ?>
                    <span class="badge-upcoming">Upcoming</span>
                <?php } elseif($row['status'] == "ongoing"){ ?>
                    <span class="badge-ongoing">Ongoing</span>
                <?php } else { ?>
                    <span class="badge-completed">Completed</span>
                <?php } ?>

                <div class="mt-3 d-flex gap-2">

                    <a href="#" class="btn btn-sm btn-glass">
                        <i class="bi bi-eye"></i>
                    </a>

                    <a href="#" class="btn btn-sm btn-glass">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <a href="#" class="btn btn-sm btn-glass">
                        <i class="bi bi-trash"></i>
                    </a>

                </div>

            </div>

        </div>

        <?php } ?>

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

<?php include "../includes/footer.html"; ?>