<?php
session_start();

include "../db.php";
include "user_sidebar.php";
include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT
        services.title,
        services.location,
        services.event_date,
        services.start_time,
        services.end_time,
        services.category,
        services.image,
        requests.status
    FROM requests
    JOIN services ON services.id = requests.service_id
    WHERE requests.user_id = ?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Requests</title>

<style>

.bg-glow{
    position:fixed;
    inset:-120px;
    z-index:-1;
    pointer-events:none;

    background:
        radial-gradient(circle at 20% 20%, rgba(34,197,94,.25), transparent 40%),
        radial-gradient(circle at 80% 30%, rgba(20,184,166,.20), transparent 45%),
        radial-gradient(circle at 50% 80%, rgba(59,130,246,.15), transparent 50%);

    filter:blur(120px);
     
}

.container{
    position:relative;
    z-index:2;
}

.hero-section{
    border-radius:30px;
    padding:55px;
    margin-bottom:40px;

    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);

    position:relative;
    overflow:hidden;
}

.dark-theme .hero-section{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
}

.light-theme .hero-section{
    background:rgba(255,255,255,0.85);
    border:1px solid rgba(15,23,42,0.08);
}

.hero-section h1{
    font-size:2.5rem;
    font-weight:700;
    font-family:'Pacifico', cursive;
    background:linear-gradient(90deg,#22c55e,#14b8a6,#3b82f6);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.light-theme .hero-section p{
    color:#222;
}

.dark-theme .hero-section p{
    color:#ddd;
}

.request-card{
    padding:28px;
    border-radius:28px;

    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    transition:.35s ease;
    height:100%;
    position:relative;
    overflow:hidden;
}

.dark-theme .request-card{
    background:rgba(255,255,255,.045);
    border:1px solid rgba(255,255,255,.08);
}

.light-theme .request-card{
    background:rgba(255,255,255,.9);
    border:1px solid rgba(15,23,42,.08);
}

.request-card:hover{
    transform:translateY(-10px) scale(1.02);

    border:1px solid rgba(34,197,94,.6);

    box-shadow:
        0 0 0 1px rgba(34,197,94,.15),
        0 20px 40px rgba(34,197,94,.18),
        0 0 35px rgba(34,197,94,.25);
}

.request-card::before{
    content:"";
    position:absolute;
    inset:-2px;

    background:radial-gradient(
        circle at top left,
        rgba(34,197,94,.18),
        transparent 60%
    );

    opacity:0;
    transition:.35s ease;
}

.request-card:hover::before{
    opacity:1;
}

.request-card > *{
    position:relative;
    z-index:1;
}

.request-icon{
    width:60px;
    height:60px;
    border-radius:18px;

    display:flex;
    align-items:center;
    justify-content:center;

    margin-bottom:18px;
}

.dark-theme .request-icon{
    background:rgba(34,197,94,.12);
    border:1px solid rgba(34,197,94,.25);
}

.light-theme .request-icon{
    background:rgba(34,197,94,.10);
    border:1px solid rgba(34,197,94,.20);
}

.request-card i{
    color:#22c55e;
}

.category-badge{
    display:inline-block;
    padding:6px 12px;
    border-radius:999px;
    margin-bottom:15px;

    background:rgba(34,197,94,.15);
    color:#22c55e;
    border:1px solid rgba(34,197,94,.25);

    font-size:.8rem;
    font-weight:600;
}

.status-badge{
    display:inline-flex;
    align-items:center;
    gap:6px;

    padding:8px 14px;
    border-radius:999px;

    font-size:.85rem;
    font-weight:600;
}

.badge-pending{
    background:rgba(245,158,11,.15);
    color:#f59e0b;
    border:1px solid rgba(245,158,11,.25);
}

.badge-approved{
    background:rgba(34,197,94,.15);
    color:#22c55e;
    border:1px solid rgba(34,197,94,.25);
}

.badge-rejected{
    background:rgba(239,68,68,.15);
    color:#ef4444;
    border:1px solid rgba(239,68,68,.25);
}

.request-card .mb-2,
.request-card .mb-4{
    font-size:.95rem;
}

.light-theme .request-card .mb-2,
.light-theme .request-card .mb-4{
    color:#333;
}

.dark-theme .request-card .mb-2,
.dark-theme .request-card .mb-4{
    color:#d1d5db;
}

.empty-box{
    background:rgba(255,255,255,.06);
    backdrop-filter:blur(18px);

    border:1px solid rgba(255,255,255,.08);
    border-radius:24px;

    text-align:center;
    padding:80px 20px;
}

.empty-box i{
    font-size:5rem;
    color:#22c55e;
}

.empty-box h3{
    margin-top:20px;
    font-weight:700;
}

.request-card{
    animation:fadeUp .5s ease;
}

@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(20px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

@media(max-width:768px){

    .hero-section{
        padding:30px;
    }

    .hero-section h1{
        font-size:2rem;
    }

    .request-card{
        padding:20px;
    }
}
</style>
</head>

<body class="d-flex flex-column min-vh-100">
<div class="main-content">
<div class="bg-glow"></div>

<div class="container py-5 flex-grow-1">

    <div class="hero-section text-center">
        <h1>
            <i class="bi bi-list-check me-2"></i>
            My Requests
        </h1>

        <p class="mb-0 mt-2">
            Track your community service applications in real time.
        </p>
    </div>

    <?php if($result->num_rows > 0): ?>

    <div class="row g-4">

        <?php while($row = $result->fetch_assoc()): ?>

        <?php
        switch($row['status']){

            case "approved":
                $badge = "badge-approved";
                $icon = "bi-check-circle";
                $text = "Approved";
                break;

            case "rejected":
                $badge = "badge-rejected";
                $icon = "bi-x-circle";
                $text = "Rejected";
                break;

            default:
                $badge = "badge-pending";
                $icon = "bi-hourglass-split";
                $text = "Pending";
        }
        ?>

        <div class="col-md-6 col-lg-4">

            <div class="request-card">
              <?php 
$img = trim($row['image'] ?? '');

$imgPath = (!empty($img))
    ? "../uploads/" . basename($img)
    : "";
?>

<?php if(!empty($imgPath)): ?>
    <img src="<?= htmlspecialchars($imgPath) ?>"
         style="width:100%;height:220px;object-fit:cover;border-radius:20px;margin-bottom:15px;">
<?php endif; ?>



                <div class="request-icon">
                    <i class="bi bi-clipboard-check fs-4"></i>
                </div>

                <h5 class="fw-bold mb-3">
                    <?= htmlspecialchars($row['title']) ?>
                </h5>

                <div class="category-badge">
                    <i class="bi bi-tag me-1"></i>
                    <?= htmlspecialchars($row['category']) ?>
                </div>

                <div class="mb-2">
                    <i class="bi bi-geo-alt me-2"></i>
                    <?= htmlspecialchars($row['location']) ?>
                </div>

                <div class="mb-2">
                    <i class="bi bi-calendar-event me-2"></i>
                    <?= date("d M Y", strtotime($row['event_date'])) ?>
                </div>

                <div class="mb-4">
                    <i class="bi bi-clock me-2"></i>
                    <?= date("g:i A", strtotime($row['start_time'])) ?>
                    -
                    <?= date("g:i A", strtotime($row['end_time'])) ?>
                </div>

                <span class="status-badge <?= $badge ?>">
                    <i class="bi <?= $icon ?>"></i>
                    <?= $text ?>
                </span>

            </div>

        </div>

        <?php endwhile; ?>

    </div>

    <?php else: ?>

    <div class="empty-box">
        <i class="bi bi-inbox"></i>
        <h3>No Requests Yet</h3>
        <p>Start by joining a community service program.</p>
    </div>

    <?php endif; ?>

</div>
    <?php include "../includes/footer.html"; ?>

    </div>


</body>
</html>