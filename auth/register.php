<?php
include "../db.php";
$error = "";

if (isset($_POST['register'])) {

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password_input = trim($_POST['password'] ?? '');

    $role = "user";

    if (empty($name) || empty($email) || empty($password_input)) {
        $error = "Please fill out all fields!";
    } else {

        $password = password_hash($password_input, PASSWORD_DEFAULT);

        // check email exists
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $check = $stmt->get_result();

        if ($check->num_rows > 0) {
            $error = "Email already exists !";
        } else {

            // insert user
            $stmt = $conn->prepare("INSERT INTO users (email, password, role, name) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $email, $password, $role, $name);

            if ($stmt->execute()) {

                // get inserted user id (IMPORTANT FIX)
                $user_id = $stmt->insert_id;

                // notification (ONLY AFTER SUCCESS)
                $notifTitle = "New User Registered";
                $notifMessage = "$name has created an account.";

                $stmtNotif = $conn->prepare("INSERT INTO notifications (user_id, title, message) VALUES (?, ?, ?)");
                $stmtNotif->bind_param("iss", $user_id, $notifTitle, $notifMessage);
                $stmtNotif->execute();

                echo "<script>
                    alert('Registered successfully!');
                    window.location.href = 'login.php';
                </script>";
                exit();

            } else {
                $error = "Failed to register user !";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register - Community Connect</title>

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
    font-family:'Pacifico', cursive;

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

    <h3>Create Account</h3>

    <form method="POST">

        <!-- NAME -->
        <div class="mb-3 position-relative">
            <input type="text" name="name" class="form-control ps-5" placeholder="Full Name">
            <i class="bi bi-person position-absolute top-50 start-0 translate-middle-y ms-3"></i>
        </div>

        <!-- EMAIL -->
        <div class="mb-3 position-relative">
            <input type="email" name="email" class="form-control ps-5" placeholder="Email">
            <i class="bi bi-envelope position-absolute top-50 start-0 translate-middle-y ms-3"></i>
        </div>

        <!-- PASSWORD -->
        <div class="mb-3 position-relative">
            <input type="password" id="password" name="password" class="form-control ps-5 pe-5" placeholder="Password"  autocomplete="new-password">

            <i class="bi bi-lock position-absolute top-50 start-0 translate-middle-y ms-3"></i>

            <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
               style="cursor:pointer"
               onclick="togglePassword()"></i>
        </div>

        <button type="submit" name="register" class="btn btn-primary w-100">
            Register
        </button>

        <p class="text-center mt-3">
            Already have an account? <a href="login.php">Login</a>
        </p>

    </form>

</div>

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