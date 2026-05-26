<?php
session_start();
include "../db.php";
include "../includes/theme.php";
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

                    $conn->query("
                        UPDATE users 
                        SET profile_pic='$newFileName' 
                        WHERE id='$user_id'
                    ");

                    header("Location: profile.php");
                    exit();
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

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../includes/theme.css">
<style>

body{
    min-height:100vh;
    overflow-x:hidden;
    overflow-y:auto;
    background:
        linear-gradient(rgba(16,185,129,0.20), rgba(2,6,23,0.45)),
        url(../images/edit.png);

    background-size:cover;
    background-repeat:no-repeat;
    background-position:center;

    color:white; 
    position:relative;
    animation:pageIn 0.8s ease;

    transition:
        transform 0.75s cubic-bezier(0.22, 1, 0.36, 1),
        opacity 0.75s ease;

   
}

@keyframes pageIn{
    from{
        opacity:0;
        transform:translateY(20px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}


.back-wrapper{
    padding:30px 40px 0;
}

.back-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;

    padding:10px 18px;

    border-radius:14px;

    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.12);

    color:white;
    text-decoration:none;

    backdrop-filter:blur(12px);

    transition:0.3s ease;
}

.back-btn:hover{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;

    transform:translateY(-2px);

    box-shadow:0 10px 25px rgba(34,197,94,0.35);
}


.main-container{
    width:100%;
    display:flex;
    justify-content:center;
    align-items:center;

    padding:30px 20px 60px;
}

.upload-card{
    width:420px;

    background:rgba(255,255,255,0.06);

    border:1px solid rgba(255,255,255,0.1);

    backdrop-filter:blur(18px);

    border-radius:28px;

    padding:40px;

    text-align:center;

    box-shadow:0 15px 40px rgba(0,0,0,0.35);

    position:relative;
    overflow:hidden;
}

.upload-card::before{
    content:"";
    position:absolute;

    width:220px;
    height:220px;

    background:rgba(34,197,94,0.18);

    border-radius:50%;

    top:-90px;
    right:-90px;

    filter:blur(60px);
}

.upload-card::after{
    content:"";
    position:absolute;

    width:180px;
    height:180px;

    background:rgba(59,130,246,0.18);

    border-radius:50%;

    bottom:-80px;
    left:-80px;

    filter:blur(60px);
}

.content{
    position:relative;
    z-index:2;
}

.profile-pic{
    width:140px;
    height:140px;

    border-radius:50%;
    object-fit:cover;

    border:3px solid rgba(34,197,94,0.5);

    margin-bottom:20px;
}

h2{
    font-weight:700;
    margin-bottom:25px;
}

.form-control{
    background:rgba(255,255,255,0.06) !important;

    border:1px solid rgba(255,255,255,0.1) !important;

    color:white !important;

    border-radius:14px;

    padding:12px;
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

    transition:0.3s;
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

</style>
</head>

<body>

<div class="back-wrapper">
    <a href="admin_profile.php" class="back-btn">
        <i class="bi bi-arrow-left"></i>
        Back
    </a>
</div>

<div class="main-container">

    <div class="upload-card">

        <div class="content">

            <h2>Edit Profile Picture</h2>

            <?php
            if(isset($error)){
                echo "<div class='error'>$error</div>";
            }
            ?>

            <img 
                src="../uploads/<?php echo $user['profile_pic'] ?: 'default.png'; ?>" 
                class="profile-pic"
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

<?php include "../includes/footer.html"; ?>

</body>
</html>