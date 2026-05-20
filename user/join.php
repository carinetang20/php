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
    echo "<script>
    alert('Registered successfully !');
    window.location.href='services.php?joined=1';
    </script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../includes/sidebar.css">
    <title>Join Service</title>

    <style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
    font-family:'Poppins',sans-serif;
    box-sizing:border-box;
}

body{
    background:#0f172a;
    color:white;
    overflow-x:hidden;
    animation:pageFade 0.7s ease;
    min-height:100vh;
}

@keyframes floatGlow{
    from{
        transform: translateY(0px);
    }
    to{
        transform: translateY(-20px);
    }
}

@keyframes pageFade{
    from{
        opacity:0;
        transform:translateY(12px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}


body::before,
body::after{
    content:"";
    position:fixed;
    width:350px;
    height:350px;
    border-radius:50%;
    filter:blur(90px);
    z-index:0;
}

body::before{
    top:-120px;
    left:-100px;
    background:rgba(56,189,248,0.18);
}

body::after{
    bottom:-120px;
    right:-100px;
    background:rgba(168,85,247,0.18);
}

.container{
    position:relative;
    z-index:2;
}

.card{
    background:rgba(30,41,59,0.55);
    border:1px solid rgba(255,255,255,0.08);

    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    border-radius:28px;
    padding:35px;

    box-shadow:
    0 10px 40px rgba(0,0,0,0.45),
    inset 0 1px 0 rgba(255,255,255,0.05);

    position:relative;
    overflow:hidden;
}


.card::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:2px;

    background:linear-gradient(
        90deg,
        transparent,
        #38bdf8,
        #a855f7,
        transparent
    );
}

h3{
    margin-bottom:25px;
    letter-spacing:0.5px;
    color:white;
}

.form-control{
    background:rgba(15,23,42,0.65);
    border:1px solid rgba(255,255,255,0.08);

    color:white;
    border-radius:14px;

    padding:14px 16px;

    transition:0.25s ease;
}

.form-control::placeholder{
    color:#94a3b8;
}

.form-control:focus{
    background:rgba(15,23,42,0.85);
    color:white;

    border-color:#38bdf8;

    box-shadow:
    0 0 0 3px rgba(56,189,248,0.18),
    0 0 20px rgba(56,189,248,0.15);

    transform:translateY(-1px);
}

label{
    color:#cbd5e1;
    font-size:0.95rem;
    margin-bottom:8px;
    font-weight:500;
}


input[type="radio"]{
    accent-color:#38bdf8;
    transform:scale(1.1);
    margin-right:6px;
}

.btn-custom{
    background:linear-gradient(135deg,#38bdf8,#7c3aed);
    border:none;
    border-radius:14px;

    padding:14px;
    color:white;

    font-weight:600;
    letter-spacing:0.5px;

    transition:0.3s ease;

    box-shadow:
    0 10px 25px rgba(56,189,248,0.25);
}

.btn-custom:hover{
    transform:translateY(-2px);

    box-shadow:
    0 15px 35px rgba(56,189,248,0.35);

    background:linear-gradient(135deg,#0ea5e9,#8b5cf6);
}

.btn-custom:active{
    transform:scale(0.98);
}

.btn-outline-light{
    border-radius:12px;

    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.1);

    backdrop-filter:blur(10px);

    transition:0.25s;
}

.btn-outline-light:hover{
    background:white;
    transform:translateY(-1px);
}


::-webkit-scrollbar{
    width:8px;
}

::-webkit-scrollbar-thumb{
    background:#334155;
    border-radius:10px;
}


@media(max-width:768px){

    .card{
        padding:25px;
        border-radius:22px;
    }

    h3{
        font-size:1.5rem;
    }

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
<label>Number of participants</label>
<input type="number" name="pax" class="form-control mb-2" min="1" value="1" required>

<!-- Gender -->
<div class="mb-2">
    <label>Gender</label><br>
    <input type="radio" name="gender" value="Male" required>
    <label>Male</label>
    <input type="radio" name="gender" value="Female" > 
    <label>Female</label>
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

<?php include "../includes/footer.html"
?>
</body>
</html>