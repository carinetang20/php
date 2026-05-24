<?php
session_start();
include "../db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* FETCH USER DATA (FIXED) */
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

/* UPDATE PROFILE */
if (isset($_POST['submit'])) {

    $firstName = trim($_POST['firstName']);
    $lastName  = trim($_POST['lastName']);
    $email     = trim($_POST['email']);
    $phone     = trim($_POST['phone']);
    $gender    = $_POST['gender'];
    $age       = intval($_POST['age']);
    $address   = trim($_POST['address']);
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

    if ($stmt->execute()) {
        $_SESSION['success'] = "Profile updated successfully!";
        header("Location: profile.php");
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

/* SAME BASE THEME AS YOUR SERVICES PAGE */
body{
    background: radial-gradient(circle at top left, #0b1220, #020617 70%);
    color: white;
    font-family: 'Segoe UI', sans-serif;

    opacity:0;
    transform: translateY(15px);
    animation: pageIn 0.7s ease forwards;

    overflow-x:hidden;
    position:relative;
}

body::before,
body::after{
    content:"";
    position:fixed;
    width:400px;
    height:400px;
    border-radius:50%;
    filter: blur(120px);
    z-index:0;
    opacity:0.35;
}

body::before{
    top:-120px;
    left:-120px;
    background: radial-gradient(circle, #38bdf8, transparent 60%);
}

body::after{
    bottom:-140px;
    right:-140px;
    background: radial-gradient(circle, #a855f7, transparent 60%);
}

@keyframes pageIn{
    to{opacity:1; transform: translateY(0);}
}

.container, .form-wrapper{
    position:relative;
    z-index:2;
}

/* CARD STYLE (same as services page) */
.card{
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);

    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 22px;

    box-shadow:
        0 20px 60px rgba(0,0,0,0.45),
        inset 0 1px 0 rgba(255,255,255,0.06);

    transition: 0.3s ease;
    overflow:hidden;
    position:relative;
}

.card::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:2px;
    background: linear-gradient(90deg, transparent, #22c55e, #14b8a6, transparent);
}

/* TEXT */
h3, label{
    font-weight:600;
    color:#e2e8f0;
}

/* INPUTS */
.form-control{
    background: rgba(15,23,42,0.6);
    border: 1px solid rgba(255,255,255,0.08);
    color: white;
    border-radius: 14px;
    padding: 12px 14px;
}

.form-control:focus{
    background: rgba(15,23,42,0.85);
    color:white;

    box-shadow:
        0 0 0 3px rgba(34,197,94,0.18),
        0 0 25px rgba(20,184,166,0.15);

    border-color:#22c55e;
}

/* BUTTON (GREEN THEME LIKE PROFILE) */
.btn-custom{
    background: linear-gradient(135deg,#22c55e,#14b8a6);
    border:none;
    font-weight:700;
    border-radius:14px;
    padding:12px;
    transition:0.3s ease;
    color:white;
}

.btn-custom:hover{
    transform: translateY(-2px);
    box-shadow: 0 18px 45px rgba(34,197,94,0.35);
    filter: brightness(1.1);
}

/* BACK BUTTON */
.btn-outline-light{
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.12);
    backdrop-filter: blur(12px);
    border-radius: 12px;
}

</style>
</head>

<body>

<a href="profile.php" class="btn btn-outline-light ms-5 mt-5">
    <i class="bi bi-arrow-left"></i> Back
</a>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card p-4">

                <h3 class="text-center mb-4">
                    Edit Profile
                </h3>

                <form method="POST">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>First Name</label>
                            <input type="text" name="firstName" class="form-control"
                            value="<?= htmlspecialchars($user['firstName']) ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Last Name</label>
                            <input type="text" name="lastName" class="form-control"
                            value="<?= htmlspecialchars($user['lastName']) ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                        value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control"
                            value="<?= htmlspecialchars($user['phone']) ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Age</label>
                            <input type="number" name="age" class="form-control"
                            value="<?= htmlspecialchars($user['age']) ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Gender</label>
                        <select name="gender" class="form-control">
                            <option value="Male" <?= $user['gender']=="Male"?"selected":"" ?>>Male</option>
                            <option value="Female" <?= $user['gender']=="Female"?"selected":"" ?>>Female</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Occupation</label>
                        <input type="text" name="occupation" class="form-control"
                        value="<?= htmlspecialchars($user['occupation']) ?>">
                    </div>

                    <div class="mb-3">
                        <label>Address</label>
                        <input type="text" name="address" class="form-control"
                        value="<?= htmlspecialchars($user['address']) ?>">
                    </div>

                    <button type="submit" name="submit" class="btn btn-custom w-100">
                        Save Changes
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>

</body>
</html>