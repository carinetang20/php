<?php
include "../db.php";

if (!isset($_POST['email'])) {
?>
<!DOCTYPE html>
<html>
<head>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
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
    </style>

</head>

<body class="d-flex flex-column min-vh-100 bg-dark ">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card p-4 shadow">

    <h3 class="text-center mb-3">Forgot Password</h3>

    <form method="POST">

        <div class="form-floating mb-3 position-relative">
            <input type="email" class="form-control ps-5" id="email" name="email" required>
            <i class="bi bi-envelope position-absolute top-50 start-0 translate-middle-y ms-3 text-white"></i>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Send Reset Link
        </button>

        <div class="text-center mt-3">
            <a href="login.php">Back to login</a>
        </div>

    </form>

</body>
</html>
<?php
exit;
}



$conn = new mysqli("localhost","root","","communityconnect");
$email = $_POST['email'];

// Generate token
$token = bin2hex(random_bytes(32));
$expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

// Save
$stmt = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?,?,?)");
$stmt->bind_param("sss", $email, $token, $expires);
$stmt->execute();

// Link
$resetlink = "http://localhost/reset_password.php?token=$token";

// Send mail
mail($email, "Password Reset", "Click here: $resetlink");

// Output
echo "Reset link: <a href='$resetlink'>$resetlink</a>";
?>
<?php
include ("footer.html");
?>