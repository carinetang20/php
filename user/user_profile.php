<?php
session_start();

include "../db.php";
include "../includes/theme.php";
include "user_sidebar.php";

$user_id = $_SESSION['user_id'] ?? 0;
$theme = getTheme($conn, $user_id);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile</title>

<link rel="stylesheet" href="../includes/theme.css">

<style>

body{
    min-height:100vh;
    overflow-x:hidden;
    overflow-y:auto; 

    position:relative;

    animation:pageIn 0.8s ease;

    transition:
        transform 0.75s cubic-bezier(0.22, 1, 0.36, 1),
        opacity 0.75s ease;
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
        radial-gradient(circle at 20% 20%, rgba(34,197,94,0.22), transparent 40%),
        radial-gradient(circle at 80% 30%, rgba(20,184,166,0.18), transparent 45%),
        radial-gradient(circle at 50% 80%, rgba(34,197,94,0.12), transparent 50%);

    filter:blur(100px);
}

.profile-card{
    backdrop-filter: blur(18px);

    border-radius: 30px;
    padding: 50px;

    box-shadow: 0 20px 55px rgba(0,0,0,0.35);

    position:relative;
    overflow:hidden;

    transition:0.3s ease;
}

.dark-theme .profile-card{
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(34,197,94,0.18);
    color:white;
}

.light-theme .profile-card{
    background: rgba(255,255,255,0.82);
    border: 1px solid rgba(16,185,129,0.18);
    color:#0f172a;
}

.profile-card:hover{
    transform:translateY(-6px);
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
    0%{
        transform: translateX(-50%) rotate(25deg);
    }

    100%{
        transform: translateX(50%) rotate(25deg);
    }
}

.profile-icon{
    font-size:110px;
    color:#4ade80;

    filter: drop-shadow(
        0 0 12px rgba(34,197,94,0.35)
    );
}

h2{
    font-weight:800;
}

.dark-theme .text-secondary{
    color:#cbd5e1 !important;
}

.light-theme .text-secondary{
    color:#475569 !important;
}

.option-btn{
    border-radius:16px;
    padding:12px;
    font-weight:600;

    transition:0.25s ease;

    backdrop-filter: blur(10px);
}

.dark-theme .option-btn{
    border:1px solid rgba(20,184,166,0.45);
    color:white;
}

.light-theme .option-btn{
    border:1px solid rgba(16,185,129,0.35);
    color:#0f172a;
    background:rgba(255,255,255,0.55);
}

.option-btn:hover{
    transform:translateY(-3px);

    box-shadow:
        0 0 18px rgba(20,184,166,0.35);
}

.container{
    position:relative;
    z-index:2;
}

.fade-out{
    opacity:0;
    transform:translateY(20px);
}

</style>
</head>

<body class="<?= bodyTheme($theme) ?>">

<div class="container d-flex justify-content-center align-items-center min-vh-100">

    <div class="profile-card text-center col-md-5">

        <i class="bi bi-person-circle profile-icon"></i>

        <!-- NAME -->
        <h2 class="mt-3">
            <?= $_SESSION['name'] ?? 'No Name'; ?>
        </h2>

        <!-- EMAIL -->
        <p class="text-secondary mb-4">
            <?= $_SESSION['email'] ?? 'No email found'; ?>
        </p>

        <!-- BUTTONS -->
        <div class="d-grid gap-3">

            <button
                onclick="changePage('user_edit_profile.php')"
                class="btn option-btn">

                <i class="bi bi-pencil-square me-2"></i>
                Edit Profile
            </button>

            <button
                onclick="changePage('user_change_password.php')"
                class="btn option-btn">

                <i class="bi bi-lock me-2"></i>
                Change Password
            </button>

            <button
                onclick="changePage('user_update_profile.php')"
                class="btn option-btn">

                <i class="bi bi-image me-2"></i>
                Update Profile Picture
            </button>

            <button
                onclick="changePage('user_settings.php')"
                class="btn option-btn">

                <i class="bi bi-gear me-2"></i>
                Settings
            </button>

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
<script src="../includes/theme-toggle.js"></script>
</body>
</html>