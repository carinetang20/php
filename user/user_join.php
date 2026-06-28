<?php
session_start();

include "../db.php";
include "../includes/auth.php";
requireLogin();

include "../includes/theme.php";
include "../includes/service_helpers.php";
include "../includes/admin_notifications_helper.php";
include "../includes/header.php";
$user_id = $_SESSION['user_id'];

$theme = getTheme($conn, $user_id);

if (!isset($_GET['id'])) {
    die("Invalid service ID.");
}

$service_id = (int) $_GET['id'];

$serviceStmt = $conn->prepare('SELECT id, title, slots_available FROM services WHERE id = ? LIMIT 1');
$serviceStmt->bind_param('i', $service_id);
$serviceStmt->execute();
$service = $serviceStmt->get_result()->fetch_assoc();

if (!$service) {
    die('Service not found.');
}

$slotInfo = serviceSlotInfo($conn, $service);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $firstName = trim($_POST['firstName'] ?? '');
    $lastName  = trim($_POST['lastName'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $pax       = max(1, (int) ($_POST['pax'] ?? 1));
    $gender    = $_POST['gender'] ?? '';
    $age       = (int) ($_POST['age'] ?? 0);
    $address   = trim($_POST['address'] ?? '');
    $emergency = trim($_POST['emergency_contact'] ?? '');
    $occupation = trim($_POST['occupation'] ?? '');

    if ($firstName === '' || $lastName === '' || $email === '' || $phone === '' || $address === '' || $emergency === '' || $occupation === '') {
        echo "<script>alert('Please fill in all required fields.'); window.history.back();</script>";
        exit();
    }

    if ($age < 18) {
        echo "<script>alert('Age must be at least 18.'); window.history.back();</script>";
        exit();
    }

    if (!in_array($gender, ['Male', 'Female'], true)) {
        echo "<script>alert('Please select a valid gender.'); window.history.back();</script>";
        exit();
    }

    $slotInfo = serviceSlotInfo($conn, $service);
    if ($slotInfo['remaining_slots'] < $pax) {
        echo "<script>alert('Not enough slots available for this service.'); window.history.back();</script>";
        exit();
    }

    $dupStmt = $conn->prepare("
        SELECT id FROM requests
        WHERE user_id = ? AND service_id = ? AND status IN ('pending', 'approved')
        LIMIT 1
    ");
    $dupStmt->bind_param('ii', $user_id, $service_id);
    $dupStmt->execute();
    if ($dupStmt->get_result()->fetch_assoc()) {
        echo "<script>alert('You already have an active request for this service.'); window.location.href='services.php';</script>";
        exit();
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
            occupation,
            status,
            service_title
        )
        VALUES
        (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?
        )
    ");

    $serviceTitle = $service['title'];
    $stmt->bind_param(
        'iissssisissss',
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
        $occupation,
        $serviceTitle
    );

    if ($stmt->execute()) {
        if (systemNotificationEnabled($conn, 'notify_service_join')) {
            createAdminNotification(
                $conn,
                'New Service Request',
                $firstName . ' ' . $lastName . ' applied to join "' . $serviceTitle . '" (' . $pax . ' participant(s)).',
                'info'
            );
        }

        echo "<script>
            alert('Request submitted successfully!');
            window.location.href='services.php';
        </script>";
        exit();
    }

    die('Error: ' . $stmt->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Join Service</title>



<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}




.page-wrapper{
    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    padding:40px 20px;

    position:relative;
    z-index:2;
}


.join-card{

    width:100%;
    max-width:760px;

    border-radius:30px;

    padding:40px;

    position:relative;
    overflow:hidden;

    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);

    transition:0.3s ease;

    animation:fadeIn 0.7s ease;
}

.dark-theme .join-card{

    background:rgba(255,255,255,0.06);

    border:1px solid rgba(34,197,94,0.18);

    box-shadow:
        0 20px 50px rgba(0,0,0,0.45),
        0 0 0 1px rgba(34,197,94,0.08);
}

.light-theme .join-card{

    background:rgba(255,255,255,0.55);

    border:1px solid rgba(15,23,42,0.08);

    box-shadow:
        0 20px 40px rgba(15,23,42,0.08),
        0 0 0 1px rgba(255,255,255,0.4);
}


.join-card::before{
    content:"";

    position:absolute;

    width:220px;
    height:220px;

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

    border-radius:50%;

    bottom:-70px;
    left:-70px;

    filter:blur(60px);
}

.dark-theme .join-card::before{
    background:rgba(34,197,94,0.20);
}

.dark-theme .join-card::after{
    background:rgba(20,184,166,0.18);
}

.light-theme .join-card::before{
    background:rgba(34,197,94,0.14);
}

.light-theme .join-card::after{
    background:rgba(20,184,166,0.12);
}

.content{
    position:relative;
    z-index:2;
}


@keyframes fadeIn{

    from{
        opacity:0;
        transform:translateY(20px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}



.title{
    font-size:2rem;
    font-weight:700;
    font-family:'Outfit', sans-serif; 
}

.dark-theme .title{
    color:white;
}

.light-theme .title{
    color:#0f172a;
}

.subtitle{
    margin-top:8px;
    margin-bottom:35px;
}

.dark-theme .subtitle{
    color:#94a3b8;
}

.light-theme .subtitle{
    color:#475569;
}


.form-label{
    margin-bottom:10px;
    font-weight:600;
}

.dark-theme .form-label{
    color:#e2e8f0;
}

.light-theme .form-label{
    color:#0f172a;
}


.form-control{

    border-radius:16px;

    padding:14px;

    transition:0.25s ease;
}

.dark-theme .form-control{

    background:rgba(255,255,255,0.06) !important;

    border:1px solid rgba(34,197,94,0.18) !important;

    color:white !important;
}

.light-theme .form-control{

    background:rgba(255,255,255,0.7) !important;

    border:1px solid rgba(15,23,42,0.08) !important;

    color:#0f172a !important;
}

.form-control:focus{

    border-color:#22c55e !important;

    box-shadow:
        0 0 0 0.2rem rgba(34,197,94,0.15);
}

.dark-theme .form-control::placeholder{
    color:#94a3b8;
}

.light-theme .form-control::placeholder{
    color:#64748b;
}


.gender-wrapper{
    display:flex;
    gap:15px;
    margin-top:10px;
}

.gender-box{

    flex:1;

    border-radius:16px;

    padding:14px;

    display:flex;
    align-items:center;
    gap:10px;

    transition:0.25s ease;
}

.dark-theme .gender-box{

    background:rgba(255,255,255,0.05);

    border:1px solid rgba(34,197,94,0.12);

    color:white;
}

.light-theme .gender-box{

    background:rgba(255,255,255,0.6);

    border:1px solid rgba(15,23,42,0.08);

    color:#0f172a;
}

.gender-box:hover{

    border-color:#22c55e;

    transform:translateY(-2px);
}

input[type="radio"]{
    accent-color:#22c55e;
    transform:scale(1.1);
}


.submit-btn{

    width:100%;

    margin-top:30px;

    border:none;

    padding:14px;

    border-radius:16px;

    font-weight:600;

    background:linear-gradient(
        135deg,
        #22c55e,
        #14b8a6,
        #10b981
    );

    color:white;

    transition:0.3s ease;

    box-shadow:
        0 10px 25px rgba(34,197,94,0.25);
}

.submit-btn:hover{

    transform:translateY(-3px);

    box-shadow:
        0 15px 35px rgba(34,197,94,0.35);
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

<body class="<?= $theme ?>-theme">

<a href="services.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="page-wrapper">

<div class="join-card">

<div class="content">

<h1 class="title">
    Join Service
</h1>

<p class="subtitle">
    Fill in your information to participate in <?= htmlspecialchars($service['title']) ?>.
    <?php if ($slotInfo['is_full']): ?>
        This service is currently full.
    <?php else: ?>
        <?= (int) $slotInfo['remaining_slots'] ?> slot(s) remaining.
    <?php endif; ?>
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
       placeholder="Enter email address"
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
       placeholder="18+"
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

<button type="submit" class="submit-btn" <?= $slotInfo['is_full'] ? 'disabled' : '' ?>>

<i class="bi bi-send me-2"></i>

Submit Request

</button>

</form>

</div>
</div>
</div>

</body>
</html>