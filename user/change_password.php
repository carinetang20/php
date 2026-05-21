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
    display:flex;
    justify-content:center;
    align-items:center;

    background:
        radial-gradient(circle at top left, rgba(56,189,248,0.15), transparent 35%),
        radial-gradient(circle at bottom right, rgba(168,85,246,0.15), transparent 35%),
        #020617;

    overflow:hidden;

    animation: pageIn 0.8s ease;
}

@keyframes pageIn{
    from{opacity:0; transform:translateY(20px); filter:blur(12px);}
    to{opacity:1; transform:translateY(0); filter:blur(0);}
}

body::before{
    content:"";
    position:absolute;
    width:400px;
    height:400px;
    background:rgba(56,189,248,0.14);
    border-radius:50%;
    filter:blur(120px);
    top:-120px;
    left:-120px;
}

body::after{
    content:"";
    position:absolute;
    width:380px;
    height:380px;
    background:rgba(168,85,246,0.14);
    border-radius:50%;
    filter:blur(120px);
    bottom:-120px;
    right:-120px;
}


.card{
    width:420px;
    border-radius:32px;

    background: rgba(255,255,255,0.045);
    backdrop-filter: blur(28px);
    -webkit-backdrop-filter: blur(28px);

    border:1px solid rgba(255,255,255,0.10);

    box-shadow:
        0 18px 60px rgba(0,0,0,0.55),
        inset 0 1px 1px rgba(255,255,255,0.08),
        inset 0 -1px 1px rgba(255,255,255,0.03);

    padding:32px;
    position:relative;
    overflow:hidden;

    animation: floatCard 5s ease-in-out infinite;
}


@keyframes floatCard{
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(-6px);}
}


.card::before{
    content:"";
    position:absolute;
    width:220%;
    height:220%;
    background:linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,0.08),
        transparent
    );
    transform:rotate(25deg);
    top:-140%;
    left:-140%;
    animation:shine 8s linear infinite;
}

@keyframes shine{
    100%{
        top:140%;
        left:140%;
    }
}

h3{
    color:white;
    text-align:center;
    font-weight:600;
    margin-bottom:22px;
    letter-spacing:0.5px;
}


.form-control{
    height:58px;
    border-radius:18px;

    background:rgba(255,255,255,0.05) !important;
    border:1px solid rgba(255,255,255,0.08);

    color:white !important;

    padding-left:48px;
    padding-right:45px;

    backdrop-filter: blur(10px);

    transition:0.3s ease;
}

.form-control:focus{
    background:rgba(255,255,255,0.07) !important;

    border-color:rgba(56,189,248,0.7);

    box-shadow:
        0 0 0 4px rgba(56,189,248,0.15),
        0 0 18px rgba(56,189,248,0.18);

    transform:translateY(-1px);
}

.back-btn{
    border-radius:14px;
    padding:10px 18px;

    backdrop-filter:blur(10px);

    border:1px solid rgba(255,255,255,0.12);

    transition:0.25s;
}

.back-btn:hover{
    transform:translateY(-2px);
}

.icon{
    position:absolute;
    left:16px;
    top:50%;
    transform:translateY(-50%);
    color:white;
    opacity:0.9;
}


.eye{
    position:absolute;
    right:16px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    color:white;
    opacity:0.85;
    transition:0.2s;
}

.eye:hover{
    opacity:1;
    color:#38bdf8;
}


.btn-primary{
    height:55px;
    border-radius:18px;
    border:none;

    background:linear-gradient(135deg,
        rgba(56,189,248,0.95),
        rgba(168,85,246,0.95)
    );

    box-shadow:0 10px 25px rgba(56,189,248,0.25);

    transition:0.3s ease;
}

.btn-primary:hover{
    transform:translateY(-2px);
    box-shadow:0 15px 30px rgba(56,189,248,0.35);
}

.btn-primary:active{
    transform:scale(0.98);
}


.btn-primary::before{
    content:"";
    position:absolute;
    top:0;
    left:-100%;
    width:100%;
    height:100%;

    background:linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,0.35),
        transparent
    );

    transition:0.6s;
}

.btn-primary:hover::before{
    left:100%;
}

.form-group{
    margin-bottom:16px;
}
.back-btn{ border-radius:14px; padding:10px 18px; backdrop-filter:blur(10px); border:1px solid rgba(255,255,255,0.12); transition:0.25s; } .back-btn:hover{ transform:translateY(-2px); }
.form-control::placeholder{
    color:gray;

}
</style>
</head>

<body>

<div class="card">
    

<h3>Change Password</h3>


<form method="POST">

<div class="form-group position-relative">
    <i class="bi bi-lock icon"></i>
    <input type="password" name="current_password" id="current_password" autocomplete="off" 
        class="form-control" placeholder="Current Password" required>

    <i class="bi bi-eye eye" onclick="toggle('current_password', this)"></i>
</div>


<div class="form-group position-relative">
    <i class="bi bi-key icon"></i>
    <input type="password" name="new_password" id="new_password"
        class="form-control" placeholder="New Password" required>

    <i class="bi bi-eye eye" onclick="toggle('new_password', this)"></i>
</div>


<div class="form-group position-relative">
    <i class="bi bi-shield-lock icon"></i>
    <input type="password" name="confirm_password" id="confirm_password"
        class="form-control" placeholder="Confirm Password" required>

    <i class="bi bi-eye eye" onclick="toggle('confirm_password', this)"></i>
</div>

<button class="btn btn-primary w-100 mt-2">
    Update Password
</button>

</form>

</div>

<script>
function toggle(id, icon){
    const input = document.getElementById(id);

    if(input.type === "password"){
        input.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    } else {
        input.type = "password";
        icon.classList.add("bi-eye");
        icon.classList.remove("bi-eye-slash");
    }
}
</script>

</body>
</html>