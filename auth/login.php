<?php
session_start();
include "../db.php";
require_once '../includes/form_validation.php';
require_once '../includes/registration_verification.php';

$error = "";
$success = "";

if(isset($_GET['registered'])){
    $success = "Account created successfully! Please login.";
}

if(isset($_GET['reset']) && $_GET['reset'] === 'success'){
    $success = "Password updated successfully! Please login.";
}

if(isset($_GET['msg']) && $_GET['msg'] === 'session_expired'){
    $error = "Your session expired after a database update. Please sign in again.";
}

if(isset($_POST['login'])){

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $emailCheck = fv_email($email);

    if($email === '' || $password === ''){
        $error = "Please fill out all fields!";
    } elseif ($emailCheck['error'] !== '') {
        $error = $emailCheck['error'];
    } else {
        $email = $emailCheck['value'];

        $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s",$email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if($user && password_verify($password,$user['password'])){

            if (($user['role'] ?? '') !== 'admin' && (int) ($user['email_verified'] ?? 0) !== 1) {
                $_SESSION['pending_verification_user_id'] = (int) $user['id'];
                $error = 'Please verify your email before logging in. '
                    . '<a href="verify_registration.php?id=' . (int) $user['id'] . '">Enter verification code</a>';
            } else {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['firstName']." ".$user['lastName'];
            $_SESSION['email'] = $user['email'];

            if($user['role'] == 'admin'){
                header("Location: ../admin/admin_dashboard.php");
            }else{
                header("Location: ../user/user_dashboard.php");
            }

            exit();

            }

        }else{

            $error = "Invalid email or password!";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login - Community Connect</title>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../includes/form-validation.css">

<style>

:root{
    --primary:#22c55e;
    --secondary:#14b8a6;
    --dark:#0f172a;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{

    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    background:
    linear-gradient(
        135deg,
        rgba(236,253,245,0.70),
        rgba(220,252,231,0.60)
    ),
    url('../images/welcome.png');

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;

    padding:20px;
    opacity: 1;
    transition: opacity 0.4s ease;
}
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.main-wrapper{

    width:1200px;
    max-width:100%;

    display:grid;
    grid-template-columns:1fr 1fr;

    background: rgba(255,255,255,0.18);
    backdrop-filter: blur(28px);
    -webkit-backdrop-filter: blur(28px);

    border-radius:35px;

    overflow:hidden;

    position:relative;

    border: 1px solid rgba(255,255,255,0.35);

    box-shadow:
        0 25px 70px rgba(0,0,0,0.10),
        inset 0 1px 0 rgba(255,255,255,0.4),
        0 0 35px rgba(34,197,94,0.18);

    animation: floatGlass 6s ease-in-out infinite;
}

.main-wrapper::after{
    content:"";
    position:absolute;
    inset:0;

    border-radius:35px;

    background: radial-gradient(
        circle at top left,
        rgba(34,197,94,0.20),
        transparent 60%
    );

    pointer-events:none;
    opacity:0.6;
}

@keyframes floatGlass{
    0%{ transform: translateY(0px); }
    50%{ transform: translateY(-8px); }
    100%{ transform: translateY(0px); }
}

.left-panel{

    background:
    linear-gradient(
    135deg,
    #22c55e,
    #14b8a6);

    color:white;

    padding:70px 60px;

    position:relative;

    display:flex;
    flex-direction:column;
    justify-content:center;
}

.left-panel::before{

    content:'';

    position:absolute;

    width:320px;
    height:320px;

    border-radius:50%;

    background:rgba(255,255,255,.1);

    top:-120px;
    right:-120px;
}

.brand{

    font-size:3rem;
    font-weight:700;
    margin-bottom:15px;
    font-family:'Outfit', sans-serif; 

}

.tagline{

    font-size:1.1rem;
    opacity:.95;
    margin-bottom:50px;
}

.feature{

    display:flex;
    align-items:center;
    gap:15px;

    margin-bottom:25px;
}

.feature i{
    font-size:1.3rem;
}


.form-section{
    padding:60px;
}

.form-title{

    font-size:2rem;
    font-weight:700;
        font-family:'Outfit', sans-serif; 
    color:#0f172a;
}

.form-subtitle{

    color:#64748b;
    margin-bottom:30px;
}

.input-group-custom{
    position:relative;
    margin-bottom:20px;
}

.form-control{

    height:58px;

    border:none;

    border-radius:16px;
    border: 1px solid #22c55e;

    background:transparent;

    box-shadow:
    0 5px 15px rgba(0,0,0,.05);

    transition:.3s;
    color:black;

    padding-left:50px;
}

.form-control:focus{

    box-shadow:
    0 0 0 4px rgba(34,197,94,.15);

    transform:translateY(-2px);
}

.input-icon{

    position:absolute;

    left:18px;
    top:50%;

    transform:translateY(-50%);

    color:#22c55e;

    z-index:5;
}

.toggle-password{

    position:absolute;

    right:18px;
    top:50%;

    transform:translateY(-50%);

    cursor:pointer;

color: #22c55e;
}

.btn-login{

    width:100%;
    height:60px;

    border:none;

    border-radius:18px;

    background:
    linear-gradient(
    135deg,
    #22c55e,
    #14b8a6);

    color:white;

    font-weight:700;

    transition:.3s;
}

.btn-login:hover{

    transform:translateY(-3px);

    box-shadow:
    0 15px 30px rgba(34,197,94,.3);
}

.login-link{

    text-align:center;
    margin-top:20px;
}

.login-link a{

    color:#22c55e;
    text-decoration:none;
    font-weight:600;
}

.login-link a:hover{
    text-decoration:underline;
}

.alert{
    border-radius:14px;
}

.remember-row{

    display:flex;
    justify-content:space-between;
    align-items:center;

    margin-bottom:25px;
}

.remember-row a{

    color:#22c55e;
    text-decoration:none;
    font-weight:500;
}

.remember-row a:hover{
    text-decoration:underline;
}


@media(max-width:992px){

    .main-wrapper{
        grid-template-columns:1fr;
    }

    .left-panel{
        display:none;
    }

    .form-section{
        padding:30px;
    }
}

</style>
</head>
<body>

<div class="main-wrapper">


    <div class="left-panel">

        <div class="brand">
            Community Connect
        </div>

        <div class="tagline">
            Building stronger communities through
            volunteering, events and meaningful engagement.
        </div>

        <div class="feature">
            <i class="bi bi-calendar-event"></i>
            Community Events
        </div>

        <div class="feature">
            <i class="bi bi-people"></i>
            Volunteer Activities
        </div>

        <div class="feature">
            <i class="bi bi-heart"></i>
            Charity & Donations
        </div>

        <div class="feature">
            <i class="bi bi-tree"></i>
            Environmental Programs
        </div>

    </div>


    <div class="form-section">

        <div class="form-title">
            Welcome Back
        </div>

        <div class="form-subtitle">
            Login to continue your Community Connect journey.
        </div>

        <?php if(!empty($success)): ?>
            <div class="alert alert-success">
                <?= $success ?>
            </div>
        <?php endif; ?>

        <?php if(!empty($error)): ?>
            <div class="alert alert-danger">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" data-cc-validate novalidate>

            <div class="input-group-custom cc-field-wrap">

                <i class="bi bi-envelope input-icon"></i>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Email Address"
                    data-validate="email"
                    required>

            </div>

            <div class="input-group-custom cc-field-wrap">

                <i class="bi bi-lock input-icon"></i>

                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control pe-5"
                    placeholder="Password"
                    autocomplete="new-password"
                    data-validate="password"
                    data-min="1"
                    required>

                <i class="bi bi-eye toggle-password"
                   onclick="togglePassword(event)">
                </i>

            </div>

            <div class="remember-row">

                <div>
                    <input type="checkbox" name="rememberme">
                    Remember Me
                </div>

                <a href="forgot_password.php">
                    Forgot Password?
                </a>

            </div>

            <button
                type="submit"
                name="login"
                class="btn-login">

                Login
                <i class="bi bi-arrow-right-circle ms-2"></i>

            </button>

            <div class="login-link">

                Don't have an account?

                <a href="register.php" id="registerLink">
                    Register
                </a>

            </div>

        </form>

    </div>

</div>
<script>
document.getElementById('registerLink').addEventListener('click', function(e) {
    e.preventDefault();

    document.body.classList.add('fade-out');

    setTimeout(() => {
        window.location.href = this.href;
    }, 400);
});
</script>
<script>

function togglePassword(event){

    const input = document.getElementById("password");
    const icon = event.currentTarget;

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
<script src="../includes/form-validation.js"></script>

</body>
</html>