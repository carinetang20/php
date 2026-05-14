<?php
session_start();

include "../db.php";


if (isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    $error = null;
    if ($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        
        if($user['role'] == 'admin'){
            header("Location:../admin/adminDashboard.php");    
        }else{
            header("Location:../user/dashboard.php");
        }
        exit();
        
    }else if (empty($email) || empty($password)) {
        $error = "Please fill out all fields !";
    }else{
        $error = "Invalid email or password !";
    }
    
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body{
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: white;
        }
        label,h3,p{
            color:white;
        }


.card {
    border-radius: 16px;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.1);
}


.form-control {
    background: rgba(255,255,255,0.08);
    border: none;
    color: white;
}

.form-control:focus {
    background: rgba(255,255,255,0.1);
    color: white;
    box-shadow: 0 0 0 2px #38bdf8;
}


.form-floating i {
    pointer-events: none;
    
}


.btn-primary {
    background: #38bdf8;
    border: none;
    transition: 0.3s;
}

.btn-primary:hover {
    background: #0ea5e9;
    transform: translateY(-2px);
}


a {
    color: #38bdf8;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
.form-control::placeholder {
    color: #e2e8f0 !important; 
    opacity: 0.5;
}

      
    </style>
</head>

<body class="d-flex flex-column min-vh-100 bg-dark ">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="card p-4 shadow">

                <h3 class="text-center mb-3">Login</h3>

                <form method="POST">

                    <!-- EMAIL -->
                    <div class="form-floating mb-3 position-relative">
                        <input type="text" class="form-control ps-5" id="email" name="email" placeholder="Email">
                        <i class="bi bi-envelope position-absolute top-50 start-0 translate-middle-y ms-3 text-white"></i>
                    </div>

                    <!-- PASSWORD -->
                    <div class="form-floating mb-3 position-relative">
                        <input type="password" class="form-control ps-5 pe-5" id="password" name="password" placeholder="Password" autocomplete="new-password">
                    <!-- lock icon -->
                        <i class="bi bi-lock position-absolute top-50 start-0 translate-middle-y ms-3 text-white"></i>

                        <!-- eye toggle -->
                        <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3 text-white"
                           style="cursor:pointer;z-index:9999;pointer-events:auto;"
                           onclick="togglePassword(event)"></i>
                    </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <input type="checkbox" name="rememberme">
                        <label>Remember Me</label>
                </div>
                <p class="mb-0">
                    <a href="forgot_password.php">Forgot password?</a>
                    
                </p>
                </div>

                <!-- BUTTON -->
                <button type="submit" name="login" class="btn btn-primary w-100">
                    Login

                    </button>

                    <p class="mt-3 text-center">
                        Don't have an account? <a href="register.php">Register</a>
                    </p>

                </form>

            </div>

        </div>
    </div>
</div>

<script>
function togglePassword(event) {
    const passwordField = document.getElementById("password");
    const icon = event.currentTarget; // get what the user clicked

    if (passwordField.type === "password") {
        passwordField.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    } else {
        passwordField.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}
</script>
<?php if(!empty($error)):?>
<div class="toast-container position-fixed top-0 end-0 p-3">
    <div class="toast align-items-center text-bg-danger border-0 shadow">
        <div class="d-flex">
            <div class="toast-body">
                <?= $error ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
<?php endif; ?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    var toastEl = document.querySelector('.toast');

    if (toastEl) {
        var toast = new bootstrap.Toast(toastEl, {
            delay: 3000
        });

        toast.show();
    }
});
</script>
<?php
include("../includes/footer.html");
?>

