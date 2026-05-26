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
                    alert('Admin password updated successfully');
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
<title>Admin Change Password</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../includes/theme.css">
<style>

body{
    min-height:100vh;
    overflow-x:hidden;
    overflow-y:auto;

    background:
        linear-gradient(rgba(16,185,129,0.20), rgba(2,6,23,0.45)),
        url(../images/welcome.png);

    background-size:cover;
    background-repeat:no-repeat;
    background-position:center;

    color:white;

    display:flex;
    justify-content:center;
    align-items:center;

    position:relative;

    animation:pageIn 0.8s ease;

    transition:
        transform 0.75s cubic-bezier(0.22, 1, 0.36, 1),
        opacity 0.75s ease;

    will-change:transform, opacity;
}

@keyframes pageIn{
    to{opacity:1; transform:translateY(0);}
}

.back-btn{
    position:fixed;
    top:20px;
    left:20px;

    border-radius:14px;
    padding:10px 18px;

    border:1px solid rgba(255,255,255,0.12);
    backdrop-filter:blur(10px);

    transition:0.3s;
    text-decoration:none;
    color:white;
    z-index:999;
}

.back-btn:hover{
    transform:translateY(-2px);
    background:rgba(34,197,94,0.15);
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
    max-width:520px;

    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.1);

    backdrop-filter:blur(18px);

    border-radius:28px;
    padding:40px;

    box-shadow:0 10px 40px rgba(0,0,0,0.35);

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

.form-group{
    position:relative;
    margin-bottom:16px;
}

.form-control{
    background:rgba(255,255,255,0.06)!important;
    border:1px solid rgba(255,255,255,0.1)!important;

    color:white!important;

    border-radius:16px;
    padding:14px 45px;

    transition:0.3s;
}

.form-control:focus{
    border-color:#22c55e!important;
    box-shadow:0 0 0 3px rgba(34,197,94,0.15);
}

.icon{
    position:absolute;
    left:16px;
    top:50%;
    transform:translateY(-50%);
    opacity:0.8;
}

.eye{
    position:absolute;
    right:16px;
    top:50%;
    transform:translateY(-50%);

    cursor:pointer;
    opacity:0.8;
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

    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;

    transition:0.3s;
}

.submit-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(34,197,94,0.35);
}
.form-control::placeholder{
    color:gray;
}

</style>
</head>

<body>

<a href="admin_profile.php" class="back-btn">
    <i class="bi bi-arrow-left"></i> Back
</a>

<div class="page-wrapper">

    <div class="profile-card">

        <div class="content">

            <h1 class="title">Admin Security</h1>
            <p class="subtitle">Change your admin password securely</p>

            <form method="POST">

                <div class="form-group">
                    <i class="bi bi-lock icon"></i>
                    <input type="password" name="current_password"
                        class="form-control"
                        placeholder="Current Password"
                        required>
                </div>

                <div class="form-group">
                    <i class="bi bi-key icon"></i>
                    <input type="password" name="new_password"
                        class="form-control"
                        placeholder="New Password"
                        required>
                </div>

                <div class="form-group">
                    <i class="bi bi-shield-lock icon"></i>
                    <input type="password" name="confirm_password"
                        class="form-control"
                        placeholder="Confirm New Password"
                        required>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Update Password
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>