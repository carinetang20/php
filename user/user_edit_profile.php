<?php
session_start();
include "../db.php";
include "../includes/theme.php";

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
<link rel="stylesheet" href="../includes/theme.css">

<style>

@keyframes pageIn{
    from{
        opacity:0;
        transform:translateY(25px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}

.card{
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 22px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.45);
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



h3, label{
    font-weight:600;
}

.dark-theme h3,
.dark-theme label{
    color:#e2e8f0;
}

.light-theme h3,
.light-theme label{
    color:#0f172a;
}



.form-control{
    border-radius: 14px;
    padding: 12px 14px;
}


.dark-theme .form-control{
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.15);
    color:white;
}

.dark-theme .form-control::placeholder{
    color: rgba(255,255,255,0.55);
}


.light-theme .form-control{
    background: rgba(255,255,255,0.90);
    border: 1px solid rgba(15,23,42,0.15);
    color:#0f172a;
}

.light-theme .form-control::placeholder{
    color: rgba(15,23,42,0.5);
}


.form-control:focus{
    box-shadow: 0 0 0 3px rgba(34,197,94,0.25);
    border-color:#22c55e;
}



.btn-custom{
    background: linear-gradient(135deg,#22c55e,#14b8a6);
    border:none;
    font-weight:700;
    border-radius:14px;
    padding:12px;
    color:white;
    transition:0.3s ease;
}

.btn-custom:hover{
    transform: translateY(-2px);
    box-shadow: 0 18px 45px rgba(34,197,94,0.35);
}

.container{
    position:relative;
    z-index:2;
}

</style>
</head>

<body class="<?= $theme ?>-theme">

<a href="user_profile.php" class="back-btn ms-5 mt-5">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card p-4">

                <h3 class="text-center mb-4">Edit Profile</h3>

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

                    <button type="submit" class="btn btn-custom w-100">
                        Save Changes
                    </button>

                </form>

            </div>

        </div>
    </div>
</div>
<script src="../includes/theme-toggle.js"></script>
<?php
include "../includes/footer.html";
?>

</body>
</html>