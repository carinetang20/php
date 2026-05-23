<?php
session_start();
include "db.php";
include "sidebar.php";
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Settings</title>

<style>

body{
    background:#0f172a; 
    color:white;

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
.btn-outline-success:hover{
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

.btn-danger{
    border-radius:16px;
    font-weight:600;
}

.container{
    position:relative;
    z-index:2;
}

</style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">

    <div class="profile-card text-center col-md-5">

        <!-- Icon -->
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
                <i class="bi bi-lock me-2"></i>
                Change Password
            </button>

            <button onclick="changePage('update_profile.php')" class="btn btn-outline-success option-btn">
                <i class="bi bi-image me-2"></i>
                Update Profile Picture
            </button>
            <button onclick="changePage('settings.php')" class="btn btn-outline-light option-btn">
                <i class="bi bi-gear me-2"></i>
                Settings
            </button>

        </div>

    </div>

</div>

<script>
function changePage(url){
    document.body.classList.add("fade-out");
    setTimeout(()=> window.location.href = url, 500);
}
</script>

<?php include "../includes/footer.html"; ?>

</body>
</html>