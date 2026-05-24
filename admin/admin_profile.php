<?php
session_start();
include "../db.php";
include "admin_sidebar.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#0f172a; 
    color:white;
    font-family:'Segoe UI', sans-serif;

    opacity:0;
    transform:translateY(20px);
    animation:pageIn 0.7s ease forwards;
}

@keyframes pageIn{
    to{
        opacity:1;
        transform:translateY(0);
    }
}

body::before{
    content:"";
    position:fixed;
    inset:-120px;
    z-index:-1;

    background:
        radial-gradient(circle at 20% 20%, rgba(34,197,94,0.22), transparent 40%),
        radial-gradient(circle at 80% 30%, rgba(20,184,166,0.18), transparent 45%),
        radial-gradient(circle at 50% 80%, rgba(34,197,94,0.12), transparent 50%);

    filter:blur(100px);
}

.profile-card{
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(18px);

    border: 1px solid rgba(34,197,94,0.18);

    border-radius: 30px;
    padding: 50px;

    box-shadow: 0 20px 55px rgba(0,0,0,0.45);

    position:relative;
    overflow:hidden;

    transition:0.3s ease;
}

.profile-card:hover{
    transform:translateY(-6px);
    border-color: rgba(34,197,94,0.35);
}

.profile-card::before{
    content:"";
    position:absolute;
    top:-60%;
    left:-60%;
    width:200%;
    height:200%;

    background: linear-gradient(
        45deg,
        transparent,
        rgba(34,197,94,0.08),
        transparent
    );

    transform: rotate(25deg);
    animation: shine 7s linear infinite;
}

@keyframes shine{
    0%{transform: translateX(-50%) rotate(25deg);}
    100%{transform: translateX(50%) rotate(25deg);}
}

.profile-icon{
    font-size: 110px;
    color:#4ade80;
    filter: drop-shadow(0 0 12px rgba(34,197,94,0.35));
}

.admin-badge{
    display:inline-block;
    margin-top:10px;
    padding:6px 14px;
    border-radius:999px;

    background: rgba(34,197,94,0.12);
    border:1px solid rgba(34,197,94,0.25);

    color:#4ade80;
    font-size:0.85rem;
    font-weight:600;
}

h2{
    font-weight:800;
}

.text-secondary{
    color:#94a3b8 !important;
}

.option-btn{
    border-radius:16px;
    padding:12px;
    font-weight:600;

    transition:0.25s ease;

    backdrop-filter: blur(10px);
}

.btn-outline-info:hover,
.btn-outline-warning:hover,
.btn-outline-success:hover,
.btn-outline-light:hover{
    transform:translateY(-3px);
}

.btn-outline-info:hover{
    box-shadow:0 0 18px rgba(20,184,166,0.35);
}

.btn-outline-warning:hover{
    box-shadow:0 0 18px rgba(34,197,94,0.25);
}

.btn-outline-success:hover{
    box-shadow:0 0 18px rgba(34,197,94,0.35);
}

.btn-outline-light:hover{
    box-shadow:0 0 18px rgba(255,255,255,0.18);
}

.btn-outline-info{
    border-color: rgba(20,184,166,0.5);
    color:#2dd4bf;
}

.btn-outline-warning{
    border-color: rgba(34,197,94,0.5);
    color:#4ade80;
}

.btn-outline-success{
    border-color: rgba(34,197,94,0.6);
    color:#22c55e;
}

.btn-outline-light{
    border-color: rgba(255,255,255,0.18);
    color:white;
}

.container{
    position:relative;
    z-index:2;
}

.time-box{
    margin-top:20px;
    padding:12px;
    border-radius:16px;

    background: rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.15);

    color:#cbd5e1;
    font-size:0.95rem;
}

.time-box i{
    color:#4ade80;
    margin-right:6px;
}

</style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">

    <div class="profile-card text-center col-md-5">

        <i class="bi bi-shield-lock-fill profile-icon"></i>

        <div class="admin-badge">
            Administrator
        </div>

        <h2 class="mt-3">
            <?= $_SESSION['name'] ?? 'Admin'; ?>
        </h2>

        <p class="text-secondary mb-4">
            <?= $_SESSION['email'] ?? 'No email found'; ?>
        </p>

        <div class="d-grid gap-3">

            <button onclick="changePage('edit_admin_profile.php')" class="btn btn-outline-info option-btn">
                <i class="bi bi-pencil-square me-2"></i>
                Edit Profile
            </button>

            <button onclick="changePage('change_admin_password.php')" class="btn btn-outline-warning option-btn">
                <i class="bi bi-lock me-2"></i>
                Change Password
            </button>

            <button onclick="changePage('update_admin_profile.php')" class="btn btn-outline-success option-btn">
                <i class="bi bi-image me-2"></i>
                Update Profile Picture
            </button>

            <button onclick="changePage('admin_settings.php')" class="btn btn-outline-light option-btn">
                <i class="bi bi-gear me-2"></i>
                System Settings
            </button>

        </div>

        <div class="time-box">

            <div class="mb-2">
                <i class="bi bi-calendar-event"></i>
                <?= date("F d, Y"); ?>
            </div>

            <div>
                <i class="bi bi-clock"></i>
                <span id="liveTime"></span>
            </div>

        </div>

    </div>

</div>

<script>

function changePage(url){
    document.body.style.opacity = "0";

    setTimeout(() => {
        window.location.href = url;
    }, 300);
}

function updateClock(){

    const now = new Date();

    const time = now.toLocaleTimeString([], {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });

    document.getElementById("liveTime").innerHTML = time;
}

setInterval(updateClock, 1000);
updateClock();

</script>

<?php include "../includes/footer.html"; ?>

</body>
</html>