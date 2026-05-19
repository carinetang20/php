<?php
session_start();
error_reporting(E_ALL);

include "../db.php";
include "../includes/header.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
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
    $service_id = intval($_POST['service_id']);

   
    if ($age < 18) {
        die("Age must be at least 18.");
    }

    $stmt = $conn->prepare("
        INSERT INTO service_requests 
        (user_id, service_id, firstName, lastName, email, phone, pax, gender, age, address, emergency_contact, occupation)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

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

    $stmt->execute();

    header("Location: services.php?joined=1");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../includes/sidebar.css">
    <title>Join Service</title>

    <style>
        body { background:#0f172a; color:white;pointer-events: auto; }
        *{pointer-events:auto;}
        .card {
            background:#1e293b;
            border:none;
            border-radius:18px;
        }

        .form-control {
            background:#0f172a;
            border:1px solid #334155;
            color:white;
        }

        .form-control:focus {
            box-shadow:0 0 0 2px #38bdf8;
        }

        .btn-custom {
            background:#38bdf8;
            font-weight:600;
        }

        .qty-btn {
            width:45px;
            font-weight:bold;
        }
    </style>
</head>

<body>

<a href="services.php" class="btn btn-outline-light ms-5 mt-5">
    ← Back
</a>

<div class="container py-5">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card p-4">

<h3 class="text-center mb-4">Join Service</h3>

<form method="POST">

<input type="hidden" name="service_id" value="<?= $service_id ?>">

<!-- Names -->
<input type="text" name="firstName" class="form-control mb-2" placeholder="First Name" required>
<input type="text" name="lastName" class="form-control mb-2" placeholder="Last Name" required>

<!-- Email -->
<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

<!-- Phone -->
<input type="text" name="phone" class="form-control mb-2" placeholder="Phone" required>

<!-- Pax -->
<input type="number" name="pax" class="form-control mb-2" min="1" value="1" required>

<!-- Gender -->
<div class="mb-2">
    <label>Gender</label><br>
    <input type="radio" name="gender" value="Male" required> Male
    <input type="radio" name="gender" value="Female"> Female
</div>

<!-- Age -->
<input type="number" name="age" class="form-control mb-2" min="18" placeholder="Age" required>

<!-- Address -->
<input type="text" name="address" class="form-control mb-2" placeholder="Address" required>

<!-- Emergency -->
<input type="text" name="emergency_contact" class="form-control mb-2" placeholder="Emergency Contact" required>

<!-- Occupation -->
<input type="text" name="occupation" class="form-control mb-3" placeholder="Occupation" required>

<button type="submit" class="btn btn-custom w-100">
    Submit Request
</button>

</form>

</div>

</div>
</div>
</div>

</body>
</html>