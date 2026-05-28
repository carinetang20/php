<?php
session_start();
include "../db.php";
include "../includes/theme.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

if($_SERVER['REQUEST_METHOD'] == "POST"){

    $currentPassword = trim($_POST['current_password']);
    $newPassword = trim($_POST['new_password']);
    $confirmPassword = trim($_POST['confirm_password']);

    if($newPassword !== $confirmPassword){
        echo "<script>alert('New passwords do not match');</script>";
    } else {

        $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if($user && password_verify($currentPassword, $user['password'])){

            $hashed = password_hash($newPassword, PASSWORD_DEFAULT);

            $update = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $update->bind_param("si", $hashed, $user_id);

            if($update->execute()){
                echo "<script>
                    alert('Password updated successfully');
                    window.location.href='user_profile.php';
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

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../includes/theme.css">

<style>


body{
    animation:pageIn 0.7s ease;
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

.page-wrapper{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px 20px;
}



.profile-card{
    width:100%;
    max-width:500px;
    border-radius:28px;
    padding:40px;
    backdrop-filter:blur(18px);
    position:relative;
    overflow:hidden;
}

body.dark-theme .profile-card{
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.10);
    box-shadow:0 10px 40px rgba(0,0,0,0.35);
}

body.light-theme .profile-card{
    background:rgba(255,255,255,0.80);
    border:1px solid rgba(15,23,42,0.12);
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.profile-card::before,
.profile-card::after{
    content:"";
    position:absolute;
    width:200px;
    height:200px;
    border-radius:50%;
    filter:blur(60px);
    z-index:0;
}

.profile-card::before{
    top:-80px;
    right:-80px;
    background:rgba(34,197,94,0.18);
}

.profile-card::after{
    bottom:-80px;
    left:-80px;
    background:rgba(59,130,246,0.18);
}



.content{
    position:relative;
    z-index:2;
}

.title{
    font-size:2rem;
    font-weight:700;
}

.subtitle{
    margin-bottom:25px;
    opacity:0.8;
}


.form-group{
    margin-bottom:16px;
    position:relative;
}

.form-control{
    border-radius:16px;
    padding:14px 45px;
}

body.dark-theme .form-control{
    background:rgba(255,255,255,0.10);
    border:1px solid rgba(255,255,255,0.15);
    color:white;
}

body.light-theme .form-control{
    background:rgba(255,255,255,0.95);
    border:1px solid rgba(15,23,42,0.15);
    color:#0f172a;
}

body.dark-theme .form-control::placeholder{
    color:rgba(255,255,255,0.5);
}

body.light-theme .form-control::placeholder{
    color:rgba(15,23,42,0.5);
}

.form-control:focus{
    border-color:#22c55e;
    box-shadow:0 0 0 3px rgba(34,197,94,0.15);
}

.icon{
    position:absolute;
    left:16px;
    top:50%;
    transform:translateY(-50%);
    opacity:0.85;
}



.submit-btn{
    width:100%;
    margin-top:20px;
    border:none;
    padding:14px;
    border-radius:16px;
    font-weight:600;
    color:white;
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    transition:0.3s;
}

.submit-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(34,197,94,0.35);
}


@keyframes pageIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

</style>
</head>

<body class="<?= htmlspecialchars($theme) ?>-theme">
<a href="user_profile.php" class="back-btn ms-5 mt-5">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="page-wrapper">

<div class="profile-card">

<div class="content">

<h1 class="title">Change Password</h1>
<p class="subtitle">Update your account security</p>

<form method="POST">

<div class="form-group">
    <i class="bi bi-lock icon"></i>
    <input type="password" name="current_password" id="current_password" class="form-control" placeholder="Current Password" autocomplete="new-password" required>
        <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
       style="cursor:pointer;"
       onclick="togglePassword('current_password', this)"></i>

</div>

<div class="form-group">
    <i class="bi bi-key icon"></i>
    <input type="password" name="new_password" id="new_password" class="form-control" placeholder="New Password">
    <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
       style="cursor:pointer;"
       onclick="togglePassword('new_password', this)"></i>
</div>

<div class="form-group">
    <i class="bi bi-shield-lock icon"></i>
    <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>
    <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
       style="cursor:pointer;"
       onclick="togglePassword('confirm_password', this)"></i>
</div>

<button type="submit" class="submit-btn">
    Update Password
</button>

</form>

</div>

</div>

</div>
<script src="../includes/theme-toggle.js"></script>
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
<?php
include "../includes/footer.html";
?>
</body>
</html>