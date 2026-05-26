<?php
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

            $expires = date(
                "Y-m-d H:i:s",
                strtotime("+1 hour")
            );

            $stmt = $conn->prepare("
                INSERT INTO password_resets
                (email, token, expires_at)
                VALUES (?, ?, ?)
            ");

            $stmt->bind_param(
                "sss",
                $email,
                $token,
                $expires
            );

            $stmt->execute();

            $resetlink =
            "http://localhost/communityconnect/auth/reset_password.php?token=$token";

            $subject = "Community Connect Password Reset";

            $message = "
            Hello,

            Click the link below to reset your password:

            $resetlink

            This link will expire in 1 hour.

            - Community Connect
            ";

            $headers = "From: noreply@communityconnect.com";

            mail(
                $email,
                $subject,
                $message,
                $headers
            );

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

<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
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
        linear-gradient(
            135deg,
            rgba(236,253,245,0.70),
            rgba(220,252,231,0.60)
        ),
        url(../images/welcome.png);

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;

    overflow:hidden;
    position:relative;


    animation:pageIn 0.8s ease;
}

body::before,
body::after{
    content:"";
    position:absolute;
    border-radius:50%;
    filter:blur(120px);
    z-index:0;
}

body::before{
    width:320px;
    height:320px;
    background:rgba(34,197,94,0.18);

    top:-100px;
    left:-100px;
}

body::after{
    width:340px;
    height:340px;
    background:rgba(20,184,166,0.14);

    bottom:-120px;
    right:-120px;
}

@keyframes pageIn{
    from{
        opacity:0;
        transform:translateY(20px);
        filter:blur(10px);
    }

    to{
        opacity:1;
        transform:translateY(0);
        filter:blur(0);
    }
}


.glow1,
.glow2{
    position:absolute;
    border-radius:50%;
    filter:blur(100px);
    z-index:0;
}

.glow1{
    width:340px;
    height:340px;

    background:#34d399;

    top:-100px;
    left:-80px;

    opacity:0.35;
}

.glow2{
    width:380px;
    height:380px;

    background:#10b981;

    bottom:-120px;
    right:-90px;

    opacity:0.28;
}


.card{

    width:90%;
    max-width:430px;

    padding:35px;

    border-radius:35px;

    background:rgba(255,255,255,0.10);

    backdrop-filter:blur(22px);
    -webkit-backdrop-filter:blur(22px);

    border:1px solid rgba(255,255,255,0.14);

    box-shadow:
        0 0 45px rgba(52,211,153,0.16),
        0 0 100px rgba(16,185,129,0.08);

    position:relative;
    overflow:hidden;

    z-index:2;

    animation:floating 5s ease-in-out infinite;
}


.card::before{
    content:"";
    position:absolute;

    width:200%;
    height:200%;

    top:-120%;
    left:-120%;

    background:linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,0.14),
        transparent
    );

    transform:rotate(25deg);

    animation:shine 8s linear infinite;
}

@keyframes shine{
    100%{
        top:120%;
        left:120%;
    }
}

@keyframes floating{

    0%{
        transform:translateY(0);
    }

    50%{
        transform:translateY(-10px);
    }

    100%{
        transform:translateY(0);
    }
}


h3{
    font-family:'Pacifico', cursive;
    color:black;
}


.form-control{

    height:55px;

    border-radius:16px;

    background:rgba(255,255,255,0.08);

    border:1px solid rgba(255,255,255,0.15);

    color:white !important;

    padding-left:50px;

    transition:0.3s ease;
}

.form-control::placeholder{
    color:gray;
}

.form-control:focus{

    background:rgba(255,255,255,0.10);

    border-color:#34d399;

    box-shadow:
        0 0 0 4px rgba(52,211,153,0.15);

    transform:translateY(-2px);
}

.bi{
    color:#22c55e;
    font-size:18px;
}


.btn-primary{

    height:55px;

    border:none;
    border-radius:16px;

    background:linear-gradient(
        135deg,
        #34d399,
        #22c55e
    );

    color:white;

    font-weight:700;

    box-shadow:
        0 0 25px rgba(34,197,94,0.35);

    transition:0.3s ease;
}

.btn-primary:hover{

    transform:translateY(-3px);

    box-shadow:
        0 0 45px rgba(34,197,94,0.45);
}

a{
    color:#86efac;
    text-decoration:none;
    font-weight:500;
}

a:hover{
    text-decoration:underline;
}


.alert{
    border:none;
    border-radius:14px;
}

.alert-success{
    background:rgba(34,197,94,0.16);
    color:#dcfce7;
}

.alert-danger{
    background:rgba(239,68,68,0.16);
    color:#fee2e2;
}

</style>

</head>

<body>

<div class="glow1"></div>
<div class="glow2"></div>

<div class="card">

    <h3 class="text-center mb-4">
        Forgot Password
    </h3>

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

            <i class="bi bi-envelope
                      position-absolute
                      top-50
                      start-0
                      translate-middle-y
                      ms-3">
            </i>

            <input type="email"
                   name="email"
                   class="form-control ps-5"
                   placeholder="Enter your email"
                   required>

        </div>

        <button type="submit"
                class="btn btn-primary w-100">

            Send Reset Link

        </button>

        <div class="text-center mt-3">

            <a href="login.php">
                Back to Login
            </a>

        </div>

    </form>

</div>

</body>
</html>