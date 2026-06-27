<?php
session_start();
include "../db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);

    if (empty($email)) {

        $error = "Please enter your email.";

    } else {

        $check = $conn->prepare("SELECT * FROM users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();

        $result = $check->get_result();

        if ($result->num_rows > 0) {

            $token = bin2hex(random_bytes(32));

            $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

            $stmt = $conn->prepare("
                INSERT INTO password_resets
                (email, token, expires_at)
                VALUES (?, ?, ?)
            ");

            $stmt->bind_param("sss", $email, $token, $expires);
            $stmt->execute();

            $resetlink = BASE_URL . '/auth/reset_password.php?token=' . urlencode($token);

            $subject = "Community Connect Password Reset";

            $message = "
            Hello,

            Click the link below to reset your password:

            $resetlink

            This link will expire in 1 hour.

            - Community Connect
            ";

            $headers = "From: noreply@communityconnect.com";

            mail($email, $subject, $message, $headers);

            $success = "Password reset link sent successfully.";

        } else {
            $error = "Email not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Forgot Password | Community Connect</title>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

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
        linear-gradient(135deg, rgba(236,253,245,0.70), rgba(220,252,231,0.60)),
        url(../images/welcome.png);

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;

    overflow:hidden;
    position:relative;
}

.glow1,
.glow2{
    position:absolute;
    border-radius:50%;
    filter:blur(120px);
    z-index:0;
}

.glow1{
    width:360px;
    height:360px;
    background:#34d399;
    top:-120px;
    left:-100px;
    opacity:0.35;
}

.glow2{
    width:420px;
    height:420px;
    background:#10b981;
    bottom:-140px;
    right:-120px;
    opacity:0.28;
}

.card{

    width:90%;
    max-width:430px;
    padding:38px;

    border-radius:40px;

    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(28px);
    -webkit-backdrop-filter:blur(28px);

    border:1px solid rgba(255,255,255,0.22);

    position:relative;
    overflow:hidden;
    z-index:2;

    box-shadow:
        0 0 25px rgba(52,211,153,0.25),
        0 0 70px rgba(16,185,129,0.18),
        inset 0 0 25px rgba(255,255,255,0.08);

    animation:float 6s ease-in-out infinite;
}

.card::before{
    content:"";
    position:absolute;
    top:-120%;
    left:-120%;
    width:250%;
    height:250%;

    background:linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,0.18),
        transparent
    );

    transform:rotate(25deg);
    animation:shine 7s linear infinite;
}

.card::after{
    content:"";
    position:absolute;
    inset:0;
    border-radius:40px;
    box-shadow:
        inset 0 0 40px rgba(34,197,94,0.12),
        inset 0 0 80px rgba(20,184,166,0.08);
    pointer-events:none;
}

@keyframes shine{
    100%{
        top:120%;
        left:120%;
    }
}

@keyframes float{
    0%,100%{ transform:translateY(0); }
    50%{ transform:translateY(-10px); }
}

h3{
    font-family:'Outfit', sans-serif;
    color:black;
    text-shadow:0 0 10px rgba(52,211,153,0.5);
}

.form-control{

    height:55px;
    border-radius:16px;
    

    background:rgba(255,255,255,0.07);
    border:1px solid #22c55e;

    color:transparent;

    padding-left:50px;
    transition:0.3s ease;

    backdrop-filter:blur(10px);
}

.form-control::placeholder{
    color:gray;
}

.form-control:focus{

    border-color:#34d399;

    box-shadow:
        0 0 0 4px rgba(52,211,153,0.18),
        0 0 20px rgba(34,197,94,0.25);

    transform:translateY(-2px);
}


.bi{
    color:#22c55e;
    font-size:18px;
}

.btn-primary{

    height:55px;
    border-radius:16px;
    border:none;

    background:linear-gradient(135deg,#34d399,#22c55e);

    font-weight:700;
    color:white;

    box-shadow:
        0 0 25px rgba(34,197,94,0.35);

    transition:0.3s ease;
}

.btn-primary:hover{
    transform:translateY(-3px);
    box-shadow:
        0 0 45px rgba(34,197,94,0.5);
}

.alert{
    border:none;
    border-radius:14px;
    backdrop-filter:blur(10px);
}

.alert-success{
    background:rgba(34,197,94,0.15);
    color:#dcfce7;
}

.alert-danger{
    background:rgba(239,68,68,0.15);
    color:#fee2e2;
}

a{
    color:#22c55e;
    text-decoration:none;
}

a:hover{
    text-decoration:underline;
}

.back-btn{
    width:50px;
    height:50px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:16px;
    text-decoration:none;
    font-size:1.2rem;
    transition:0.3s ease;
    position:fixed;
    top:24px;
    left:24px;
    z-index:10;
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(34,197,94,0.25);
    color:white;
}

.back-btn:hover{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
}

</style>

</head>

<body>

<a href="login.php" class="back-btn">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="glow1"></div>
<div class="glow2"></div>

<div class="card">

    <h3 class="text-center mb-4">Forgot Password</h3>

    <?php if($success): ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?= $success ?>
        </div>
    <?php endif; ?>

    <?php if($error): ?>
        <div class="alert alert-danger">
            <i class="bi bi-x-circle-fill me-2"></i>
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3 position-relative">

            <i class="bi bi-envelope position-absolute top-50 start-0 translate-middle-y ms-3"></i>

            <input type="email"
                   name="email"
                   class="form-control ps-5"
                   placeholder="Enter your email"
                   required>

        </div>

        <button type="submit" class="btn btn-primary w-100">
            Send Reset Link
        </button>

    </form>

</div>

</body>
</html>