<?php
session_start();
include "../db.php";

$error = "";
$user_id = (int) ($_GET['id'] ?? 0);

if ($user_id <= 0) {
    die('Invalid request.');
}

if (
    !isset($_SESSION['pending_password_user_id'])
    || (int) $_SESSION['pending_password_user_id'] !== $user_id
) {
    die('Invalid or expired registration session. Please register again.');
}

$stmt = $conn->prepare('SELECT id, password FROM users WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    die('User not found.');
}

if (!empty($user['password'])) {
    unset($_SESSION['pending_password_user_id']);
    header('Location: login.php');
    exit();
}

if (isset($_POST['set_password'])) {

    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm_password'] ?? '');

    if (empty($password) || empty($confirm)) {
        $error = 'Please fill in all fields!';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match!';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters!';
    } else {

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $update = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
        $update->bind_param('si', $hashed, $user_id);

        if ($update->execute()) {
            unset($_SESSION['pending_password_user_id']);
            header('Location: login.php?registered=1');
            exit();
        }

        $error = 'Failed to set password.';
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Create Password</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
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

    position:relative;
    overflow:hidden;
    transition: transform 0.8s cubic-bezier(0.22,1,0.36,1),
            opacity 0.8s cubic-bezier(0.22,1,0.36,1),
            filter 0.8s ease;
    animation:pageIn 0.8s ease;
    color:#0f172a;
    opacity: 0;
    transform: translateX(60px);
    animation: slideIn 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards;
}
.page-in{
    animation: slideIn 0.8s cubic-bezier(0.22,1,0.36,1) forwards;
}

@keyframes slideIn{
    from{
        opacity:0;
        transform:translateX(60px);
    }
    to{
        opacity:1;
        transform:translateX(0);
    }
}

.page-out{
    transform: translate3d(120%,0,0);
    opacity:0;
    filter:blur(6px);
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



.card{
    width:100%;
    max-width:560px;

    padding:40px 30px;

    border-radius:34px;

    background:rgba(255,255,255,0.55);

    backdrop-filter:blur(26px) saturate(180%);
    -webkit-backdrop-filter:blur(26px) saturate(180%);

    border:1px solid rgba(34,197,94,0.18);

    box-shadow:
        0 20px 60px rgba(0,0,0,0.12),
        0 0 0 1px rgba(255,255,255,0.25);

    position:relative;
    overflow:hidden;

    animation:floating 5s ease-in-out infinite;
}

@keyframes floating{
    0%{ transform:translateY(0); }
    50%{ transform:translateY(-8px); }
    100%{ transform:translateY(0); }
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
        rgba(255,255,255,0.35),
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


h3{
    
    text-align:center;
    margin-bottom:25px;
    font-family:'Outfit', sans-serif;

    color:#0f172a;
}


.form-control{
    height:52px;

    border-radius:16px;

    background:rgba(255,255,255,0.7) !important;

    border:1px solid rgba(34,197,94,0.25);

    color:#0f172a !important;

    padding-left:45px;

    transition:0.3s ease;
}

.form-control::placeholder{
    color:#64748b;
}

.form-control:focus{
    border-color:#22c55e;
    box-shadow:
        0 0 0 3px rgba(34,197,94,0.15),
        0 8px 20px rgba(34,197,94,0.10);

    transform:translateY(-1px);
}

.form-floating i{
    color:#16a34a;
}


.btn-primary{
    height:52px;

    border:none;
    border-radius:16px;

    background:linear-gradient(135deg,#22c55e,#14b8a6);

    font-weight:700;

    box-shadow:0 10px 25px rgba(34,197,94,0.25);

    transition:0.3s ease;

    position:relative;
    overflow:hidden;
}

.btn-primary:hover{
    transform:translateY(-3px);
    box-shadow:0 15px 35px rgba(34,197,94,0.35);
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

    transition:0.5s;
}

.btn-primary:hover::before{
    left:100%;
}


a{
    color:#22c55e;
    font-weight:500;
    text-decoration:none;
}

a:hover{
    text-decoration:underline;
}


.toast{
    border-radius:14px;
}

</style>
</head>

<body>

<div class="card">

    <h3>Create Password</h3>
    <?php if(!empty($error)): ?>
    <div class="alert alert-danger">
        <?= $error ?>
    </div>
<?php endif; ?>

    <form method="POST">
        <!-- PASSWORD -->
                <div class="mb-3 position-relative">
                    <input type="password" id="password" name="password" class="form-control ps-5 pe-5" placeholder="Password"  autocomplete="new-password" required>

                    <i class="bi bi-lock position-absolute top-50 start-0 translate-middle-y ms-3"></i>

                    <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
                    style="cursor:pointer"
                    onclick="togglePassword()"></i>
                </div>
        <!-- Confirm Password -->
        <div class="mb-3 position-relative">
            <i class="bi bi-lock position-absolute top-50 start-0 translate-middle-y ms-3"></i>
            <input type="password" name="confirm_password"
                   class="form-control ps-5"
                   placeholder="Confirm Password" required>
            <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
                    style="cursor:pointer"
                    onclick="togglePassword()"></i>
        </div>
        <button type="submit" name="set_password" class="btn btn-primary w-100">
            Set Password
        </button>
        

<script>
function togglePassword(){
    const input = document.getElementById("password");
    input.type = input.type === "password" ? "text" : "password";
}
</script>
<script>
window.addEventListener("load", () => {
    document.body.classList.add("page-in");
});
</script>
</body>
</html>


