<?php
session_start();
include "../db.php";

$error = "";
$success = "";

// SUCCESS MESSAGE
if(isset($_GET['registered'])){
    $success = "Account created successfully! Please login.";
}

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {

        $error = "Please fill out all fields !";

    } else {

        $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['firstName'] . " " . $user['lastName'];
            $_SESSION['email'] = $user['email'];

            if ($user['role'] == 'admin') {
                header("Location: ../admin/admin_dashboard.php");
            } else {
                header("Location: ../user/user_dashboard.php");
            }

            exit();

        } else {

            $error = "Invalid email or password !";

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


.card{

    width:100%;
    max-width:420px;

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

    z-index:2;

    animation:floating 5s ease-in-out infinite;
}

@keyframes floating{
    0%{
        transform:translateY(0);
    }

    50%{
        transform:translateY(-8px);
    }

    100%{
        transform:translateY(0);
    }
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
    color:#0f172a;
    font-family:'Pacifico', cursive;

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

    background:linear-gradient(
        135deg,
        #22c55e,
        #14b8a6
    );

    font-weight:700;

    box-shadow:
        0 10px 25px rgba(34,197,94,0.25);

    transition:0.3s ease;

    position:relative;
    overflow:hidden;
}

.btn-primary:hover{

    transform:translateY(-3px);

    box-shadow:
        0 15px 35px rgba(34,197,94,0.35);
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


label{
    color:#334155;
    font-size:14px;
}


.toast{
    border-radius:14px;
}

</style>
</head>

<body>

<div class="card">
<?php if(!empty($success)): ?>

<div class="alert alert-success text-center">
    <?= $success ?>
</div>

<?php endif; ?>
    <h3>Login</h3>

    <form method="POST">

        <!-- EMAIL -->
        <div class="mb-3 position-relative">

            <input type="email"
                   name="email"
                   class="form-control ps-5"
                   placeholder="Email" required>

            <i class="bi bi-envelope position-absolute top-50 start-0 translate-middle-y ms-3"></i>

        </div>

        <!-- PASSWORD -->
        <div class="mb-3 position-relative">

            <input type="password"
                   id="password"
                   name="password"
                   class="form-control ps-5 pe-5"
                   placeholder="Password" required
                   autocomplete="new-password">

            <i class="bi bi-lock position-absolute top-50 start-0 translate-middle-y ms-3"></i>

            <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
               style="cursor:pointer;color:#16a34a;"
               onclick="togglePassword(event)"></i>

        </div>

        <!-- REMEMBER -->
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <input type="checkbox" name="rememberme">
                <label>Remember Me</label>
            </div>

            <a href="forgot_password.php">
                Forgot password?
            </a>

        </div>

        <!-- BUTTON -->
        <button type="submit" name="login" class="btn btn-primary w-100">
            Login
        </button>

        <p class="text-center mt-3">
            Don't have an account?
            <a href="register.php">Register</a>
        </p>

    </form>

</div>

<!-- TOAST -->
<?php if(!empty($error)): ?>

<div class="toast-container position-fixed top-0 end-0 p-3">

    <div class="toast show align-items-center text-bg-danger border-0 shadow">

        <div class="d-flex">

            <div class="toast-body">
                <?= $error ?>
            </div>

            <button type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"></button>

        </div>

    </div>

</div>

<?php endif; ?>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function(){

    var toastEl = document.querySelector('.toast');

    if(toastEl){

        var toast = new bootstrap.Toast(toastEl,{
            delay:3000
        });

        toast.show();
    }
});
</script>

</body>
</html>

<?php include("../includes/footer.html"); ?>