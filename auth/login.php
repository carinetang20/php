<?php
session_start();
include "db.php";

if (isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        header("Location: services.php");
    }else {
        echo "Invalid login !";
    }

}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card p-4 shadow">
                <h3 class="text-center">Login</h3>
                
<form method="POST">
     <input class="form-control mb-2" type="email" name="email" placeholder="Email">

                    <input class="form-control mb-3" type="password" name="password" placeholder="Password">

                    <button class="btn btn-primary w-100" name="login">Login</button>
                </form>

            </div>

        </div>
    </div>
</div>

</body>
</html>