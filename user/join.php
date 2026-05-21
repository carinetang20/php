<?php
session_start();
error_reporting(E_ALL);

include "../db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    die("Invalid service ID.");
}

$service_id = intval($_GET['id']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstName = trim($_POST['firstName']);
    $lastName = trim($_POST['lastName']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $pax = max(1, intval($_POST['pax']));
    $gender = $_POST['gender'] ?? '';
    $age = intval($_POST['age']);
    $address = trim($_POST['address']);
    $emergency = trim($_POST['emergency_contact']);
    $occupation = trim($_POST['occupation']);

    if ($age < 18) {
        die("Age must be at least 18.");
    }

    $stmt = $conn->prepare("
        INSERT INTO requests
        (
            user_id,
            service_id,
            firstName,
            lastName,
            email,
            phone,
            pax,
            gender,
            age,
            address,
            emergency_contact,
            occupation
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param(
        "iissssisssss",
        $user_id,
        $service_id,
        $firstName,
        $lastName,
        $email,
        $phone,
        $pax,
        $gender,
        $age,
        $address,
        $emergency,
        $occupation
    );

    if ($stmt->execute()) {

        echo "
        <script>
            alert('Registered successfully!');
            window.location.href='services.php?joined=1';
        </script>
        ";
        exit();

    } else {
        die('Execute Error: ' . $stmt->error);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Join Service</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    min-height:100vh;

    background:
    radial-gradient(circle at top left, rgba(59,130,246,0.18), transparent 30%),
    radial-gradient(circle at bottom right, rgba(168,85,247,0.18), transparent 30%),
    linear-gradient(135deg, #020617, #0f172a, #111827);

    color:white;
    overflow-x:hidden;

    opacity:0;
    transform:translateY(15px);

    animation:pageIn 0.7s ease forwards;

    font-family:"Segoe UI", sans-serif;
}

@keyframes pageIn{
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.page-wrapper{
    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    padding:40px 20px;
}

.join-card{
    width:100%;
    max-width:750px;

    background:rgba(255,255,255,0.06);

    border:1px solid rgba(255,255,255,0.1);

    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    border-radius:28px;

    padding:40px;

    box-shadow:
    0 10px 40px rgba(0,0,0,0.35),
    inset 0 1px 0 rgba(255,255,255,0.06);

    position:relative;
    overflow:hidden;
}

.join-card::before{
    content:"";

    position:absolute;

    width:220px;
    height:220px;

    background:rgba(59,130,246,0.18);

    border-radius:50%;

    top:-80px;
    right:-80px;

    filter:blur(60px);
}

.join-card::after{
    content:"";

    position:absolute;

    width:180px;
    height:180px;

    background:rgba(168,85,247,0.15);

    border-radius:50%;

    bottom:-70px;
    left:-70px;

    filter:blur(60px);
}

.content{
    position:relative;
    z-index:2;
}

.back-btn{
    position:fixed;
    top:10px;
    left:20px;

    border-radius:14px;
    padding:10px 18px;

    backdrop-filter:blur(10px);
    border:1px solid rgba(255,255,255,0.12);

    transition:0.25s;
    z-index:999;
}

.back-btn:hover{
    transform:translateY(-2px);
}

.title{
    font-size:2rem;
    font-weight:700;
}

.subtitle{
    color:#94a3b8;

    margin-top:8px;
    margin-bottom:35px;
}

.form-label{
    margin-bottom:10px;

    font-weight:600;

    color:#e2e8f0;
}

.form-control{
    background:rgba(255,255,255,0.06) !important;

    border:1px solid rgba(255,255,255,0.1) !important;

    color:white !important;

    border-radius:16px;

    padding:14px;
}

.form-control:focus{
    box-shadow:none;

    border-color:#3b82f6 !important;
}

.form-control::placeholder{
    color:gray;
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
    accent-color:#3b82f6;
    transform:scale(1.1);
}

.submit-btn{
    margin-top:25px;

    width:100%;

    border:none;

    padding:14px;

    border-radius:16px;

    font-weight:600;

    background:linear-gradient(135deg, #3b82f6, #8b5cf6);

    color:white;

    transition:0.3s;
}

.submit-btn:hover{
    transform:translateY(-2px);

    box-shadow:0 10px 25px rgba(59,130,246,0.35);
}

@media(max-width:768px){

    .join-card{
        padding:28px;
    }

    .gender-wrapper{
        flex-direction:column;
    }

}

</style>

</head>

<body>

<a href="services.php"
class="btn btn-outline-light back-btn mt-5 ms-5">

<i class="bi bi-arrow-left"></i> Back

</a>

<div class="page-wrapper">

<div class="join-card">

<div class="content">

<h1 class="title">
    Join Service
</h1>

<p class="subtitle">
    Fill in your information to participate in this community service.
</p>

<form method="POST">

<input type="hidden"
name="service_id"
value="<?= $service_id ?>">

<div class="row">

<div class="col-md-6 mb-4">

<label class="form-label">
    First Name
</label>

<input type="text"
name="firstName"
class="form-control"
placeholder="Enter first name"
required>

</div>

<div class="col-md-6 mb-4">

<label class="form-label">
    Last Name
</label>

<input type="text"
name="lastName"
class="form-control"
placeholder="Enter last name"
required>

</div>

</div>

<div class="mb-4">

<label class="form-label">
    Email Address
</label>

<input type="email"
name="email"
class="form-control"
placeholder="Enter your email"
required>

</div>

<div class="row">

<div class="col-md-6 mb-4">

<label class="form-label">
    Phone Number
</label>

<input type="text"
name="phone"
class="form-control"
placeholder="Enter phone number"
required>

</div>

<div class="col-md-6 mb-4">

<label class="form-label">
    Number of Participants
</label>

<input type="number"
name="pax"
class="form-control"
min="1"
value="1"
required>

</div>

</div>

<div class="mb-4">

<label class="form-label">
    Gender
</label>

<div class="gender-wrapper">

<label class="gender-box">
    <input type="radio"
    name="gender"
    value="Male"
    required>

    Male
</label>

<label class="gender-box">
    <input type="radio"
    name="gender"
    value="Female">

    Female
</label>

</div>

</div>

<div class="row">

<div class="col-md-6 mb-4">

<label class="form-label">
    Age
</label>

<input type="number"
name="age"
class="form-control"
min="18"
placeholder="Enter age"
required>

</div>

<div class="col-md-6 mb-4">

<label class="form-label">
    Occupation
</label>

<input type="text"
name="occupation"
class="form-control"
placeholder="Enter occupation"
required>

</div>

</div>

<div class="mb-4">

<label class="form-label">
    Address
</label>

<input type="text"
name="address"
class="form-control"
placeholder="Enter address"
required>

</div>

<div class="mb-4">

<label class="form-label">
    Emergency Contact
</label>

<input type="text"
name="emergency_contact"
class="form-control"
placeholder="Enter emergency contact"
required>

</div>

<button type="submit" class="submit-btn">

<i class="bi bi-send-fill me-2"></i>

Submit Request

</button>

</form>

</div>
</div>
</div>

<?php include "../includes/footer.html"; ?>

</body>
</html>