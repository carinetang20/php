<?php
session_start();
include "../db.php";
include "../includes/theme.php";
include "../includes/header.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = strtolower(trim(getTheme($conn, $user_id)));

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (isset($_POST['submit'])) {

    $firstName  = trim($_POST['firstName']);
    $lastName   = trim($_POST['lastName']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);
    $gender     = $_POST['gender'];
    $age        = intval($_POST['age']);
    $address    = trim($_POST['address']);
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
        header("Location: user_profile.php");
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

<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

:root {
    --primary: #22c55e;
    --secondary: #14b8a6;
    --dark: #0f172a;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background:
        linear-gradient(
            135deg,
            rgba(236,253,245,0.70),
            rgba(220,252,231,0.60)
        ),
        url(../images/welcome.png);
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    padding: 40px 20px;
    animation: pageIn 0.8s ease;
}

.dark-theme body {
    background:
        linear-gradient(
            135deg,
            rgba(15,23,42,0.85),
            rgba(15,23,42,0.90)
        ),
        url(../images/welcome.png);
    background-size: cover;
    background-position: center;
}

@keyframes pageIn {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}

.main-wrapper {
    width: 1100px;
    max-width: 100%;
    display: grid;
    grid-template-columns: 1fr 1.6fr;
    background: rgba(255,255,255,0.18);
    backdrop-filter: blur(28px);
    -webkit-backdrop-filter: blur(28px);
    border-radius: 35px;
    overflow: hidden;
    position: relative;
    border: 1px solid rgba(255,255,255,0.35);
    box-shadow:
        0 25px 70px rgba(0,0,0,0.10),
        inset 0 1px 0 rgba(255,255,255,0.4),
        0 0 35px rgba(34,197,94,0.18);
    animation: floatGlass 6s ease-in-out infinite;
}

.dark-theme .main-wrapper {
    background: rgba(15,23,42,0.55);
    border: 1px solid rgba(255,255,255,0.08);
}

.main-wrapper::after {
    content: "";
    position: absolute;
    inset: 0;
    border-radius: 35px;
    background: radial-gradient(
        circle at top left,
        rgba(34,197,94,0.20),
        transparent 60%
    );
    pointer-events: none;
    opacity: 0.6;
}

@keyframes floatGlass {
    0%   { transform: translateY(0px); }
    50%  { transform: translateY(-8px); }
    100% { transform: translateY(0px); }
}

/* ── Left Panel ── */
.left-panel {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    padding: 70px 50px;
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.left-panel::before {
    content: '';
    position: absolute;
    width: 320px;
    height: 320px;
    border-radius: 50%;
    background: rgba(255,255,255,0.1);
    top: -120px;
    right: -120px;
}

.left-panel::after {
    content: '';
    position: absolute;
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background: rgba(255,255,255,0.07);
    bottom: -80px;
    left: -60px;
}

.brand {
    font-size: 2.4rem;
    font-weight: 700;
    margin-bottom: 10px;
    font-family: 'Pacifico', cursive;
}

.tagline {
    font-size: 1rem;
    opacity: 0.92;
    margin-bottom: 40px;
    line-height: 1.6;
}

.feature {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 22px;
    font-size: 1rem;
}

.feature i {
    font-size: 1.3rem;
}

/* ── Form Section ── */
.form-section {
    padding: 50px 45px;
}

.form-title {
    font-size: 2rem;
    font-weight: 700;
    font-family: 'Pacifico', cursive;
    margin-bottom: 6px;
}

.dark-theme .form-title,
.dark-theme label {
    color: #e2e8f0;
}

.light-theme .form-title,
.light-theme label {
    color: #0f172a;
}

.form-subtitle {
    color: #64748b;
    margin-bottom: 28px;
    font-size: 0.95rem;
}

.dark-theme .form-subtitle {
    color: #94a3b8;
}

label {
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 5px;
    display: block;
}

.form-control,
.form-select {
    height: 52px;
    border-radius: 14px;
    background: transparent;
    border: 1px solid #22c55e;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    font-size: 0.95rem;
}

.dark-theme .form-control,
.dark-theme .form-select {
    color: #e2e8f0;
    background: rgba(255,255,255,0.05);
    border-color: rgba(34,197,94,0.5);
}

.dark-theme .form-control::placeholder {
    color: #64748b;
}

.form-control:focus,
.form-select:focus {
    box-shadow: 0 0 0 4px rgba(34,197,94,0.15);
    transform: translateY(-2px);
    outline: none;
    border-color: #22c55e;
}

.dark-theme .form-select option {
    background: #1e293b;
    color: #e2e8f0;
}

/* Gender cards */
.gender-title {
    font-weight: 600;
    margin-bottom: 10px;
    font-size: 0.85rem;
}

.gender-box {
    display: flex;
    gap: 12px;
}

.gender-card {
    flex: 1;
    border: 1px solid #22c55e;
    border-radius: 14px;
    padding: 12px;
    text-align: center;
    cursor: pointer;
    transition: 0.3s;
    font-size: 0.9rem;
}

.dark-theme .gender-card {
    color: #e2e8f0;
    border-color: rgba(34,197,94,0.5);
}

.gender-card:hover {
    background: rgba(34,197,94,0.1);
    transform: translateY(-2px);
}

.gender-card input {
    margin-right: 6px;
    accent-color: #22c55e;
}

/* Button */
.btn-save {
    width: 100%;
    height: 56px;
    border: none;
    border-radius: 16px;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    font-weight: 700;
    font-size: 1rem;
    margin-top: 10px;
    transition: 0.3s;
    cursor: pointer;
}

.btn-save:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(34,197,94,0.3);
}

.back-link {
    text-align: center;
    margin-top: 18px;
}

.back-link a {
    color: var(--primary);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
}

.back-link a:hover {
    text-decoration: underline;
}

/* Success alert */
.alert-success-custom {
    background: rgba(34,197,94,0.15);
    border: 1px solid rgba(34,197,94,0.3);
    color: #22c55e;
    border-radius: 14px;
    padding: 12px 16px;
    margin-bottom: 20px;
    font-size: 0.9rem;
}

@media (max-width: 992px) {
    .main-wrapper {
        grid-template-columns: 1fr;
    }
    .left-panel {
        display: none;
    }
    .form-section {
        padding: 35px 25px;
    }
}

</style>
</head>

<body class="<?= $theme ?>-theme">

<div class="main-wrapper">

    <!-- Left Panel -->
    <div class="left-panel">
        <div class="brand">Community Connect</div>
        <div class="tagline">
            Keep your profile up to date so the community knows who you are.
        </div>
        <div class="feature">
            <i class="bi bi-person-check"></i> Personal Information
        </div>
        <div class="feature">
            <i class="bi bi-telephone"></i> Contact Details
        </div>
        <div class="feature">
            <i class="bi bi-geo-alt"></i> Your Location
        </div>
        <div class="feature">
            <i class="bi bi-briefcase"></i> Occupation
        </div>
    </div>

    <!-- Form Section -->
    <div class="form-section">

        <div class="form-title">Edit Profile</div>
        <div class="form-subtitle">Update your personal information below.</div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert-success-custom">
                <i class="bi bi-check-circle me-2"></i>
                <?= $_SESSION['success'] ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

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
                <div class="gender-title">Gender</div>
                <div class="gender-box">
                    <label class="gender-card">
                        <input type="radio" name="gender" value="Male"
                            <?= $user['gender'] == "Male" ? "checked" : "" ?> required>
                        Male
                    </label>
                    <label class="gender-card">
                        <input type="radio" name="gender" value="Female"
                            <?= $user['gender'] == "Female" ? "checked" : "" ?>>
                        Female
                    </label>
                </div>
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

            <button type="submit" name="submit" class="btn-save">
                <i class="bi bi-check-circle me-2"></i>
                Save Changes
            </button>

            <div class="back-link">
                <a href="user_profile.php">
                    <i class="bi bi-arrow-left me-1"></i> Back to Profile
                </a>
            </div>

        </form>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>