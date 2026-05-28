<?php
session_start();
include "../db.php";
include "../includes/theme.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);
?>
<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../includes/theme.css">
<style>

@keyframes pageIn{
    from{
        opacity:0;
        transform:translateY(25px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}
.hero{
    padding:100px 20px 60px;
    text-align:center;
}

.hero h1{
    font-weight:700;
    font-size:3rem;
    color: #22c55e;
    font-family:'Pacifico', cursive; 

}
.light-theme.hero p{
    max-width:700px;
    margin:20px auto;
    font-size:1.1rem;
    color:black;

}
.dark-theme.hero p{
    max-width:700px;
    margin:20px auto;
    font-size:1.1rem;
    color:white;
}

.section{
    padding:60px 20px;
}

.card-glass{
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(20px);
    border:1px solid rgba(82, 206, 68, 0.3);
    border-radius:20px;
    padding:25px;
    transition:0.3s;
}

.card-glass:hover{
    transform:translateY(-5px);
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

.icon{
    font-size:2rem;
    color:#10b981;
}

h2,h5{
    color:#22c55e;
    font-family:'Pacifico', cursive; 
}

</style>
</head>
<body class="<?= htmlspecialchars(trim($theme)) ?>-theme"> <a href="user_dashboard.php" class="back-btn ms-5 mt-5">
    <i class="bi bi-arrow-left"></i>
</a>
<div class="hero">
    <h1>About Community Connect</h1>
    <p>
        Community Connect is a platform designed to bring people together through shared services, events, and support systems.
        We aim to build stronger, more connected communities where help is always within reach.
    </p>
</div>

<div class="section container">
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card-glass text-center">
                <i class="bi bi-people icon"></i>
                <h5 class="mt-3">Our Mission</h5>
                <p>To empower communities by making services and support easily accessible to everyone.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-glass text-center">
                <i class="bi bi-heart icon"></i>
                <h5 class="mt-3">Our Vision</h5>
                <p>A connected society where neighbors help neighbors and no one is left behind.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-glass text-center">
                <i class="bi bi-globe2 icon"></i>
                <h5 class="mt-3">Our Goal</h5>
                <p>To create a simple, fast, and reliable platform for community engagement.</p>
            </div>
        </div>

    </div>
</div>

<div class="section container text-center">
    <h2 class="mb-4">Our Story</h2>
    <p class="mx-auto" style="max-width:800px;">
        Community Connect started with a simple idea — what if people in a neighborhood could easily request help,
        share resources, and stay informed in one place? From that idea, we built a system that bridges gaps between
        individuals, volunteers, and local services.
        <br><br>
        Today, we continue to grow with one goal in mind: making communities stronger, safer, and more united.
    </p>
</div>
<div class="section container text-center">
    <h2>Contact Us</h2>
 
        <i class="bi bi-telephone"></i> 012-2324353<br>
        <i class="bi bi-envelope"> cynthia@gmail.com</i>
    
</div>
<script src="../includes/theme-toggle.js"></script>
<?php
include "../includes/footer.html"
?>

</body>
</html>
