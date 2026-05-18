<?php
session_start();
include "db.php";
include "../includes/sidebar.php";
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Settings</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>


body{
    background: radial-gradient(circle at top, #0f172a, #020617);
    color: white;
    opacity: 0;
    transform: translateY(20px) scale(0.98);
    filter: blur(10px);
    animation: pageIn 0.7s ease forwards;
}

@keyframes pageIn{
    to{
        opacity: 1;
        transform: translateY(0);
        filter: blur(0);
    }
}

body.fade-out{
    opacity: 0;
    transition: 0.5s ease;
    transform: translateY(-20px);
    filter: blur(10px);
}


.profile-card{
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 28px;
    padding: 45px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.45);
    position: relative;
    overflow: hidden;
    transition: 0.3s ease;
}

.profile-card:hover{
    transform: translateY(-5px);
    box-shadow: 0 25px 60px rgba(0,0,0,0.6);
}


.profile-card::before{
    content:"";
    position:absolute;
    width:200%;
    height:200%;
    top:-50%;
    left:-50%;
    background: linear-gradient(45deg, transparent, rgba(255,255,255,0.05), transparent);
    transform: rotate(25deg);
    animation: shine 7s infinite linear;
}

@keyframes shine{
    0%{transform: translateX(-50%) rotate(25deg);}
    100%{transform: translateX(50%) rotate(25deg);}
}


.profile-icon{
    font-size: 110px;
    color: #38bdf8;
    filter: drop-shadow(0 0 12px rgba(56,189,248,0.5));
}


h2{
    font-weight: 800;
    letter-spacing: 0.5px;
}

.text-secondary{
    color: rgba(255,255,255,0.6) !important;
}


.option-btn{
    border-radius: 16px;
    padding: 12px;
    transition: 0.25s ease;
    font-weight: 600;
    backdrop-filter: blur(10px);
}

.option-btn:hover{
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.3);
}


.btn-outline-info:hover{
    box-shadow: 0 0 15px rgba(13,202,240,0.4);
}

.btn-outline-warning:hover{
    box-shadow: 0 0 15px rgba(255,193,7,0.4);
}

.btn-outline-success:hover{
    box-shadow: 0 0 15px rgba(25,135,84,0.4);
}


.btn-danger{
    border-radius: 16px;
    font-weight: 600;
}


.container{
    position: relative;
    z-index: 2;
}

</style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">

    <div class="profile-card text-center col-md-5">

        <!-- Profile Icon -->
        <i class="bi bi-person-circle profile-icon"></i>

        <!-- Name -->
        <h2 class="mt-3">
            <?= $_SESSION['name'] ?? 'No Name'; ?>
        </h2>

        <!-- Email -->
        <p class="text-secondary mb-4">
            <?= $_SESSION['email'] ?? 'No email found'; ?>
        </p>

        <!-- Buttons -->
        <div class="d-grid gap-3">

            <button onclick="changePage('edit_profile.php')" class="btn btn-outline-info option-btn">
                <i class="bi bi-pencil-square me-2"></i>
                Edit Profile
            </button>

            <button onclick="changePage('change_password.php')" class="btn btn-outline-warning option-btn">
                <i class="bi bi-lock-fill me-2"></i>
                Change Password
            </button>

            <button onclick="changePage('update_profile.php')" class="btn btn-outline-success option-btn">
                <i class="bi bi-image-fill me-2"></i>
                Update Profile Picture
            </button>

        </div>

        <!-- Logout -->
        <div class="mt-4">
            <a href="../auth/logout.php" class="btn btn-danger w-100 option-btn">
                <i class="bi bi-box-arrow-right me-2"></i>
                Logout
            </a>
        </div>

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