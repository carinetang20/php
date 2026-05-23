<?php
session_start();
include "../db.php";

$user_id = $_SESSION['user_id'];

// get current user data
$sqlUser = "SELECT * FROM users WHERE id='$user_id'";
$resultUser = $conn->query($sqlUser);
$user = $resultUser->fetch_assoc();

if (isset($_POST['save'])) {

    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {

        $fileName = $_FILES['profile_picture']['name'];
        $tmpName = $_FILES['profile_picture']['tmp_name'];
        $fileSize = $_FILES['profile_picture']['size'];

        // get file extension
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // allowed types
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileExt, $allowed)) {

            // limit size
            if ($fileSize < 2000000) {

                // unique filename
                $newFileName = time() . "_" . $fileName;

                // upload path
                $uploadPath = "../uploads/" . $newFileName;

                // move uploaded file
                if (move_uploaded_file($tmpName, $uploadPath)) {

                    // update database
                    $sql = "UPDATE users 
                            SET profile_pic='$newFileName' 
                            WHERE id='$user_id'";

                    $conn->query($sql);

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
<?php if (!empty($user['profile_picture'])){?>
<img src="../uploads/<?php echo $user['profile_picture'];?>" class="profile_picture">
<?php }else{?>
    <img src="../uploads/default.png" class="profile_picture">
<?php }?>


<!DOCTYPE html>
<html>
<head>
    <title>Upload Profile Picture</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

       body{
    background: linear-gradient(135deg, #dbeafe, #fbcfe8, #f9a8d4);    display:flex;
    justify-content:center;
    align-items:center;
}
        .upload-card{
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(15px);
            padding:40px;
            border-radius:25px;
            width:380px;
            text-align:center;
            box-shadow:0 8px 25px rgba(0,0,0,0.2);
            border:1px solid rgba(255,255,255,0.2);
        }

        .profile-pic{
            width:140px;
            height:140px;
            border-radius:50%;
            object-fit:cover;
            border:4px solid white;
            margin-bottom:20px;
            box-shadow:0 4px 15px rgba(0,0,0,0.2);
        }

        h2{
            color:white;
            margin-bottom:20px;
            font-weight:bold;
        }

        .form-control{
            border-radius:12px;
            padding:10px;
        }

        .btn-upload{
            background:white;
            color:#764ba2;
            border:none;
            padding:12px;
            width:100%;
            border-radius:12px;
            font-weight:bold;
            transition:0.3s;
        }

        .btn-upload:hover{
            background:#f1f1f1;
            transform:scale(1.03);
        }

        .error{
            color:#ffdddd;
            background:rgba(255,0,0,0.2);
            padding:10px;
            border-radius:10px;
            margin-bottom:15px;
        }

    </style>
</head>

<body>

    <div class="upload-card">

        <h2>Edit Profile Picture</h2>

        <?php
        if(isset($error)){
            echo "<div class='error'>$error</div>";
        }
        ?>

        <img 
            src="../uploads/<?php echo $user['profile_pic']; ?>" 
            class="profile-pic"
        >

        <form method="POST" enctype="multipart/form-data">

            <input 
                type="file" 
                name="profile_picture" 
                class="form-control mb-3"
                accept="image/*"
            >

            <button type="submit" name="save" class="btn-upload">
                Upload Profile Picture
            </button>

        </form>

    </div>

</body>
</html>

<?php
include "../includes/footer.html";
?>