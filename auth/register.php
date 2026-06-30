<?php
session_start();
include "../db.php";
require_once '../includes/form_validation.php';
require_once '../includes/registration_verification.php';

if (isset($_POST['register'])) {

    $validated = fv_collect([
        'firstName' => fv_personName($_POST['firstName'] ?? ''),
        'lastName' => fv_personName($_POST['lastName'] ?? ''),
        'phone' => fv_phone($_POST['phone'] ?? ''),
        'email' => fv_email($_POST['email'] ?? ''),
        'dateOfBirth' => fv_dateMinAge($_POST['dateOfBirth'] ?? '', 18),
        'gender' => fv_gender($_POST['gender'] ?? ''),
        'address' => fv_text($_POST['address'] ?? '', 5, 255),
        'occupation' => fv_text($_POST['occupation'] ?? '', 2, 100),
    ]);

    if (!$validated['ok']) {
        $error = fv_firstError($validated['errors']);
    } else {
        $firstName = $validated['values']['firstName'];
        $lastName = $validated['values']['lastName'];
        $phone = $validated['values']['phone'];
        $email = $validated['values']['email'];
        $dateOfBirth = $validated['values']['dateOfBirth'];
        $gender = $validated['values']['gender'];
        $address = $validated['values']['address'];
        $occupation = $validated['values']['occupation'];
        $role = "user";

        // Check email exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();
        $error = "";
        if ($result->num_rows > 0) {
            $error = "Email already exists!";
        } else {

            $stmt = $conn->prepare("
                INSERT INTO users
                (firstName, lastName, phone, email, dateOfBirth, gender, address, occupation, role)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "sssssssss",
                $firstName,
                $lastName,
                $phone,
                $email,
                $dateOfBirth,
                $gender,
                $address,
                $occupation,
                $role
            );

            if ($stmt->execute()) {
                $user_id = $conn->insert_id;
                $_SESSION['pending_verification_user_id'] = $user_id;

                require_once '../includes/admin_notifications_helper.php';
                if (systemNotificationEnabled($conn, 'notify_new_user')) {
                    createAdminNotification(
                        $conn,
                        'New User Registration',
                        trim($firstName . ' ' . $lastName) . ' (' . $email . ') registered on the platform.',
                        'success'
                    );
                }

                $verifyResult = createRegistrationVerification($conn, $user_id);

                if (!$verifyResult['ok']) {
                    $delete = $conn->prepare('DELETE FROM users WHERE id = ?');
                    $delete->bind_param('i', $user_id);
                    $delete->execute();
                    unset($_SESSION['pending_verification_user_id']);
                    $error = $verifyResult['message'];
                } else {
                    header('Location: verify_registration.php?id=' . $user_id);
                    exit();
                }
            }

            $error = "Registration failed.";
        }
    }
}
?>
<?php if(isset($_GET['registered'])): ?>
<div class="toast-container position-fixed top-0 end-0 p-3">

    <div class="toast show align-items-center text-bg-success border-0 shadow">

        <div class="d-flex">
            <div class="toast-body">
                Account created successfully! Please login.
            </div>
            <button type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"></button>
        </div>

    </div>

</div>
<?php endif; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register - Community Connect</title>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../includes/form-validation.css">

<style>

:root{
    --primary:#22c55e;
    --secondary:#14b8a6;
    --dark:#0f172a;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    opacity:1;
    transition: opacity 0.5s ease;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;

    background:
        linear-gradient(
            135deg,
            rgba(236,253,245,0.70),
            rgba(220,252,231,0.60)
        ),
        url(../images/welcome.png);

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;

    overflow:hidden;
    position:relative;
    animation:fadeIn 0.8s ease;
}
body.fade-out{
    opacity:0;
}
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.main-wrapper{

    width:1200px;
    max-width:100%;

    display:grid;
    grid-template-columns:1fr 1fr;

    background: rgba(255,255,255,0.18);
    backdrop-filter: blur(28px);
    -webkit-backdrop-filter: blur(28px);

    border-radius:35px;

    overflow:hidden;

    position:relative;

    border: 1px solid rgba(255,255,255,0.35);

    box-shadow:
        0 25px 70px rgba(0,0,0,0.10),
        inset 0 1px 0 rgba(255,255,255,0.4),
        0 0 35px rgba(34,197,94,0.18);

    animation: floatGlass 6s ease-in-out infinite;
    animation: fadeIn 0.6s ease;
}

.main-wrapper::after{
    content:"";
    position:absolute;
    inset:0;

    border-radius:35px;

    background: radial-gradient(
        circle at top left,
        rgba(34,197,94,0.20),
        transparent 60%
    );

    pointer-events:none;
    opacity:0.6;
}

@keyframes floatGlass{
    0%{ transform: translateY(0px); }
    50%{ transform: translateY(-8px); }
    100%{ transform: translateY(0px); }
}


.left-panel{

    background:
    linear-gradient(
    135deg,
    #22c55e,
    #14b8a6);

    color:white;

    padding:70px 60px;

    position:relative;

    display:flex;
    flex-direction:column;
    justify-content:center;
}

.left-panel::before{

    content:'';

    position:absolute;

    width:320px;
    height:320px;

    border-radius:50%;

    background:rgba(255,255,255,.1);

    top:-120px;
    right:-120px;
}

.brand{
    font-size:3rem;
    font-weight:700;
    margin-bottom:15px;
    font-family:'Outfit', sans-serif; 
}

.tagline{
    font-size:1.1rem;
    opacity:.95;
    margin-bottom:50px;
}

.feature{
    display:flex;
    align-items:center;
    gap:15px;
    margin-bottom:25px;
    font-size:1rem;
}

.feature i{
    font-size:1.3rem;
}


.form-section{
    padding:50px;
}

.form-title{
    font-size:2rem;
    font-weight:700;
    color:#0f172a;
    font-family:'Outfit', sans-serif; 
}

.form-subtitle{
    color:#64748b;
    margin-bottom:30px;
}

.form-control{

    height:58px;


    border-radius:16px;

    background:transparent;
    border:1px solid #22c55e;

    box-shadow:
    0 5px 15px rgba(0,0,0,.05);


}

.form-control:focus{

    box-shadow:
    0 0 0 4px rgba(34,197,94,.15);

    transform:translateY(-2px);
}

textarea.form-control{
    height:100px;
}

.gender-title{
    font-weight:600;
    margin-bottom:10px;
}

.gender-box{
    display:flex;
    gap:15px;
}

.gender-card{

    flex:1;

    border:1px solid #22c55e;

    border-radius:16px;

    padding:15px;

    text-align:center;

    cursor:pointer;

    transition:.3s;
}

.gender-card:hover{
    border-color:var(--primary);
    transform:translateY(-2px);
}

.gender-card input{
    margin-right:6px;
}

.btn-register{

    width:100%;
    height:60px;

    border:none;

    border-radius:18px;

    background:
    linear-gradient(
    135deg,
    #22c55e,
    #14b8a6);

    color:white;

    font-weight:700;

    margin-top:15px;

    transition:.3s;
}

.btn-register:hover{

    transform:translateY(-3px);

    box-shadow:
    0 15px 30px rgba(34,197,94,.3);
}

.login-link{

    text-align:center;

    margin-top:20px;
}

.login-link a{

    color:var(--primary);

    text-decoration:none;

    font-weight:600;
}

.alert{
    border-radius:14px;
}

@media(max-width:992px){

    body{
        padding:20px;
    }

    .main-wrapper{
        grid-template-columns:1fr;
    }

    .left-panel{
        display:none;
    }

    .form-section{
        padding:30px;
    }
}

</style>
</head>
<body>

<div class="main-wrapper">

    <div class="left-panel">

        <div class="brand">
            Community Connect
        </div>

        <div class="tagline">
            Building stronger communities through
            volunteering, events and meaningful engagement.
        </div>

        <div class="feature">
            <i class="bi bi-calendar-event"></i>
            Community Events
        </div>

        <div class="feature">
            <i class="bi bi-people"></i>
            Volunteer Activities
        </div>

        <div class="feature">
            <i class="bi bi-heart"></i>
            Charity & Donations
        </div>

        <div class="feature">
            <i class="bi bi-tree"></i>
            Environmental Programs
        </div>

    </div>

    <div class="form-section">

        <div class="form-title">
            Create Account
        </div>

        <div class="form-subtitle">
            Join Community Connect and start making a difference.
        </div>

        <?php if(!empty($error)): ?>
        <div class="alert alert-danger">
            <?= $error ?>
        </div>
        <?php endif; ?>

        <form method="POST" data-cc-validate novalidate>

            <div class="row">

                <div class="col-md-6 mb-3 cc-field-wrap">
                    <input
                        type="text"
                        name="firstName"
                        class="form-control"
                        placeholder="First Name"
                        data-validate="person-name"
                        data-min="2"
                        data-max="50"
                        required>
                </div>

                <div class="col-md-6 mb-3 cc-field-wrap">
                    <input
                        type="text"
                        name="lastName"
                        class="form-control"
                        placeholder="Last Name"
                        data-validate="person-name"
                        data-min="2"
                        data-max="50"
                        required>
                </div>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3 cc-field-wrap">
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Email"
                        data-validate="email"
                        required>
                </div>

                <div class="col-md-6 mb-3 cc-field-wrap">
                    <input
                        type="tel"
                        name="phone"
                        class="form-control"
                        placeholder="Phone Number"
                        data-validate="phone"
                        required>
                </div>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3 cc-field-wrap">
                    <input
                        type="date"
                        name="dateOfBirth"
                        class="form-control"
                        data-validate="date"
                        required>
                </div>

                <div class="col-md-6 mb-3 cc-field-wrap">
                    <input
                        type="text"
                        name="occupation"
                        class="form-control"
                        placeholder="Occupation"
                        data-validate="text"
                        data-min="2"
                        data-max="100"
                        required>
                </div>

            </div>

            <div class="mb-3 cc-field-wrap">
                <input
                    type="text"
                    name="address"
                    class="form-control"
                    placeholder="Address"
                    data-validate="text"
                    data-min="5"
                    data-max="255"
                    required>
            </div>

            <div class="mb-3 cc-field-wrap">

                <div class="gender-title">
                    Gender
                </div>

                <div class="gender-box cc-field-wrap">

                    <label class="gender-card">
                        <input type="radio"
                               name="gender"
                               value="Male"
                               data-validate="gender"
                               required>
                        Male
                    </label>

                    <label class="gender-card">
                        <input type="radio"
                               name="gender"
                               value="Female"
                               data-validate="gender">
                        Female
                    </label>

                </div>

            </div>

            <button
                type="submit"
                name="register"
                class="btn-register">

                Create Account 
                        <i class="bi bi-arrow-right-circle ms-2"></i>
            </button>

            <div class="login-link">
                Already have an account?
                <a href="login.php" id="loginLink">Login</a>
            </div>

        </form>

    </div>

</div>
<script src="../includes/form-validation.js"></script>
<script>
document.getElementById('loginLink').addEventListener('click', function(e) {
    e.preventDefault();

    document.body.classList.add('fade-out');

    setTimeout(() => {
        window.location.href = this.href;
    }, 400);
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>