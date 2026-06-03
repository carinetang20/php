<?php
session_start();
include "../db.php";
include "../includes/theme.php";
include "../includes/header.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $currentPassword = trim($_POST['current_password']);
    $newPassword     = trim($_POST['new_password']);
    $confirmPassword = trim($_POST['confirm_password']);

    if ($newPassword !== $confirmPassword) {
        echo "<script>alert('New passwords do not match');</script>";
    } else {

        $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($currentPassword, $user['password'])) {

            $hashed = password_hash($newPassword, PASSWORD_DEFAULT);

            $update = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $update->bind_param("si", $hashed, $user_id);

            if ($update->execute()) {
                echo "<script>
                    alert('Password updated successfully');
                    window.location.href='admin_dashboard.php';
                </script>";
                exit();
            } else {
                echo "<script>alert('Update failed');</script>";
            }

        } else {
            echo "<script>alert('Current password incorrect');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Change Password</title>


<style>
.page-wrapper{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px 20px;
}

.profile-card{
    width:100%;
    max-width:520px;

    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.15);

    backdrop-filter:blur(18px);
    border-radius:28px;

    padding:40px;

    position:relative;
    overflow:hidden;
}

.profile-card::before{
    content:"";
    position:absolute;
    width:240px;height:240px;
    background:rgba(34,197,94,0.15);
    border-radius:50%;
    top:-120px;right:-120px;
    filter:blur(70px);
}

.profile-card::after{
    content:"";
    position:absolute;
    width:200px;height:200px;
    background:rgba(20,184,166,0.12);
    border-radius:50%;
    bottom:-100px;left:-100px;
    filter:blur(70px);
}

.container{
    position:relative;
    z-index:2;
}

.title{
    font-size:2rem;
    font-weight:800;
}

.subtitle{
    opacity:0.7;
    margin-bottom:25px;
}

.form-group{
    position:relative;
    margin-bottom:18px;
}

.form-control{
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.1);

    border-radius:16px;
    padding:14px 45px;

    color:inherit;
}

.dark-theme .form-control{
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.15);
    color:white;
}

.light-theme .form-control{
    background: rgba(255,255,255,0.90);
    border: 1px solid rgba(15,23,42,0.15);
    color:#0f172a;
}

.form-control:focus{
    box-shadow: 0 0 0 3px rgba(34,197,94,0.25);
    border-color:#22c55e;
}

.icon{
    position:absolute;
    left:15px;
    top:50%;
    transform:translateY(-50%);
    opacity:0.7;
}

.submit-btn{
    width:100%;
    margin-top:20px;

    border:none;
    padding:14px;

    border-radius:16px;
    font-weight:600;

    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;

    transition:0.3s ease;
}

.submit-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(34,197,94,0.3);
}


</style>
</head>

<body class="<?= $theme ?>">

<a href="admin_profile.php" class="back-btn ms-5 mt-5">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="page-wrapper">

    <div class="profile-card">


            <h1 class="title">Change Password</h1>
            <p class="subtitle">Update your admin account security</p>

            <form method="POST">

                <div class="form-group">
                    <i class="bi bi-lock icon"></i>
                    <input type="password" name="current_password" id="current_password"
                        class="form-control"
                        placeholder="Current Password"
                        required
                        autocomplete="new-password">
        <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
       style="cursor:pointer;"
       onclick="togglePassword('current_password', this)"></i>
                </div>

                <div class="form-group">
                    <i class="bi bi-key icon"></i>
                    <input type="password" name="new_password" id="new_password"
                        class="form-control"
                        placeholder="New Password"
                        required>
                    <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
       style="cursor:pointer;"
       onclick="togglePassword('current_password', this)"></i>
                        
                </div>

                <div class="form-group">
                    <i class="bi bi-shield-lock icon"></i>
                    <input type="password" name="confirm_password" id="confirm-password"
                        class="form-control"
                        placeholder="Confirm Password"
                        required>
                    <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
       style="cursor:pointer;"
       onclick="togglePassword('current_password', this)"></i>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="bi bi-check-circle me-2"></i>
                    Update Password
                </button>

            </form>

        </div>

    </div>

</div>
<script>
function togglePassword(inputId, icon){

    const input = document.getElementById(inputId);

    if(input.type === "password"){

        input.type = "text";

        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");

    }else{

        input.type = "password";

        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}
</script>


<?php include "../includes/footer.html"; ?>

</body>
</html>