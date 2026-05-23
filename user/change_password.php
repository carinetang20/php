<?php
session_start();
include "../db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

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
                    window.location.href='profile.php';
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

<style>

body{
    min-height:100vh;

    background:
    radial-gradient(circle at top left, rgba(34,197,94,0.18), transparent 30%),
    radial-gradient(circle at bottom right, rgba(59,130,246,0.18), transparent 30%),
    linear-gradient(135deg, #020617, #0f172a, #111827);

    color:white;
    overflow-x:hidden;

    opacity:0;
    transform:translateY(15px);
    animation:pageIn 0.7s ease forwards;

    font-family:"Segoe UI", sans-serif;
}

@keyframes pageIn{
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.back-btn{
    position:fixed;
    top:20px;
    left:20px;

    border-radius:14px;
    padding:10px 18px;

    backdrop-filter:blur(10px);
    border:1px solid rgba(255,255,255,0.12);

    transition:0.25s;
    z-index:999;
}

.back-btn:hover{
    transform:translateY(-2px);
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

    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.1);
    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    border-radius:28px;
    padding:40px;

    box-shadow:
    0 10px 40px rgba(0,0,0,0.35),
    inset 0 1px 0 rgba(255,255,255,0.06);

    position:relative;
    overflow:hidden;
}

.profile-card::before{
    content:"";
    position:absolute;
    width:240px;
    height:240px;
    background:rgba(34,197,94,0.18);
    border-radius:50%;
    top:-100px;
    right:-100px;
    filter:blur(60px);
}

.profile-card::after{
    content:"";
    position:absolute;
    width:200px;
    height:200px;
    background:rgba(59,130,246,0.18);
    border-radius:50%;
    bottom:-90px;
    left:-90px;
    filter:blur(60px);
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
    color:#94a3b8;
    margin-top:6px;
    margin-bottom:25px;
}
.back-btn{
    border-radius:14px;
    padding:10px 18px;
    border:1px solid rgba(255,255,255,0.12);
    backdrop-filter:blur(10px);
}
.back-btn:hover{
background: linear-gradient(135deg, #f8fafc, #86efac, #5eead4);
    transform:translateY(-2px);
    border-color:rgba(34,197,94,0.5);
}
.form-control{
    background:rgba(255,255,255,0.06) !important;
    border:1px solid rgba(255,255,255,0.1) !important;
    color:white !important;
    border-radius:16px;
    padding:14px 45px 14px 45px;
}

.form-control:focus{
    border-color:#22c55e !important;
    box-shadow:0 0 0 3px rgba(34,197,94,0.15);
}
.form-control::placeholder{
    color:gray;
}
.icon{
    position:absolute;
    left:16px;
    top:50%;
    transform:translateY(-50%);
    opacity:0.85;
}

.eye{
    position:absolute;
    right:16px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
}

.eye:hover{
    color:#22c55e;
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

.form-group{
    margin-bottom:16px;
    position:relative;
}

</style>
</head>

<body>

<a href="settings.php" class="btn btn-outline-light back-btn mt-5 ms-5">
    <i class="bi bi-arrow-left"></i> Back
</a>

<div class="page-wrapper">

<div class="profile-card">

<div class="content">

<h1 class="title">Change Password</h1>
<p class="subtitle">Update your account security</p>

<form method="POST">

<div class="form-group">
    <i class="bi bi-lock icon"></i>
    <input type="password" name="current_password" class="form-control" placeholder="Current Password" required>
</div>

<div class="form-group">
    <i class="bi bi-key icon"></i>
    <input type="password" name="new_password" class="form-control" placeholder="New Password" required>
</div>

<div class="form-group">
    <i class="bi bi-shield-lock icon"></i>
    <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>
</div>

<button type="submit" class="submit-btn">
    <i class="bi bi-check-circle-fill me-2"></i>
    Update Password
</button>

</form>

</div>

</div>

</div>

<script>
function toggle(id, icon){
    const input = document.getElementById(id);

    if(input.type === "password"){
        input.type = "text";
        icon.classList.replace("bi-eye", "bi-eye-slash");
    } else {
        input.type = "password";
        icon.classList.replace("bi-eye-slash", "bi-eye");
    }
}
</script>

</body>
</html>