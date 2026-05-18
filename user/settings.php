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
            background: #0f172a;
            color: white;
            opacity: 0;
            transform: translateY(20px) scale(0.98);
            filter: blur(8px);
            animation: pageIn 0.6s ease forwards;
        }
        body.fade-out{
            opacity: 0;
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

        .profile-card{
            background: rgba(255,255,255,0.05);
            border-radius: 25px;
            padding: 40px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.5);
        }

        .profile-icon{
            font-size: 100px;
            color: #0dcaf0;
        }

        .option-btn{
            border-radius: 15px;
            padding: 12px;
            transition: 0.3s;
        }

        .option-btn:hover{
            transform: translateY(-3px);
        }

        .top-icons i{
            font-size: 24px;
            cursor: pointer;
            transition: 0.3s;
        }

        .top-icons i:hover{
            color: #0dcaf0;
            transform: scale(1.1);
        }

        .back-btn{
            position: absolute;
            top: 20px;
            left: 20px;
            border-radius: 12px;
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

            <button onClick="changePage('edit_profile.php')" class="btn btn-outline-info option-btn">
                <i class="bi bi-pencil-square me-2"></i>
                Edit Profile
            </button>

            <button onClick="changePage('change_password.php')" class="btn btn-outline-warning option-btn">
                <i class="bi bi-lock-fill me-2"></i>
                Change Password
            </button>

            <button onClick="changePage('update_profile.php')" class="btn btn-outline-success option-btn">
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
</body>
</html>
<?php
include "../includes/footer.html";
?>