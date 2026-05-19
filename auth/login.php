<?php
session_start();

include "../db.php";


if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    $error = null;
    if ($user && password_verify($password, $user['password'])) {


        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];


        if ($user['role'] == 'admin') {
            header("Location: ../admin/admin_dashboard.php");
        } else {
            header("Location: ../user/dashboard.php");
        }
        exit();
    } else if (empty($email) || empty($password)) {
        $error = "Please fill out all fields !";
    } else {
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
        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(56, 189, 248, 0.15), transparent 30%),
                radial-gradient(circle at bottom right, rgba(139, 92, 246, 0.15), transparent 30%),
                #020617;

            overflow: hidden;
            position: relative;

            display: flex;
            justify-content: center;
            align-items: center;

            font-family: 'Segoe UI', sans-serif;

            animation: pageIn 0.8s ease;
        }

        @keyframes pageIn {
            from {
                opacity: 0;
                transform: translateY(20px);
                filter: blur(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
                filter: blur(0);
            }
        }

        body::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            background: rgba(56, 189, 248, 0.12);
            border-radius: 50%;
            filter: blur(100px);

            top: -100px;
            left: -100px;
        }

        body::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(168, 85, 247, 0.12);
            border-radius: 50%;
            filter: blur(100px);

            bottom: -100px;
            right: -100px;
        }

        label,
        h3,
        p {
            color: white;
        }


        .card {

    border-radius: 32px;

    background: rgba(255,255,255,0.045);

    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);

    border: 1px solid rgba(255,255,255,0.10);

    box-shadow:
        0 10px 40px rgba(0,0,0,0.45),
        inset 0 1px 1px rgba(255,255,255,0.08),
        inset 0 -1px 1px rgba(255,255,255,0.03);

    position: relative;
    overflow: hidden;

    transition:
        transform 0.45s ease,
        box-shadow 0.45s ease,
        border 0.45s ease;

    animation: floatCard 5s ease-in-out infinite;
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

.card::after{
    content:"";
    position:absolute;

    top:0;
    left:0;

    width:100%;
    height:1px;

    background:linear-gradient(
        to right,
        transparent,
        rgba(255,255,255,0.6),
        transparent
    );
}
.card .glow{
    position:absolute;
    width:200px;
    height:200px;

    background:radial-gradient(
        circle,
        rgba(56,189,248,0.25),
        transparent 70%
    );

    border-radius:50%;

    pointer-events:none;

    top:50%;
    left:50%;

    transform:translate(-50%,-50%);

    opacity:0;

    transition:0.4s ease;
}

.card:hover .glow{
    opacity:1;
}



.card:hover{

    transform:
        perspective(1000px)
        rotateX(4deg)
        rotateY(-4deg)
        translateY(-12px)
        scale(1.02);

    border:1px solid rgba(56,189,248,0.35);

    box-shadow:
        0 25px 60px rgba(0,0,0,0.65),
        0 0 30px rgba(56,189,248,0.18),
        0 0 80px rgba(56,189,248,0.08);
}


@keyframes floatCard{
    0%{
        transform:translateY(0px);
    }

    50%{
        transform:translateY(-4px);
    }

    100%{
        transform:translateY(0px);
    }
}


@keyframes shine{
    100%{
        top:140%;
        left:140%;
    }
}

        .form-control {
             height:58px;

    border-radius:18px;

    background:rgba(255,255,255,0.05) !important;

    border:1px solid rgba(255,255,255,0.08);

    color:white !important;

    padding-left:50px;

    transition:0.3s ease;

    backdrop-filter:blur(10px);
        }

        .form-control:focus {
            background:rgba(255,255,255,0.07) !important;

    border-color:rgba(56,189,248,0.7);

    box-shadow:
    0 0 0 4px rgba(56,189,248,0.15),
    0 0 18px rgba(56,189,248,0.18);

    transform:translateY(-1px);
        }


        .form-floating i {
            pointer-events: none;

        }


        .btn-primary {
            height: 55px;

            border: none;

            border-radius: 18px;

            background: linear-gradient(135deg,
                    rgba(56, 189, 248, 0.95),
                    rgba(14, 165, 233, 0.95));
            box-shadow:
                0 8px 20px rgba(56, 189, 248, 0.25);

            transition: 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);

            box-shadow:
                0 12px 25px rgba(56, 189, 248, 0.35);

            background: linear-gradient(135deg,
                    rgba(125, 211, 252, 1),
                    rgba(56, 189, 248, 1));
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

.btn-primary{
    position:relative;
    overflow:hidden;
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
        .form-control:hover{

    border-color:rgba(125,211,252,0.45);

    box-shadow:
        0 0 18px rgba(56,189,248,0.12),
        inset 0 0 8px rgba(255,255,255,0.03);
}
    </style>
</head>

<body class="d-flex flex-column min-vh-100 bg-dark ">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-6 col-sm-10">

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
                icon.classList.remove("bi-eye-slash");
                icon.classList.add("bi-eye");
            } else {
                passwordField.type = "password";
                icon.classList.remove("bi-eye");
                icon.classList.add("bi-eye-slash");
            }
        }
    </script>
    <?php if (!empty($error)): ?>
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
        document.addEventListener("DOMContentLoaded", function() {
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