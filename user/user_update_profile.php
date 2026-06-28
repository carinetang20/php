<?php
session_start();
include '../db.php';
include '../includes/auth.php';
requireLogin();

include '../includes/theme.php';
include '../includes/header.php';

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$conn->set_charset('utf8mb4');
$conn->query('SET SESSION max_allowed_packet = 67108864');

$userStmt = $conn->prepare('SELECT firstName, lastName, profile_picture FROM users WHERE id = ? LIMIT 1');
$userStmt->bind_param('i', $user_id);
$userStmt->execute();
$user = $userStmt->get_result()->fetch_assoc() ?: [];

$avatarStmt = $conn->prepare('SELECT avatar FROM user_avatars WHERE user_id = ? LIMIT 1');
$avatarStmt->bind_param('i', $user_id);
$avatarStmt->execute();
$avatarRow = $avatarStmt->get_result()->fetch_assoc();
$avatarSrc = $avatarRow['avatar'] ?? null;

if (!$avatarSrc) {
    $oldPic = $user['profile_picture'] ?? '';
    if (is_string($oldPic) && strpos($oldPic, 'data:') === 0) {
        $avatarSrc = $oldPic;
    } elseif (!empty($oldPic)) {
        $avatarSrc = '../uploads/' . $oldPic;
    }
}

$userName = trim(($user['firstName'] ?? '') . ' ' . ($user['lastName'] ?? ''));
$nameParts = preg_split('/\s+/', trim($userName));
$initials = strtoupper(substr($nameParts[0] ?? 'U', 0, 1) . substr($nameParts[1] ?? '', 0, 1));
$hasAvatar = !empty($avatarSrc);

$errorMessage = '';
$successMessage = '';

if (isset($_POST['save'])) {
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $tmpName  = $_FILES['profile_picture']['tmp_name'];
        $fileSize = $_FILES['profile_picture']['size'];
        $fileExt  = strtolower(pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION));
        $allowed  = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($fileExt, $allowed, true)) {
            $errorMessage = 'Only JPG, JPEG, PNG, and GIF files are allowed.';
        } elseif ($fileSize > 5000000) {
            $errorMessage = 'File too large. Maximum size is 5MB.';
        } else {
            $mimeType = mime_content_type($tmpName);
            $src = null;

            if ($mimeType === 'image/jpeg') {
                $src = imagecreatefromjpeg($tmpName);
            } elseif ($mimeType === 'image/png') {
                $src = imagecreatefrompng($tmpName);
            } elseif ($mimeType === 'image/gif') {
                $src = imagecreatefromgif($tmpName);
            } else {
                $errorMessage = 'Unsupported image type.';
            }

            if ($errorMessage === '' && $src) {
                $origW   = imagesx($src);
                $origH   = imagesy($src);
                $maxSize = 120;

                if ($origW > $origH) {
                    $newW = $maxSize;
                    $newH = (int) ($origH * $maxSize / $origW);
                } else {
                    $newH = $maxSize;
                    $newW = (int) ($origW * $maxSize / $origH);
                }

                $newW = max(1, $newW);
                $newH = max(1, $newH);
                $resized = imagecreatetruecolor($newW, $newH);
                $white = imagecolorallocate($resized, 255, 255, 255);
                imagefill($resized, 0, 0, $white);
                imagecopyresampled($resized, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

                ob_start();
                imagejpeg($resized, null, 60);
                $imageData = ob_get_clean();

                imagedestroy($src);
                imagedestroy($resized);

                $base64Image = 'data:image/jpeg;base64,' . base64_encode($imageData);

                if (strlen($base64Image) > 200000) {
                    $errorMessage = 'Image too large after compression. Please use a smaller image.';
                } else {
                    $stmt = $conn->prepare('
                        INSERT INTO user_avatars (user_id, avatar)
                        VALUES (?, ?)
                        ON DUPLICATE KEY UPDATE avatar = VALUES(avatar)
                    ');
                    $stmt->bind_param('is', $user_id, $base64Image);

                    if ($stmt->execute()) {
                        $successMessage = 'Profile picture updated successfully!';
                        $avatarSrc = $base64Image;
                        $hasAvatar = true;
                    } else {
                        $errorMessage = 'Could not save profile picture. Please try again.';
                    }
                }
            }
        }
    } else {
        $uploadErrCode = $_FILES['profile_picture']['error'] ?? UPLOAD_ERR_NO_FILE;
        $uploadErrors = [
            UPLOAD_ERR_INI_SIZE   => 'File exceeds server limit.',
            UPLOAD_ERR_FORM_SIZE  => 'File exceeds form limit.',
            UPLOAD_ERR_PARTIAL    => 'File only partially uploaded.',
            UPLOAD_ERR_NO_FILE    => 'Please choose an image.',
            UPLOAD_ERR_NO_TMP_DIR => 'No temp folder on server.',
            UPLOAD_ERR_CANT_WRITE => 'Cannot write file to disk.',
        ];
        $errorMessage = $uploadErrors[$uploadErrCode] ?? 'Upload failed. Please try again.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Photo | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.settings-page {
    max-width: 900px;
    margin: 0 auto;
    padding: 1.5rem 1.25rem 2rem;
}

.settings-hero {
    border-radius: 24px;
    padding: 2rem 1.75rem;
    margin-bottom: 1.5rem;
    position: relative;
    overflow: hidden;
}

.dark-theme .settings-hero {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.2);
}

.light-theme .settings-hero {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.settings-hero::before {
    content: "";
    position: absolute;
    top: -70px;
    right: -70px;
    width: 200px;
    height: 200px;
    background: rgba(34, 197, 94, 0.12);
    filter: blur(80px);
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 600;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.2);
    margin-bottom: 0.75rem;
    position: relative;
}

.settings-hero h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 2rem;
    margin-bottom: 0.35rem;
    position: relative;
}

.dark-theme .settings-hero h1 { color: #f8fafc; }
.light-theme .settings-hero h1 { color: #0f172a; }

.settings-hero p {
    font-size: 0.9rem;
    line-height: 1.6;
    position: relative;
    margin: 0;
}

.dark-theme .settings-hero p { color: #94a3b8; }
.light-theme .settings-hero p { color: #64748b; }

.settings-stack {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
    margin-bottom: 1.75rem;
}

.panel {
    border-radius: 20px;
    padding: 1.35rem 1.4rem;
}

.dark-theme .panel {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .panel {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
}

.panel-head {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 1.1rem;
}

.panel-head i {
    color: #22c55e;
    font-size: 1.15rem;
}

.panel-head h2 {
    font-size: 0.95rem;
    font-weight: 700;
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #22c55e;
}

.alert-error {
    padding: 0.85rem 1rem;
    border-radius: 12px;
    margin-bottom: 1rem;
    font-size: 0.88rem;
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.22);
    color: #dc2626;
}

.alert-success {
    padding: 0.85rem 1rem;
    border-radius: 12px;
    margin-bottom: 1rem;
    font-size: 0.88rem;
    background: rgba(34, 197, 94, 0.1);
    border: 1px solid rgba(34, 197, 94, 0.22);
    color: #16a34a;
}

.form-row {
    display: grid;
    grid-template-columns: auto 1fr;
    gap: 16px;
    align-items: start;
    margin-bottom: 1rem;
}

.photo-preview {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #22c55e;
    display: block;
}

.photo-preview-fallback {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    font-size: 1.25rem;
    font-weight: 700;
    border: 2px solid #22c55e;
}

.form-group {
    margin-bottom: 1rem;
}

.form-group label {
    display: block;
    font-size: 0.82rem;
    font-weight: 600;
    margin-bottom: 6px;
}

.dark-theme .form-group label { color: #cbd5e1; }
.light-theme .form-group label { color: #475569; }

.form-control-custom {
    width: 100%;
    border-radius: 12px;
    padding: 12px 14px;
    font-size: 0.9rem;
    font-family: inherit;
    border: 1px solid rgba(34, 197, 94, 0.22);
    outline: none;
    transition: 0.2s ease;
}

.dark-theme .form-control-custom {
    background: rgba(255, 255, 255, 0.04);
    color: #f1f5f9;
    border-color: rgba(255, 255, 255, 0.1);
}

.light-theme .form-control-custom {
    background: #f8fafc;
    color: #0f172a;
}

.form-control-custom:focus {
    border-color: #22c55e;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.12);
}

.file-upload-wrap {
    display: flex;
    align-items: center;
    width: 100%;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid rgba(34, 197, 94, 0.22);
    transition: 0.2s ease;
}

.dark-theme .file-upload-wrap {
    background: rgba(255, 255, 255, 0.04);
    border-color: rgba(255, 255, 255, 0.1);
}

.light-theme .file-upload-wrap {
    background: #f8fafc;
}

.file-upload-wrap:focus-within {
    border-color: #22c55e;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.12);
}

.file-input-styled {
    width: 100%;
    padding: 0;
    border: none;
    background: transparent;
    font-size: 0.88rem;
    font-family: inherit;
    cursor: pointer;
    outline: none;
}

.dark-theme .file-input-styled { color: #cbd5e1; }
.light-theme .file-input-styled { color: #475569; }

.file-input-styled::file-selector-button {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: #ffffff;
    border: none;
    padding: 12px 18px;
    margin-right: 14px;
    font-family: inherit;
    font-size: 0.88rem;
    font-weight: 700;
    cursor: pointer;
    transition: filter 0.2s ease;
}

.file-input-styled::file-selector-button:hover {
    filter: brightness(1.06);
}

.file-input-styled::-webkit-file-upload-button {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: #ffffff;
    border: none;
    padding: 12px 18px;
    margin-right: 14px;
    font-family: inherit;
    font-size: 0.88rem;
    font-weight: 700;
    cursor: pointer;
    transition: filter 0.2s ease;
}

.file-input-styled::-webkit-file-upload-button:hover {
    filter: brightness(1.06);
}

.form-hint {
    font-size: 0.78rem;
    margin-top: 6px;
    margin-bottom: 0;
}

.dark-theme .form-hint { color: #64748b; }
.light-theme .form-hint { color: #94a3b8; }

.btn-save {
    width: 100%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px;
    border: none;
    border-radius: 12px;
    font-size: 0.92rem;
    font-weight: 700;
    font-family: inherit;
    cursor: pointer;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    transition: 0.2s ease;
    margin-top: 0.25rem;
}

.btn-save:hover { filter: brightness(1.05); }

.form-footer {
    margin-top: 1rem;
    text-align: center;
    font-size: 0.85rem;
}

.dark-theme .form-footer { color: #94a3b8; }
.light-theme .form-footer { color: #64748b; }

.form-footer a {
    color: #22c55e;
    text-decoration: none;
    font-weight: 600;
}

.form-footer a:hover { text-decoration: underline; }

@media (max-width: 640px) {
    .settings-hero h1 { font-size: 1.65rem; }
    .form-row { grid-template-columns: 1fr; justify-items: center; text-align: center; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">

<a href="user_profile.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="settings-page">

    <section class="settings-hero">
        <span class="hero-badge"><i class="bi bi-camera"></i> Profile</span>
        <h1>Update Photo</h1>
        <p>Choose a new profile picture.</p>
    </section>

    <div class="settings-stack">

        <div class="panel">

            <div class="panel-head">
                <i class="bi bi-image"></i>
                <h2>Profile Picture</h2>
            </div>

            <?php if ($errorMessage !== ''): ?>
                <div class="alert-error"><?= htmlspecialchars($errorMessage) ?></div>
            <?php endif; ?>

            <?php if ($successMessage !== ''): ?>
                <div class="alert-success"><?= htmlspecialchars($successMessage) ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="form-row">
                    <div>
                        <?php if ($hasAvatar): ?>
                            <img src="<?= htmlspecialchars($avatarSrc) ?>"
                                 alt="Profile preview"
                                 class="photo-preview"
                                 id="avatarPreview">
                        <?php else: ?>
                            <div class="photo-preview-fallback" id="avatarFallback"><?= htmlspecialchars($initials) ?></div>
                            <img src=""
                                 alt="Profile preview"
                                 class="photo-preview"
                                 id="avatarPreview"
                                 style="display:none;">
                        <?php endif; ?>
                    </div>

                    <div class="form-group" style="margin-bottom:0;">
                        <label for="pictureInput">Select Image</label>
                        <div class="file-upload-wrap">
                            <input type="file"
                                   name="profile_picture"
                                   id="pictureInput"
                                   class="file-input-styled"
                                   accept="image/*"
                                   required>
                        </div>
                        <p class="form-hint">JPG, PNG, or GIF · Max 5MB</p>
                    </div>
                </div>

                <button type="submit" name="save" class="btn-save">
                    <i class="bi bi-check-lg"></i> Save Changes
                </button>

            </form>

            <p class="form-footer">
                Want to change your details?
                <a href="user_edit_profile.php">Edit profile</a>
            </p>

        </div>

    </div>

</div>

<script>
document.getElementById('pictureInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) {
        return;
    }

    const reader = new FileReader();
    reader.onload = function (event) {
        const preview = document.getElementById('avatarPreview');
        const fallback = document.getElementById('avatarFallback');

        preview.src = event.target.result;
        preview.style.display = 'block';

        if (fallback) {
            fallback.style.display = 'none';
        }
    };
    reader.readAsDataURL(file);
});
</script>

</body>
</html>
