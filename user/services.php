<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "user_sidebar.php";
include "../includes/theme.php";
include "../includes/header.php";
$user_id = $_SESSION['user_id'];

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = "SELECT * FROM services WHERE 1=1";
$params = [];
$types = "";

if (!empty($search)) {
    $sql .= " AND (title LIKE ? OR description LIKE ?)";
    $likeSearch = "%$search%";
    $params[] = $likeSearch;
    $params[] = $likeSearch;
    $types .= "ss";
}

if (!empty($category)) {
    $sql .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

$sql .= " ORDER BY event_date ASC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>


<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Community Services</title>
<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
<style>
.hero-section{
    border-radius:30px;
    padding:55px;
    margin-bottom:40px;
    text-align:center;

    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);

    position:relative;
    overflow:hidden;
}

.hero-section h1{
    font-weight:800;
    font-family:'Pacifico', cursive; 
}

.hero-section p{
    opacity:0.75;
}


.bi-search{
    color:#4ade80;

}
.search-box{
    border-radius:20px;
    overflow:hidden;
    transition:0.3s;
}

.search-box input{
    background:transparent;
    border:none;
    color:inherit;
}

.search-box input:focus{
    box-shadow:none;
}

.searchbtn{
    border:none;
    border-radius:12px;
    padding:10px 18px;
    color:white;
    transition:0.3s;
}

.service-card{
    padding:28px;
    border-radius:28px;

    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    transition:0.35s ease;

    height:100%;
    position:relative;
    overflow:hidden;
}

.service-card:hover{
    transform:translateY(-10px) scale(1.02);

    border:1px solid rgba(34,197,94,0.6);

    box-shadow:
        0 0 0 1px rgba(34,197,94,0.15),
        0 20px 40px rgba(34,197,94,0.18),
        0 0 35px rgba(34,197,94,0.25);
}

.service-card::before{
    content:"";
    position:absolute;
    inset:-2px;
    background:radial-gradient(
        circle at top left,
        rgba(34,197,94,0.18),
        transparent 60%
    );
    opacity:0;
    transition:0.35s ease;
    z-index:0;
}

.service-card:hover::before{
    opacity:1;
}


.service-card > *{
    position:relative;
    z-index:1;
}

.service-icon{
    width:60px;
    height:60px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:18px;
}

.service-title{
    font-size:1.2rem;
    font-weight:700;
}

.service-description,
.service-location,
.service-date{
    font-size:0.95rem;
    opacity:0.85;
}


.btn-clickable{
    display:flex;
    justify-content:center;
    align-items:center;

    width:100%;
    padding:12px;
    border-radius:16px;

    text-decoration:none;
    font-weight:600;

    transition:0.3s;
}

.btn-clickable:hover{
    transform:translateY(-2px);
}


.empty-box{
    padding:60px;
    border-radius:28px;
    text-align:center;
    opacity:0.7;
}


.dark-theme .hero-section{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
}

.dark-theme .search-box{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
}

.dark-theme .service-card{
    background:rgba(255,255,255,0.045);
    border:1px solid rgba(255,255,255,0.08);
}

.dark-theme .service-icon{
    background:rgba(34,197,94,0.12);
    border:1px solid rgba(34,197,94,0.25);
}

.dark-theme .btn-clickable{
    background:linear-gradient(135deg,#4ade80,#2dd4bf);
    color:white;
}


.light-theme .hero-section{
    background:rgba(255,255,255,0.85);
    border:1px solid rgba(15,23,42,0.08);
}

.light-theme .search-box{
    background:rgba(255,255,255,0.85);
    border:1px solid rgba(15,23,42,0.08);
}

.light-theme .service-card{
    background:rgba(255,255,255,0.9);
    border:1px solid rgba(15,23,42,0.08);
}

.light-theme .service-icon{
    background:rgba(34,197,94,0.10);
    border:1px solid rgba(34,197,94,0.2);
}

.light-theme .btn-clickable{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
}
.form-select{
    border-radius:20px;
    height:100%;
}

.dark-theme .form-select{
    background-color: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    color: white;

    filter: brightness(0) invert(1);
}

.light-theme .form-select{
    background:rgba(255,255,255,0.85);
    border:1px solid rgba(15,23,42,0.08);
}

.category-badge{
    display:inline-block;
    padding:6px 12px;
    border-radius:999px;
    font-size:0.8rem;
    font-weight:600;
    margin-bottom:12px;
    background:rgba(34,197,94,0.15);
    color:#22c55e;
    border:1px solid rgba(34,197,94,0.25);
}
.service-image{
    width:100%;
    height:160px;
    border-radius:20px;
    overflow:hidden;
    margin-bottom:18px;
    position:relative;
}

.service-image img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:0.4s ease;
}

.service-card:hover .service-image img{
    transform:scale(1.08);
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
    color:#4ade80;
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
    padding:60px 0;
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
    bottom:0 !important;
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

<body class="dark-theme">
<div class="main-content">
<div class="container py-5">

    <div class="hero-section">
        <h1>
            <i class="bi bi-stars me-2"></i>
            Community Services
        </h1>
        <p>Discover and join meaningful community programs</p>
    </div>

    


    
    <div class="featured-services-section mb-5">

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

                <div class="slide-badge">
                    <?= htmlspecialchars($service['category']) ?>
                </div>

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

                    <a href="user_join.php?id=<?= $service['id'] ?>"
                       class="slide-btn">
                        Join Service
                    </a>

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



    <div class="row g-4">

        <?php if($result->num_rows > 0): ?>

            <?php $i=0; foreach($result as $row): $i++; ?>
            <?php
$stmt = $conn->prepare("
    SELECT COUNT(*) AS approved_count
    FROM requests
    WHERE service_id = ?
    AND status = 'Approved'
");
$stmt->bind_param("i", $row['id']);
$stmt->execute();
$approved = $stmt->get_result()->fetch_assoc();

$remainingSlots = $row['slots_available'] - $approved['approved_count'];
$imagePath = !empty($row['image'])
    ? "../" . $row['image']
    : "../uploads/default-service.jpg";
?>
            <div class="col-md-6 col-lg-4">

                <div class="service-card">
                   <div class="service-image">
                        <img src="<?= htmlspecialchars($imagePath) ?>" alt="Service Image">
                    </div>

                    <div class="service-icon">
                        <i class="bi bi-calendar-event"></i>
                    </div>

                    <div class="service-title mb-2">
                        <?= htmlspecialchars($row['title']) ?>
                    </div>
                    <div class="category-badge">
    <i class="bi bi-tag me-1"></i>
    <?= htmlspecialchars($row['category']) ?>
</div>

                    <div class="service-description mb-3">
                        <?= htmlspecialchars($row['description']) ?>
                    </div>

                    <div class="service-location mb-3">
                        <i class="bi bi-geo-alt"></i>
                        <?= htmlspecialchars($row['location']) ?>
                    </div>
                    

                    <div class="service-date mb-3">
                        <i class="bi bi-calendar-event me-1"></i>
                        <?= $row['event_date'] ?>
                    </div>
                    <div class="service-time mb-3">
                        <i class="bi bi-clock"></i>
                        <?= date("g:i A", strtotime($row['start_time'])) ?>
 to
<?= date("g:i A", strtotime($row['end_time'])) ?>
                    </div>
                    <div class="event-date mb-3">
                        <i class="bi bi-people me-1"></i>
                        <?= $remainingSlots ?> Slots available
                    </div>

                    <a href="user_join.php?id=<?= $row['id'] ?>"
                       class="btn-clickable">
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
                    <p>Try different keywords.</p>
                </div>
            </div>

        <?php endif; ?>

    </div>


<?php include "../includes/footer.html"; ?>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
new Swiper(".featuredSwiper",{

    effect:"coverflow",
    centeredSlides:true,
    slidesPerView:"auto",
    loop:true,
    grabCursor:true,

    autoplay:{
        delay:3500,
        disableOnInteraction:false
    },

    coverflowEffect:{
        rotate:0,
        stretch:0,
        depth:250,
        modifier:1.5,
        scale:0.9,
        slideShadows:false
    },

    pagination:{
        el:".swiper-pagination",
        clickable:true
    },

    navigation:{
        nextEl:".custom-next",
        prevEl:".custom-prev"
    }
});
</script>
</body>
</html>