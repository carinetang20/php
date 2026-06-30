<?php
session_start();
include "../db.php";
require_once '../includes/form_validation.php';
require_once '../includes/registration_verification.php';

$error = "";
$user_id = (int) ($_GET['id'] ?? 0);

if ($user_id <= 0) {
    die('Invalid request.');
}

$user = getRegistrationUserSummary($conn, $user_id);

if (!$user) {
    die('User not found.');
}

if (!empty($user['password'])) {
    unset($_SESSION['pending_password_user_id'], $_SESSION['pending_verification_user_id']);
    header('Location: login.php');
    exit();
}

if ((int) ($user['email_verified'] ?? 0) !== 1) {
    $_SESSION['pending_verification_user_id'] = $user_id;
    header('Location: verify_registration.php?id=' . $user_id);
    exit();
}

if (
    !isset($_SESSION['pending_password_user_id'])
    || (int) $_SESSION['pending_password_user_id'] !== $user_id
) {
    die('Invalid or expired registration session. Please register again.');
}

if (isset($_POST['set_password'])) {
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $passwordCheck = fv_password($password);
    $confirmCheck = fv_passwordConfirm($passwordCheck['value'], $confirm);

    if ($passwordCheck['error'] !== '') {
        $error = $passwordCheck['error'];
    } elseif ($confirmCheck['error'] !== '') {
        $error = $confirmCheck['error'];
    } else {
        $hashed = password_hash($passwordCheck['value'], PASSWORD_DEFAULT);

        $update = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
        $update->bind_param('si', $hashed, $user_id);

        if ($update->execute()) {
            unset($_SESSION['pending_password_user_id'], $_SESSION['pending_verification_user_id']);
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
<link rel="stylesheet" href="../includes/form-validation.css">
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
    color:#0f172a;
    opacity: 0;
    transform: translateX(60px);
    animation: slideIn 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards;
}

@keyframes slideIn{
    from{ opacity:0; transform:translateX(60px); }
    to{ opacity:1; transform:translateX(0); }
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

.form-control::placeholder{ color:#64748b; }

.form-control:focus{
    border-color:#22c55e;
    box-shadow:
        0 0 0 3px rgba(34,197,94,0.15),
        0 8px 20px rgba(34,197,94,0.10);
    transform:translateY(-1px);
}

.btn-primary{
    height:52px;
    border:none;
    border-radius:16px;
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    font-weight:700;
    box-shadow:0 10px 25px rgba(34,197,94,0.25);
    transition:0.3s ease;
}

.btn-primary:hover{
    transform:translateY(-3px);
    box-shadow:0 15px 35px rgba(34,197,94,0.35);
}

</style>
</head>

<body>

<div class="card">
    <h3>Create Password</h3>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" data-cc-validate novalidate>
        <div class="mb-3 position-relative cc-field-wrap">
            <input type="password" id="password" name="password" class="form-control ps-5 pe-5" placeholder="Password" autocomplete="new-password" data-validate="password" data-min="6" required>
            <i class="bi bi-lock position-absolute top-50 start-0 translate-middle-y ms-3"></i>
            <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3" style="cursor:pointer" onclick="togglePassword('password', this)"></i>
        </div>

        <div class="mb-3 position-relative cc-field-wrap">
            <input type="password" id="confirm_password" name="confirm_password" class="form-control ps-5 pe-5" placeholder="Confirm Password" autocomplete="new-password" data-validate="password" data-min="6" required>
            <i class="bi bi-lock position-absolute top-50 start-0 translate-middle-y ms-3"></i>
            <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3" style="cursor:pointer" onclick="togglePassword('confirm_password', this)"></i>
        </div>

        <button type="submit" name="set_password" class="btn btn-primary w-100">
            Set Password
        </button>
    </form>
</div>

<script>
function togglePassword(inputId, icon){
    const input = document.getElementById(inputId);
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    icon.classList.toggle('bi-eye', !isHidden);
    icon.classList.toggle('bi-eye-slash', isHidden);
}
</script>
<script src="../includes/form-validation.js"></script>

</body>
</html>
