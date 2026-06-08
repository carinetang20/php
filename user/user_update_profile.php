<?php
session_start();
include "../db.php";
include "../includes/theme.php";
include "../includes/header.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme   = strtolower(trim(getTheme($conn, $user_id)));

$conn->set_charset("utf8mb4");
$conn->query("SET SESSION max_allowed_packet = 67108864");

// Get user
$resultUser = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$user       = $resultUser->fetch_assoc();

// Get avatar from separate table
$avatarResult = $conn->query("SELECT avatar FROM user_avatars WHERE user_id='$user_id'");
$avatarRow    = $avatarResult->fetch_assoc();
$avatarSrc    = $avatarRow['avatar'] ?? null;

// Fallback
if (!$avatarSrc) {
    $oldPic    = $user['profile_picture'] ?? '';
    $avatarSrc = strpos($oldPic, 'data:') === 0
        ? $oldPic
        : '../uploads/' . ($oldPic ?: 'default.jpg');
}

$error   = "";
$success = "";

if (isset($_POST['save'])) {

    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {

        $tmpName  = $_FILES['profile_picture']['tmp_name'];
        $fileSize = $_FILES['profile_picture']['size'];
        $fileExt  = strtolower(pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION));
        $allowed  = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($fileExt, $allowed)) {
            $error = "Only JPG, JPEG, PNG, GIF allowed.";

        } elseif ($fileSize > 5000000) {
            $error = "File too large. Max 5MB.";

        } else {

            $mimeType = mime_content_type($tmpName);
            $src      = null;

            if ($mimeType === 'image/jpeg') {
                $src = imagecreatefromjpeg($tmpName);
            } elseif ($mimeType === 'image/png') {
                $src = imagecreatefrompng($tmpName);
            } elseif ($mimeType === 'image/gif') {
                $src = imagecreatefromgif($tmpName);
            } else {
                $error = "Unsupported image type.";
            }

            if (empty($error) && $src) {

                $origW   = imagesx($src);
                $origH   = imagesy($src);
                $maxSize = 120;

                if ($origW > $origH) {
                    $newW = $maxSize;
                    $newH = intval($origH * $maxSize / $origW);
                } else {
                    $newH = $maxSize;
                    $newW = intval($origW * $maxSize / $origH);
                }

                $newW    = max(1, $newW);
                $newH    = max(1, $newH);
                $resized = imagecreatetruecolor($newW, $newH);
                $white   = imagecolorallocate($resized, 255, 255, 255);
                imagefill($resized, 0, 0, $white);
                imagecopyresampled($resized, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

                ob_start();
                imagejpeg($resized, null, 60);
                $imageData = ob_get_clean();

                imagedestroy($src);
                imagedestroy($resized);

                $base64Image = 'data:image/jpeg;base64,' . base64_encode($imageData);
                $byteSize    = strlen($base64Image);

                if ($byteSize > 200000) {
                    $error = "Image too large after compression (" . round($byteSize/1000) . "KB). Please use a smaller image.";
                } else {

                    $stmt = $conn->prepare("
                        INSERT INTO user_avatars (user_id, avatar)
                        VALUES (?, ?)
                        ON DUPLICATE KEY UPDATE avatar = VALUES(avatar)
                    ");
                    $stmt->bind_param("is", $user_id, $base64Image);

                    if ($stmt->execute()) {
                        $stmt->close();
                        $success    = "Profile picture updated successfully!";
                        $avatarSrc  = $base64Image;
                    } else {
                        $error = "Database update failed: " . $conn->error;
                        $stmt->close();
                    }
                }
            }
        }

    } else {
        $uploadErrCode = $_FILES['profile_picture']['error'] ?? -1;
        $uploadErrors  = [
            1 => "File exceeds server limit.",
            2 => "File exceeds form limit.",
            3 => "File only partially uploaded.",
            4 => "Please choose an image.",
            6 => "No temp folder on server.",
            7 => "Cannot write file to disk.",
        ];
        $error = $uploadErrors[$uploadErrCode] ?? "Upload error (code $uploadErrCode).";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Upload Profile Picture</title>

<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

:root {
    --primary: #22c55e;
    --secondary: #14b8a6;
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

@keyframes pageIn {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}

.main-wrapper {
    width: 950px;
    max-width: 100%;
    display: grid;
    grid-template-columns: 1fr 1.3fr;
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
    align-items: center;
    text-align: center;
}

.left-panel::before {
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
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

.avatar-preview-wrap {
    position: relative;
    z-index: 2;
    margin-bottom: 24px;
}

.avatar-preview {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid rgba(255,255,255,0.6);
    box-shadow: 0 10px 35px rgba(0,0,0,0.2);
}

.avatar-badge {
    position: absolute;
    bottom: 6px;
    right: 6px;
    background: white;
    color: #22c55e;
    border-radius: 50%;
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.brand {
    font-size: 1.8rem;
    font-weight: 700;
    font-family: 'Pacifico', cursive;
    margin-bottom: 8px;
    position: relative;
    z-index: 2;
}

.tagline {
    font-size: 0.95rem;
    opacity: 0.92;
    line-height: 1.6;
    position: relative;
    z-index: 2;
    margin-bottom: 30px;
}

.feature {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
    font-size: 0.95rem;
    position: relative;
    z-index: 2;
    width: 100%;
}

.feature i {
    font-size: 1.2rem;
}

/* ── Form Section ── */
.form-section {
    padding: 55px 45px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.form-title {
    font-size: 2rem;
    font-weight: 700;
    font-family: 'Pacifico', cursive;
    margin-bottom: 6px;
}

.dark-theme .form-title {
    color: #e2e8f0;
}

.light-theme .form-title {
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

/* Alerts */
.alert-error {
    background: rgba(239,68,68,0.12);
    border: 1px solid rgba(239,68,68,0.25);
    color: #f87171;
    border-radius: 14px;
    padding: 12px 16px;
    margin-bottom: 20px;
    font-size: 0.9rem;
}

.alert-success {
    background: rgba(34,197,94,0.12);
    border: 1px solid rgba(34,197,94,0.25);
    color: #22c55e;
    border-radius: 14px;
    padding: 12px 16px;
    margin-bottom: 20px;
    font-size: 0.9rem;
}

/* File input */
.file-label {
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 8px;
    display: block;
}

.dark-theme .file-label {
    color: #e2e8f0;
}

.light-theme .file-label {
    color: #0f172a;
}

.form-control {
    border-radius: 14px;
    padding: 12px;
    background: transparent;
    border: 1px solid #22c55e;
    transition: all 0.3s ease;
    font-size: 0.95rem;
    width: 100%;
}

.dark-theme .form-control {
    background: rgba(255,255,255,0.05);
    border-color: rgba(34,197,94,0.5);
    color: #e2e8f0;
}

.light-theme .form-control {
    background: rgba(255,255,255,0.9);
    color: #0f172a;
}

.form-control:focus {
    box-shadow: 0 0 0 4px rgba(34,197,94,0.15);
    outline: none;
    border-color: #22c55e;
}

.form-control::file-selector-button {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 10px;
    margin-right: 12px;
    cursor: pointer;
    font-weight: 600;
    transition: 0.2s;
}

.form-control::file-selector-button:hover {
    opacity: 0.9;
}

/* Button */
.btn-upload {
    width: 100%;
    height: 56px;
    border: none;
    border-radius: 16px;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    font-weight: 700;
    font-size: 1rem;
    margin-top: 16px;
    transition: 0.3s;
    cursor: pointer;
}

.btn-upload:hover {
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

.hint {
    font-size: 0.8rem;
    opacity: 0.6;
    margin-top: 8px;
    text-align: center;
}

.dark-theme .hint { color: #94a3b8; }
.light-theme .hint { color: #64748b; }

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

<body class="<?= htmlspecialchars($theme) ?>-theme">

<div class="main-wrapper">

    <!-- Left Panel -->
    <div class="left-panel">

        <div class="avatar-preview-wrap">
            <img
                src="<?= htmlspecialchars($avatarSrc) ?>"
                class="avatar-preview"
                alt="Current Avatar"
                id="avatarPreview"
            >
            <div class="avatar-badge">
                <i class="bi bi-camera"></i>
            </div>
        </div>

        <div class="brand">Your Avatar</div>
        <div class="tagline">
            A great profile picture helps people recognize you in the community.
        </div>

        <div class="feature">
            <i class="bi bi-image"></i> JPG, PNG or GIF
        </div>
        <div class="feature">
            <i class="bi bi-file-earmark-arrow-up"></i> Max 5MB
        </div>
        <div class="feature">
            <i class="bi bi-aspect-ratio"></i> Auto resized & compressed
        </div>
        <div class="feature">
            <i class="bi bi-shield-check"></i> Stored securely
        </div>

    </div>

    <!-- Form Section -->
    <div class="form-section">

        <div class="form-title">Edit Profile Picture</div>
        <div class="form-subtitle">Choose a new photo to represent yourself.</div>

        <?php if (!empty($error)): ?>
            <div class="alert-error">
                <i class="bi bi-exclamation-circle me-2"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert-success">
                <i class="bi bi-check-circle me-2"></i>
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <label class="file-label">Select Image</label>

            <input
                type="file"
                name="profile_picture"
                id="pictureInput"
                class="form-control mb-1"
                accept="image/*"
                required
            >

            <p class="hint">JPG, JPEG, PNG or GIF &mdash; max 5MB</p>

            <button type="submit" name="save" class="btn-upload">
                <i class="bi bi-upload me-2"></i>
                Upload Picture
            </button>

        </form>

        <div class="back-link">
            <a href="user_profile.php">
                <i class="bi bi-arrow-left me-1"></i> Back to Profile
            </a>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Live preview before upload
document.getElementById('pictureInput').addEventListener('change', function () {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('avatarPreview').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});
</script>

</body>
</html>