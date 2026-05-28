<?php
session_start();
include "../db.php";
include "../includes/theme.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $firstName = trim($_POST['firstName']);
    $lastName  = trim($_POST['lastName']);
    $email     = trim($_POST['email']);
    $phone     = trim($_POST['phone']);
    $gender    = $_POST['gender'];
    $age       = intval($_POST['age']);
    $address   = trim($_POST['address']);
    $occupation= trim($_POST['occupation']);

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
        echo "<script>
            alert('Profile Updated Successfully');
            window.location.href='admin_dashboard.php';
        </script>";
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
<link rel="stylesheet" href="../includes/theme.css">

<style>
body{
    min-height:100vh;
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
    max-width:850px;

    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.15);
    backdrop-filter:blur(18px);

    border-radius:28px;
    padding:40px;

    position:relative;
    overflow:hidden;
}

.profile-card::before{
    content:"";
    position:absolute;
    width:250px;height:250px;
    background:rgba(34,197,94,0.15);
    border-radius:50%;
    top:-120px;right:-120px;
    filter:blur(70px);
}

.profile-card::after{
    content:"";
    position:absolute;
    width:220px;height:220px;
    background:rgba(20,184,166,0.12);
    border-radius:50%;
    bottom:-120px;left:-120px;
    filter:blur(70px);
}

.content{
    position:relative;
    z-index:2;
}

.profile-header{
    display:flex;
    align-items:center;
    gap:16px;
    margin-bottom:30px;
}

.profile-avatar{
    width:80px;
    height:80px;
    border-radius:50%;
    background:linear-gradient(135deg,#22c55e,#14b8a6);

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:1.8rem;
    color:white;
}

.title{
    font-size:2rem;
    font-weight:800;
}

.subtitle{
    opacity:0.7;
}

.form-label{
    font-weight:600;
}

.form-control{
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.1);
    border-radius:14px;
    padding:12px;

    color:inherit;
}

.form-control:focus{
    border-color:#22c55e;
    box-shadow:0 0 0 0.2rem rgba(34,197,94,0.2);
}

.gender-wrapper{
    display:flex;
    gap:12px;
}

.gender-box{
    flex:1;
    padding:12px;
    border-radius:14px;

    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);

    display:flex;
    gap:10px;
    align-items:center;
}

.submit-btn{
    width:100%;
    margin-top:25px;
    padding:14px;

    border:none;
    border-radius:14px;

    font-weight:600;

    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;

    transition:0.3s;
}

.submit-btn:hover{
    transform:translateY(-2px);
}

input[type="radio"]{
    accent-color:#22c55e;
}
</style>
</head>

<body class="<?= $theme ?>">

<a href="admin_profile.php" class="back-btn ms-5 mt-5">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="page-wrapper">

    <div class="profile-card">

        <div class="content">

            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="bi bi-shield-lock"></i>
                </div>

                <div>
                    <h1 class="title">Edit Profile</h1>
                    <p class="subtitle">Update your admin account details</p>
                </div>
            </div>

            <form method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" name="firstName" class="form-control"
                        value="<?= htmlspecialchars($user['firstName']) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="lastName" class="form-control"
                        value="<?= htmlspecialchars($user['lastName']) ?>">
                    </div>

                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                    value="<?= htmlspecialchars($user['email']) ?>">
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control"
                        value="<?= htmlspecialchars($user['phone']) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Age</label>
                        <input type="number" name="age" class="form-control"
                        value="<?= htmlspecialchars($user['age']) ?>">
                    </div>

                </div>

                <div class="mb-3">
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

                <div class="mb-3">
                    <label class="form-label">Occupation</label>
                    <input type="text" name="occupation" class="form-control"
                    value="<?= htmlspecialchars($user['occupation']) ?>">
                </div>

                <div class="mb-3">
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

<script src="../includes/theme-toggle.js"></script>
<?php include "../includes/footer.html"; ?>

</body>
</html>