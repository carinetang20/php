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

// get user
$resultUser = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$user = $resultUser->fetch_assoc();

if (isset($_POST['save'])) {

    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {

        $fileName = $_FILES['profile_picture']['name'];
        $tmpName = $_FILES['profile_picture']['tmp_name'];
        $fileSize = $_FILES['profile_picture']['size'];

        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileExt, $allowed)) {

            if ($fileSize < 2000000) {

                $newFileName = time() . "_" . $fileName;

                $uploadPath = "../uploads/" . $newFileName;

                if (move_uploaded_file($tmpName, $uploadPath)) {

                    if ($conn->query("
                        UPDATE users 
                        SET profile_picture='$newFileName' 
                        WHERE id='$user_id'
                    ")) {

                        header("Location: user_profile.php");
                        exit();

                    } else {

                        $error = "Database update failed.";

                    }

                } else {

                    $error = "Failed to upload image.";

                }

            } else {

                $error = "File too large.";

            }

        } else {

            $error = "Only JPG, JPEG, PNG, GIF allowed.";

        }

    } else {

        $error = "Please choose an image.";

    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Profile Picture</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../includes/theme.css">

<style>


.upload-card{
    width:420px;
    margin:auto;
    border-radius:28px;
    padding:40px;
    text-align:center;
    position:relative;
    overflow:hidden;
    backdrop-filter:blur(18px);
}


.dark-theme .upload-card{
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.1);
    color:white;
}


.light-theme .upload-card{
    background:rgba(255,255,255,0.85);
    border:1px solid rgba(15,23,42,0.1);
    color:#0f172a;
}

.upload-card::before,
.upload-card::after{
    content:"";
    position:absolute;
    border-radius:50%;
    filter:blur(60px);
    z-index:0;
}

.upload-card::before{
    width:220px;
    height:220px;
    background:rgba(34,197,94,0.18);
    top:-90px;
    right:-90px;
}

.upload-card::after{
    width:180px;
    height:180px;
    background:rgba(59,130,246,0.18);
    bottom:-80px;
    left:-80px;
}

.content{
    position:relative;
    z-index:2;
}


.profile-picture{
    width:140px;
    height:140px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid rgba(34,197,94,0.5);
    margin-bottom:20px;
}


.form-control{
    border-radius:14px;
    padding:12px;
}

.dark-theme .form-control{
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.1);
    color:white;
}

.light-theme .form-control{
    background:white;
    border:1px solid rgba(15,23,42,0.15);
    color:#0f172a;
}

.form-control::file-selector-button{
    background:#22c55e;
    color:white;
    border:none;
    padding:8px 14px;
    border-radius:10px;
    margin-right:12px;
}


.btn-upload{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
    border:none;
    padding:12px;
    width:100%;
    border-radius:14px;
    font-weight:600;
}

.btn-upload:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(34,197,94,0.35);
}


.error{
    background:rgba(239,68,68,0.15);
    border:1px solid rgba(239,68,68,0.25);
    color:#f87171;
    padding:10px;
    border-radius:12px;
    margin-bottom:15px;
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


<div class="upload-card">

    <div class="content">

        <h2>Edit Profile Picture</h2>

        <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

        <img 
            src="../uploads/<?php echo $user['profile_picture'] ?: 'default.jpg'; ?>" 
            class="profile-picture"
        >

        <form method="POST" enctype="multipart/form-data">

            <input 
                type="file" 
                name="profile_picture" 
                class="form-control mb-4"
                accept="image/*"
                required
            >

            <button type="submit" name="save" class="btn-upload">
                <i class="bi bi-upload me-2"></i>
                Upload Picture
            </button>

        </form>

    </div>

</div>
</div>
<script src="../includes/theme-toggle.js"></script>
<?php include "../includes/footer.html"; ?>

</body>
</html>