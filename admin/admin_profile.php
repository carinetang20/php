<?php
session_start();
include "../db.php";
include "admin_sidebar.php";
include "../includes/theme.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="../includes/theme.css">

<style>

body{
    min-height:100vh;
    overflow-x:hidden;
}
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

body::before{
    content:"";
    position:fixed;
    inset:-120px;
    z-index:-1;

    background:
        radial-gradient(circle at 20% 20%, rgba(34,197,94,0.18), transparent 40%),
        radial-gradient(circle at 80% 30%, rgba(20,184,166,0.15), transparent 45%),
        radial-gradient(circle at 50% 80%, rgba(34,197,94,0.10), transparent 50%);

    filter:blur(90px);
}

.profile-card{
    padding:50px;
    border-radius:30px;

    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.15);

    backdrop-filter:blur(18px);

    position:relative;
    overflow:hidden;

    transition:0.3s ease;
}

.dark-theme .profile-card{
    color:white;
}

.light-theme .profile-card{
    color:#0f172a;
}

.profile-card:hover{
    transform:translateY(-6px);
    border-color:rgba(34,197,94,0.35);
}

.profile-card::before{
    content:"";
    position:absolute;
    top:-60%;
    left:-60%;
    width:200%;
    height:200%;

    background:linear-gradient(
        45deg,
        transparent,
        rgba(34,197,94,0.08),
        transparent
    );

    transform:rotate(25deg);
    animation:shine 7s linear infinite;
}

@keyframes shine{
    0%{transform:translateX(-50%) rotate(25deg);}
    100%{transform:translateX(50%) rotate(25deg);}
}

.profile-icon{
    font-size:110px;
    color:#4ade80;
    filter:drop-shadow(0 0 12px rgba(34,197,94,0.35));
}

.admin-badge{
    display:inline-block;
    margin-top:10px;

    padding:6px 14px;
    border-radius:999px;

    background:rgba(34,197,94,0.12);
    border:1px solid rgba(34,197,94,0.25);

    color:#4ade80;
    font-size:0.85rem;
    font-weight:600;
}

h2{
    font-weight:800;
}

.dark-theme .profile-card p{
    color:rgba(255,255,255,0.7);
}

.light-theme .profile-card p{
    color:#475569;
}

.option-btn{
    border-radius:16px;
    padding:12px;
    font-weight:600;

    border:1px solid rgba(34,197,94,0.4);

    background:rgba(255,255,255,0.05);

    backdrop-filter:blur(10px);

    transition:0.25s ease;

    color:inherit;
}

.option-btn:hover{
    transform:translateY(-3px);
    box-shadow:0 0 18px rgba(20,184,166,0.25);
    border-color:#22c55e;
}

.time-box{
    margin-top:20px;
    padding:12px;

    border-radius:16px;

    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.15);

    font-size:0.95rem;
}

.dark-theme .time-box{
    color:white;
}

.light-theme .time-box{
    color:#0f172a;
}

.time-box i{
    color:#4ade80;
    margin-right:6px;
}

.container{
    position:relative;
    z-index:2;
}

</style>
</head>

<body class="<?= $theme ?>">

<div class="container d-flex justify-content-center align-items-center min-vh-100">

    <div class="profile-card text-center col-md-5">

        <i class="bi bi-shield-lock-fill profile-icon"></i>

        <div class="admin-badge">
            Administrator
        </div>

        <h2 class="mt-3">
            <?= $_SESSION['name'] ?? 'Admin'; ?>
        </h2>

        <p class="mb-4">
            <?= $_SESSION['email'] ?? 'No email found'; ?>
        </p>

        <div class="d-grid gap-3">

            <button onclick="changePage('admin_edit_profile.php')" class="option-btn">
                <i class="bi bi-pencil-square me-2"></i>
                Edit Profile
            </button>

            <button onclick="changePage('admin_change_password.php')" class="option-btn">
                <i class="bi bi-lock me-2"></i>
                Change Password
            </button>

            <button onclick="changePage('admin_update_profile.php')" class="option-btn">
                <i class="bi bi-image me-2"></i>
                Update Profile Picture
            </button>

            <button onclick="changePage('admin_settings.php')" class="option-btn">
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
    }, 250);
}

function updateClock(){
    const now = new Date();

    document.getElementById("liveTime").innerHTML =
        now.toLocaleTimeString([], {
            hour:'2-digit',
            minute:'2-digit',
            second:'2-digit'
        });
}

setInterval(updateClock, 1000);
updateClock();

</script>

<script src="../includes/theme-toggle.js"></script>

<?php include "../includes/footer.html"; ?>

</body>
</html>