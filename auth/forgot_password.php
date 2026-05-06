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
</head>
<body class="container mt-5">

    <h3>Forgot Password</h3>

    <form method="POST">

        <div class="form-floating mb-3 position-relative">
            <input type="email" class="form-control ps-5" id="email" name="email" placeholder="Email" required>
            
            <i class="bi bi-envelope position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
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

// ===== PROCESS PART =====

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