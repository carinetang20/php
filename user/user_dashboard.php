<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);
if (!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

include "../db.php";
include "../includes/theme.php";
include "../includes/header.php";
include "user_sidebar.php";
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'] ?? 'User';

$theme = getTheme($conn, $user_id);



$stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalRequests = $stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id=? AND status='approved'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalApproved = $stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id=? AND status='pending'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalPending = $stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id=? AND status='rejected'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalRejected = $stmt->get_result()->fetch_assoc()['total'];

if ($totalRequests > 0){
    $approvedPercent = ($totalApproved / $totalRequests) * 100;
    $pendingPercent = ($totalPending / $totalRequests) * 100;
    $rejectedPercent = ($totalRejected / $totalRequests) * 100;
}else{
    $approvedPercent = $pendingPercent = $rejectedPercent = 0;
}



$stmt = $conn->prepare("
    SELECT 
        s.*,
        r.status
    FROM requests r
    INNER JOIN services s ON r.service_id = s.id
    WHERE r.user_id = ?
    AND r.status IN ('approved','pending')
    AND s.event_date >= CURDATE()
    ORDER BY s.event_date ASC
    LIMIT 6
");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$upcomingServices = $stmt->get_result();




?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard</title>


<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/><style>

.container{
    position:relative;
    z-index:2;
}

.dashboard-top{
    display:flex;
    justify-content:flex-end;
    margin-bottom:20px;
}

.dashboard-header{
    border-radius:30px;
    padding:55px;
    margin-bottom:40px;

    position:relative;
    overflow:hidden;

    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);

    transition:0.35s ease;
}

.dashboard-header::before{
    content:"";

    position:absolute;
    top:-80px;
    right:-80px;

    width:240px;
    height:240px;

    background:rgba(34,197,94,0.25);

    filter:blur(100px);
}

.dashboard-header h1{
    font-weight:800;
    font-size:2.4rem;

    position:relative;
    z-index:2;
}

.dashboard-header p{
    position:relative;
    z-index:2;
}
.btn-hero{
    border:1.5px solid rgba(34,197,94,0.25);
    padding:12px 20px;
    text-decoration:none;
    border-radius:12px;
    font-weight:600;
    font-size:14px;
    transition:0.3s ease;
    background-color:transparent;
    color: #22c55e;

    display:inline-flex;
    align-items:center;
    gap:8px;
}

.btn-hero:hover{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
    border-color:transparent;
    transform:translateY(-2px);
}
.hero-badge{
    display:inline-flex;
    align-items:center;

    padding:10px 18px;

    border-radius:50px;

    font-size:0.9rem;
    font-weight:600;

    transition:0.3s ease;
}

.hero-title{
    font-size:3rem;
    font-weight:900;
    font-family:'Pacifico', cursive; 
    line-height:1.2;
}

.hero-buttons{
    display:flex;
    gap:12px;
    flex-wrap:wrap;
}

.hero-text{
    line-height:1.8;
}

.image-glow-wrapper{
    position:relative;

    display:flex;
    justify-content:center;
    align-items:center;
}

.glow-circle{
    position:absolute;

    width:320px;
    height:320px;

    border-radius:50%;

    background:
    radial-gradient(
        circle,
        rgba(34,197,94,0.45) 0%,
        rgba(16,185,129,0.18) 40%,
        transparent 75%
    );

    filter:blur(45px);

    animation:pulseGlow 4s ease-in-out infinite;
}

.dashboard-img{
    position:relative;
    z-index:2;

    width:100%;
    max-width:370px;

    animation:floatImage 4s ease-in-out infinite;

    filter:
    drop-shadow(0 25px 45px rgba(34,197,94,0.35));
}

.search-wrapper{
    margin-bottom:25px;
}

.search-box{
    position:relative;
    width:100%;
    border-radius:20px;
}

.search-box input{
    width:100%;

    padding:14px 50px 14px 18px;

    border:none;
    outline:none;

    border-radius:18px;

    background:rgba(255,255,255,0.06);

    border:1px solid rgba(255,255,255,0.08);

    color:white;
}

.search-box input:focus{
    border-color:#22c55e;

    box-shadow:0 0 15px rgba(34,197,94,0.2);
}

.search-box i{
    position:absolute;

    right:18px;
    top:50%;

    transform:translateY(-50%);

    color:#4ade80;
}
.stat-card{
    border-radius:28px;

    padding:28px;

    opacity:0;
    transform:translateY(25px);

    cursor:pointer;

    transition:0.35s ease;

    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);
}

.stat-card.show{
    opacity:1;
    transform:translateY(0);
}

.stat-card:hover{
    transform:translateY(-8px);
}

.stat-card i{
    font-size:1.2rem;
}

.card-title{
    font-size:2rem;
    font-weight:800;

    margin-top:8px;
}
.circle{
    width:180px;
    height:180px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
    position:relative;

    background: radial-gradient(circle, rgba(255,255,255,0.06), transparent 70%);
}

.circle::after{
    content:"";
    position:absolute;
    inset:0;
    border-radius:50%;

    background: conic-gradient(
        #22c55e 0% var(--approved),
        #facc15 var(--approved) calc(var(--approved) + var(--pending)),
        #ef4444 calc(var(--approved) + var(--pending)) 100%
    );

    -webkit-mask: radial-gradient(circle, transparent 58%, black 59%);
            mask: radial-gradient(circle, transparent 58%, black 59%);

    filter: drop-shadow(0 0 8px rgba(34,197,94,0.15));
}

.circle-inner{
    width:120px;
    height:120px;
    border-radius:50%;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;

    position:relative;
    z-index:2;

    backdrop-filter: blur(12px);
}

.circle-inner::before{
    content:"";
    position:absolute;
    inset:0;
    border-radius:50%;
    background: rgba(255,255,255,0.04);
}
.light-theme .circle-chart{
    border:10px solid rgba(15,23,42,0.08);
}

.dark-theme .circle-chart{
    border:10px solid rgba(255,255,255,0.12);
}


.notification-btn{
    width:55px;
    height:55px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:18px;

    text-decoration:none;

    position:relative;

    transition:0.35s ease;
}

.notification-btn:hover{
    transform:translateY(-4px) scale(1.03);
}

.notification-btn i{
    font-size:1.35rem;
}

.notification-dot{
    position:absolute;

    top:12px;
    right:12px;

    width:10px;
    height:10px;

    border-radius:50%;
}
.about-btn{
    width:55px;
    height:55px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:18px;

    text-decoration:none;

    position:relative;

    transition:0.35s ease;

}
.about-btn:hover{
    transform:translateY(-4px) scale(1.03);
}
.about-btn i {
    font-size:1.3rem;
}


.empty-box{
    border-radius:25px;

    padding:50px;

    text-align:center;

    transition:0.35s ease;
}

.badge{
    padding:10px 14px;
    border-radius:12px;
}

.dark-theme{

    background:
    radial-gradient(circle at top left,#0f172a,#020617);

    color:white;
}

.dark-theme .dashboard-header{
    background:rgba(255,255,255,0.06);

    border:1px solid rgba(255,255,255,0.08);

    box-shadow:
    0 20px 50px rgba(0,0,0,0.35);
}

.dark-theme .hero-badge{
    background:rgba(34,197,94,0.15);

    color:#bbf7d0;

    border:1px solid rgba(34,197,94,0.25);
}

.dark-theme .search-box{
    background:rgba(255,255,255,0.06);

    border:1px solid rgba(255,255,255,0.08);
}

.dark-theme .search-box input{
    color:white;
}

.dark-theme .search-box button{
    background:linear-gradient(135deg,#22c55e,#14b8a6);

    color:white;
}

.dark-theme .stat-card{
    background:rgba(255,255,255,0.06);

    border:1px solid rgba(255,255,255,0.08);

    color:white;

    box-shadow:
    0 20px 40px rgba(0,0,0,0.25);
}



.dark-theme .circle-inner{
    background:#0f172a;

    color:white;
}

.dark-theme .notification-btn{
    background:rgba(255,255,255,0.06);

    border:1px solid rgba(255,255,255,0.08);

    color:white;
}

.dark-theme .notification-dot{
    background:#22c55e;
}



.dark-theme .empty-box{
    background:rgba(255,255,255,0.05);

    border:1px solid rgba(255,255,255,0.08);
}


.dark-theme::-webkit-scrollbar-thumb{
    background:#22c55e;
}

.light-theme{

    background:
    linear-gradient(135deg,#ecfdf5,#f0fdf4);

    color:#0f172a;
}

.light-theme .dashboard-header{
    background:rgba(255,255,255,0.88);

    border:1px solid rgba(15,23,42,0.06);

    box-shadow:
    0 20px 50px rgba(15,23,42,0.08);
}

.light-theme .hero-badge{
    background:rgba(34,197,94,0.12);

    color:#15803d;

    border:1px solid rgba(34,197,94,0.18);
}

.light-theme .search-box{
    background:white;

    border:1px solid #dbe4ea;

    box-shadow:
    0 10px 30px rgba(15,23,42,0.05);
}

.light-theme .search-box input{
    color:#0f172a;
}

.light-theme .search-box button{
    background:
    linear-gradient(135deg,#22c55e,#14b8a6);

    color:white;
}

.light-theme .stat-card{
    background:rgba(255,255,255,0.88);

    border:1px solid rgba(15,23,42,0.06);

    color:#0f172a;

    box-shadow:
    0 15px 35px rgba(15,23,42,0.08);
}



.light-theme .circle-inner{
    background:white;

    color:#0f172a;
}

.light-theme .notification-btn{
    background:white;

    border:1px solid rgba(15,23,42,0.06);

    color:#0f172a;

    box-shadow:
    0 10px 25px rgba(15,23,42,0.06);
}

.light-theme .notification-dot{
    background:#22c55e;
}


.light-theme .empty-box{
    background:rgba(255,255,255,0.88);

    border:1px solid rgba(15,23,42,0.06);
}

.light-theme::-webkit-scrollbar-thumb{
    background:#14b8a6;
}

@keyframes floatImage{

    0%{
        transform:translateY(0px);
    }

    50%{
        transform:translateY(-14px);
    }

    100%{
        transform:translateY(0px);
    }
}

@keyframes pulseGlow{

    0%{
        transform:scale(1);
    }

    50%{
        transform:scale(1.08);
     
    }

    100%{
        transform:scale(1);
        
    }
}
.services-slider-wrapper{
    padding:40px;
    border-radius:30px;

    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(15px);

    overflow:hidden;
}

.servicesSwiper{
    padding:40px 0;
}

.servicesSwiper .swiper-slide{
    width:300px;
    height:380px;

    border-radius:25px;
    overflow:hidden;

    transition:0.4s;
    transform:scale(0.8);
    opacity:0.5;
}

.servicesSwiper .swiper-slide-active{
    transform:scale(1.15);
    opacity:1;
}

.servicesSwiper img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.slide-content{
    position:absolute;
    bottom:0;
    width:100%;
    padding:20px;

    background:linear-gradient(
        transparent,
        rgba(0,0,0,0.8)
    );

    color:white;
}
.featured-services-section{
    margin-bottom:70px;
}

.section-title{
    text-align:center;
    margin-bottom:40px;
}

.section-title span{
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:2px;
}

.section-title h2{
    font-size:2.2rem;
    font-weight:800;
    margin-top:10px;
}

.featuredSwiper{
    width:100%;
   
}

.featuredSwiper .swiper-slide{
    width:380px;
    height:500px;
    border-radius:30px;
    overflow:hidden;
}

.featuredSwiper img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.featuredSwiper .swiper-slide-active{
    transform:scale(1);
    opacity:1;
}



.slide-overlay{
    position:absolute;
    inset:0;

    background:
    linear-gradient(
        to top,
        rgba(0,0,0,.92),
        rgba(0,0,0,.25),
        transparent
    );
}
.slide-badge{
    position:absolute;
    top:20px;
    right:20px;

    padding:8px 14px;

    border-radius:999px;

    background:rgba(34,197,94,.2);

    border:1px solid rgba(74,222,128,.4);

    color:#4ade80;

    font-size:.8rem;
    font-weight:700;

    backdrop-filter:blur(10px);
}

.slide-info{
    position:absolute;
    left:25px;
    right:25px;
    bottom:25px;

    color:white;
}

.slide-info small{
    color:#4ade80;
    font-weight:600;
}

.slide-info h3{
    margin-top:10px;
    margin-bottom:12px;
    font-size:1.8rem;
    font-weight:800;
}

.slide-info p{
    opacity:.85;
    margin-bottom:20px;
    color:white;
}

.slide-btn{
    display:inline-block;

    padding:12px 24px;

    border-radius:15px;

    text-decoration:none;

    background:
    linear-gradient(
        135deg,
        #22c55e,
        #14b8a6
    );

    color:white;
    font-weight:700;

    transition:.3s;
}

.slide-btn:hover{
    transform:translateY(-3px);
    color:white;
}

.swiper-pagination-bullet{
    background:#4ade80;
}

.swiper-pagination{
    bottom: 10px !important;
}
.custom-prev,
.custom-next{
    width:60px !important;
    height:60px !important;
    border-radius:50%;
    background:rgba(0,0,0,.4);
    backdrop-filter:blur(10px);
    display:flex;
    align-items:center;
    justify-content:center;
    color:white !important;
}

.custom-prev{
    left:20px !important;
}

.custom-next{
    right:20px !important;
}

.custom-prev::after,
.custom-next::after{
    display:none;
}

.custom-prev i,
.custom-next i{
    font-size:24px;
}
</style>
</head>

<body class="<?= htmlspecialchars(trim(bodyTheme($theme))) ?>">
<div class="main-content">
<div class="container py-5 ">

    <div class="dashboard-top">
        <a href="user_notifications.php" class="notification-btn">
            <i class="bi bi-bell"></i>
            <span class="notification-dot"></span>
        </a>
    </div>

    <div class="dashboard-top">
        <a href="about.php" class="about-btn">
            <i class="bi bi-info-circle"></i>
        </a>
    </div>

    <div class="dashboard-header">

        <div class="row align-items-center">

            <div class="col-lg-7 text-lg-start text-center">

                <span class="hero-badge">
                    <i class="bi bi-stars me-2"></i>
                    Community Service
                </span>

                <h1 class="hero-title mt-3">
                    Welcome back, <?= htmlspecialchars($user_name) ?>!
                </h1>

                <p class="hero-text mt-4">
                    Community Connect is a digital platform designed to help users join community services and stay connected with local programs easily.
                </p>


                <div class="hero-buttons mt-4">

                    <a href="community_guidelines.php" class="btn-hero">
                        <i class="bi bi-book-half"></i>
                        Community Guidelines
                    </a>

                    <a href="user_feedback.php" class="btn-hero">
                        <i class="bi bi-chat-dots-fill"></i>
                        Give Feedback
                    </a>

                </div>

            </div>

            <div class="col-lg-5 text-center mt-4 mt-lg-0">

                <div class="image-glow-wrapper">
                    <div class="glow-circle"></div>
                    <img src="../images/dashboard.png" class="dashboard-img" alt="Dashboard Image">
                </div>

            </div>

        </div>

    </div>
</div>
<div class="featured-services-section">

    <div class="section-title">
        <span>Featured Programs</span>
        <h2>Join Upcoming Community Events</h2>
    </div>

    <div class="swiper featuredSwiper">

        <div class="swiper-wrapper">

            <?php
            $featured = $conn->query("
                SELECT *
                FROM services
                ORDER BY event_date ASC
                LIMIT 10
            ");

            while($service = $featured->fetch_assoc()):

                $img = !empty($service['image'])
                    ? "../" . $service['image']
                    : "../uploads/default-service.jpg";
            ?>

            <div class="swiper-slide">

                <img src="<?= htmlspecialchars($img) ?>" alt="Service Image">
            

                <div class="slide-overlay"></div>


                <div class="slide-info">

                    <small>
                        <i class="bi bi-calendar-event"></i>
                        <?= date("d M Y", strtotime($service['event_date'])) ?>
                    </small>

                    <h3>
                        <?= htmlspecialchars($service['title']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars(substr($service['description'], 0, 120)) ?>
                    </p>
                </div>

            </div>

            <?php endwhile; ?>

        </div>

        <div class="swiper-pagination"></div>

        <div class="swiper-button-prev custom-prev">
            <i class="bi bi-arrow-left"></i>
        </div>

        <div class="swiper-button-next custom-next">
            <i class="bi bi-arrow-right"></i>
        </div>

    </div>

</div>
    <div class="stat-card text-center mb-4">

        <h5 class="mb-3">
            <i class="bi bi-pie-chart me-2"></i>
            Total Requests
        </h5>

        <div class="circle mx-auto mb-3" style="
        --approved: <?= $approvedPercent ?>%;
        --pending: <?= $pendingPercent ?>%;
        --rejected: <?= $rejectedPercent ?>%;
     ">
        <?php if($totalRequests > 0): ?>
        
        <?php endif; ?>
        

            <div class="circle-inner">
                <div class="card-title counter" data-target="<?= $totalRequests ?>">0</div>
                <small>Total</small>
            </div>

        </div>

        <div class="d-flex justify-content-center gap-2 flex-wrap">
            <a href="approved.php" class="btn p-0">
    <span class="badge bg-success">
        Approved <?= round($approvedPercent) ?>%
    </span>
</a>
         <a href="pending.php" class="btn p-0">
            <span class="badge bg-warning text-dark">Pending <?= round($pendingPercent) ?>%</span>
        </a>
         <a href="rejected.php" class="btn p-0">
            <span class="badge bg-danger">Rejected <?= round($rejectedPercent) ?>%</span>
        </a>

        </div>

    </div>

    

   
    <div class="mt-5">

        <h3 class="mb-4">
            <i class="bi bi-calendar-check-fill me-2"></i>
            My Upcoming Activities
        </h3>

        <div class="row g-4">

        <?php if($upcomingServices->num_rows > 0): ?>

            <?php while($service = $upcomingServices->fetch_assoc()): ?>

                <div class="col-md-6">

                    <div class="stat-card h-100">
                         

                        <?php 
$img = trim($service['image'] ?? '');

$imgPath = (!empty($img))
    ? "../uploads/" . basename($img)
    : "";
?>

<?php if(!empty($img)): ?>
    <img src="<?= htmlspecialchars($imgPath) ?>"
         style="width:100%;height:220px;object-fit:cover;border-radius:20px;margin-bottom:15px;">
<?php endif; ?>

                        <h5><?= htmlspecialchars($service['title']) ?></h5>

                        <p><?= htmlspecialchars(substr($service['description'],0,120)) ?></p>

                        <p><i class="bi bi-calendar-event"></i> <?= $service['event_date'] ?></p>
                        <p><i class="bi bi-clock"></i> <?= $service['start_time'] ?> - <?= $service['end_time'] ?></p>
                        <p><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($service['location']) ?></p>

                        <span class="badge <?= $service['status'] == 'approved' ? 'bg-success' : 'bg-warning text-dark' ?>">
                            <?= ucfirst($service['status']) ?>
                        </span>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="col-12">
                <div class="empty-box">
                    <i class="bi bi-calendar-x display-4"></i>
                    <h5 class="mt-3">No upcoming activities</h5>
                    <p>Join a service to see your schedule here.</p>
                </div>
            </div>

        <?php endif; ?>

        </div>
    </div>
        </div>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
function animateCounters(){
    document.querySelectorAll(".counter").forEach(counter=>{
        let target=+counter.dataset.target;
        let current=0;
        let step=target/60;

        let timer=setInterval(()=>{
            current+=step;
            if(current>=target){
                counter.innerText=target;
                clearInterval(timer);
            }else{
                counter.innerText=Math.floor(current);
            }
        },16);
    });
}

function revealCards(){
    document.querySelectorAll(".stat-card").forEach((card,i)=>{
        setTimeout(()=>card.classList.add("show"),i*120);
    });
}

window.addEventListener("load",()=>{
    animateCounters();
    revealCards();
});
</script>
<script>
const swiper = new Swiper(".featuredSwiper", {
    loop: true,
    slidesPerView: 1,
    spaceBetween: 20,
    centeredSlides: true,

    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },

    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },

    breakpoints: {
        768: {
            slidesPerView: 2,
        },
        1200: {
            slidesPerView: 3,
        }
    }
});
</script>


<?php include "../includes/footer.html"; ?>

</body>
</html>