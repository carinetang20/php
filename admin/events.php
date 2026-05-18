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
        .header{
    background:linear-gradient(135deg,#6366f1,#06b6d4);
    padding:30px;
    border-radius:20px;
    margin-bottom:25px;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
}


.stat-card{
    background:#1e293b;
    padding:20px;
    border-radius:16px;
    text-align:center;
    transition:0.3s;
}

.stat-card:hover{
    transform:translateY(-5px);
}


.event-card{
    background:#1e293b;
    border-radius:18px;
    padding:20px;
    transition:0.3s;
    border:1px solid rgba(255,255,255,0.05);
}

.event-card:hover{
    transform:translateY(-6px);
    box-shadow:0 10px 25px rgba(0,0,0,0.4);
}


.badge-upcoming{
    background:#f59e0b;
}

.badge-ongoing{
    background:#22c55e;
}

.badge-completed{
    background:#64748b;
}


.btn-cyan{
    background:#06b6d4;
    color:white;
}

.btn-cyan:hover{
    background:#0891b2;
}


.search-box{
    background:#1e293b;
    border:none;
    color:white;
}

.search-box:focus{
    box-shadow:none;
    border:1px solid #06b6d4;
}

        </style>
    </head>
    <body>
        <div class="container py-4">

    <div class="header d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h2><i class="bi bi-calendar-event-fill"></i> Upcoming Events</h2>
            <p class="mb-0">Manage and monitor all community events</p>
        </div>

        <a href="add_event.php" class="btn btn-light">
            <i class="bi bi-plus-circle"></i>
            Add Event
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
                <h2 class="text-warning">--</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <h6>Completed</h6>
                <h2 class="text-success">--</h2>
            </div>
        </div>

    </div>

    <div class="mb-4 d-flex gap-2 flex-wrap">

        <input type="text" class="form-control search-box w-50"
               placeholder="Search events...">

        <select class="form-select w-auto search-box">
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

                <h5><?= $row['title'] ?></h5>

                <p class="text-secondary">
                    <i class="bi bi-geo-alt"></i>
                    <?= $row['location'] ?>
                </p>

                <p>
                    <i class="bi bi-calendar"></i>
                    <?= $row['event_date'] ?>
                </p>

                <?php
                $status = $row['status'];

                if($status == "upcoming"){
                    echo "<span class='badge badge-upcoming'>Upcoming</span>";
                } elseif($status == "ongoing"){
                    echo "<span class='badge badge-ongoing'>Ongoing</span>";
                } else {
                    echo "<span class='badge badge-completed'>Completed</span>";
                }
                ?>

                <div class="mt-3 d-flex gap-2">

                    <a href="#" class="btn btn-sm btn-primary">
                        <i class="bi bi-eye"></i>
                    </a>

                    <a href="#" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <a href="#" class="btn btn-sm btn-danger">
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
