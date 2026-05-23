<?php
session_start();
include "../db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i",$user_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] == "POST"){

    $firstName = trim($_POST['firstName']);
    $lastName = trim($_POST['lastName']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $age = intval($_POST['age']);
    $address = trim($_POST['address']);
    $occupation = trim($_POST['occupation']);

    $update = "
    UPDATE users
    SET firstName=?, lastName=?, email=?, phone=?, gender=?, age=?, address=?, occupation=?
    WHERE id=?
    ";

    $stmt = $conn->prepare($update);
    $stmt->bind_param(
        "sssssissi",
        $firstName,
        $lastName,
        $email,
        $phone,
        $gender,
        $age,
        $address,
        $occupation,
        $user_id
    );

    if($stmt->execute()){
        echo "
        <script>
            alert('Profile Updated Successfully');
            window.location.href='profile.php';
        </script>
        ";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

*{margin:0;padding:0;box-sizing:border-box;}

body{
    min-height:100vh;

    background:
        radial-gradient(circle at top left, rgba(34,197,94,0.18), transparent 30%),
        radial-gradient(circle at bottom right, rgba(20,184,166,0.18), transparent 30%),
        linear-gradient(135deg, #020617, #0f172a, #111827);

    color:white;
    overflow-x:hidden;

    opacity:0;
    transform:translateY(15px);
    animation:pageIn 0.7s ease forwards;

    font-family:"Segoe UI", sans-serif;
}

@keyframes pageIn{
    to{opacity:1;transform:translateY(0);}
}

.page-wrapper{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px 20px;
}

.profile-card{
    width:100%;
    max-width:760px;

    background:rgba(255,255,255,0.06);
    border:1px solid rgba(34,197,94,0.18);
    backdrop-filter:blur(18px);

    border-radius:28px;
    padding:40px;

    box-shadow:0 10px 40px rgba(0,0,0,0.35);
    position:relative;
    overflow:hidden;
}

.profile-card::before{
    content:"";
    position:absolute;
    width:240px;height:240px;
    background:rgba(34,197,94,0.18);
    border-radius:50%;
    top:-100px;right:-100px;
    filter:blur(60px);
}

.profile-card::after{
    content:"";
    position:absolute;
    width:200px;height:200px;
    background:rgba(20,184,166,0.15);
    border-radius:50%;
    bottom:-90px;left:-90px;
    filter:blur(60px);
}

.content{position:relative;z-index:2;}

.back-btn{
    border-radius:14px;
    padding:10px 18px;
    border:1px solid rgba(255,255,255,0.12);
    backdrop-filter:blur(10px);
}
.back-btn:hover{
background: linear-gradient(135deg, #f8fafc, #86efac, #5eead4);
    transform:translateY(-2px);
    border-color:rgba(34,197,94,0.5);
}

.profile-header{
    display:flex;
    align-items:center;
    gap:18px;
    margin-bottom:30px;
}

.profile-avatar{
    width:85px;height:85px;
    border-radius:50%;
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:2rem;
    font-weight:700;
    box-shadow:0 10px 25px rgba(34,197,94,0.25);
}

.title{font-size:2rem;font-weight:700;}
.subtitle{color:#94a3b8;margin-top:6px;}

.form-label{
    font-weight:600;
    color:#e2e8f0;
    margin-bottom:10px;
}

.form-control{
    background:rgba(255,255,255,0.06)!important;
    border:1px solid rgba(255,255,255,0.1)!important;
    color:white!important;
    border-radius:16px;
    padding:14px;
}

.form-control:focus{
    border-color:#22c55e!important;
    box-shadow:0 0 0 0.15rem rgba(34,197,94,0.25)!important;
}

.gender-wrapper{
    display:flex;
    gap:15px;
    margin-top:10px;
}

.gender-box{
    flex:1;
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    border-radius:16px;
    padding:14px;
    display:flex;
    align-items:center;
    gap:10px;
}

input[type="radio"]{
    accent-color:#22c55e;
}

.submit-btn{
    margin-top:25px;
    width:100%;
    border:none;
    padding:15px;
    border-radius:16px;
    font-weight:600;

    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;

    transition:0.3s;
}

.submit-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(34,197,94,0.35);
    background:linear-gradient(135deg,#16a34a,#0f766e);
}

</style>
</head>

<body>

<a href="settings.php" class="btn btn-outline-light back-btn mt-5 ms-5">
    <i class="bi bi-arrow-left"></i> Back
</a>

<div class="page-wrapper">
<div class="profile-card">
<div class="content">

<div class="profile-header">
    <div class="profile-avatar">
        <i class="bi bi-person"></i>
    </div>

    <div>
        <h1 class="title">Edit Profile</h1>
        <p class="subtitle">Manage and update your personal information</p>
    </div>
</div>

<form method="POST">

<div class="row">

<div class="col-md-6 mb-4">
<label class="form-label">First Name</label>
<input type="text" name="firstName" class="form-control"
value="<?= htmlspecialchars($user['firstName']) ?>">
</div>

<div class="col-md-6 mb-4">
<label class="form-label">Last Name</label>
<input type="text" name="lastName" class="form-control"
value="<?= htmlspecialchars($user['lastName']) ?>">
</div>

</div>

<div class="mb-4">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control"
value="<?= htmlspecialchars($user['email']) ?>">
</div>

<div class="row">

<div class="col-md-6 mb-4">
<label class="form-label">Phone</label>
<input type="text" name="phone" class="form-control"
value="<?= htmlspecialchars($user['phone']) ?>">
</div>

<div class="col-md-6 mb-4">
<label class="form-label">Age</label>
<input type="number" name="age" class="form-control"
value="<?= htmlspecialchars($user['age']) ?>">
</div>

</div>

<div class="mb-4">
<label class="form-label">Gender</label>

<div class="gender-wrapper">
<label class="gender-box">
<input type="radio" name="gender" value="Male"
<?= ($user['gender']=="Male")?"checked":"" ?>>
Male
</label>

<label class="gender-box">
<input type="radio" name="gender" value="Female"
<?= ($user['gender']=="Female")?"checked":"" ?>>
Female
</label>
</div>

</div>

<div class="mb-4">
<label class="form-label">Occupation</label>
<input type="text" name="occupation" class="form-control"
value="<?= htmlspecialchars($user['occupation']) ?>">
</div>

<div class="mb-4">
<label class="form-label">Address</label>
<input type="text" name="address" class="form-control"
value="<?= htmlspecialchars($user['address']) ?>">
</div>

<button type="submit" class="submit-btn">
<i class="bi bi-check-circle me-2"></i>
Save Changes
</button>

</form>

</div>
</div>
</div>

</body>
</html>